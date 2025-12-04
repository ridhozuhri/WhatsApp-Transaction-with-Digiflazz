<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Libraries\DigiflazzClient;
use App\Models\ApiWalletLogModel;
use App\Models\ApiWalletModel;
use App\Models\ProductModel;
use App\Models\TransactionLogModel;
use App\Models\TransactionModel;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;

class TransactionController extends BaseApiController
{
    protected TransactionModel $transactions;
    protected TransactionLogModel $logs;
    protected ApiWalletModel $wallets;
    protected ApiWalletLogModel $walletLogs;
    protected ProductModel $products;
    protected DigiflazzClient $digiflazz;
    protected $db;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->transactions = new TransactionModel();
        $this->logs         = new TransactionLogModel();
        $this->wallets      = new ApiWalletModel();
        $this->walletLogs   = new ApiWalletLogModel();
        $this->products     = new ProductModel();
        $this->digiflazz    = new DigiflazzClient();
        $this->db           = \Config\Database::connect();
    }

    public function purchase(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $body = $this->getJsonBody();

        $sku     = trim($body['sku'] ?? '');
        $target  = trim($body['target'] ?? '');
        $ref     = trim($body['client_ref'] ?? '');

        if ($sku === '' || $target === '') {
            return $this->failValidation('sku and target are required.');
        }

        $product = $this->products->where('sku', $sku)->first();
        if (! $product || $product['status'] !== 'active') {
            return $this->failNotFound('Product not available.');
        }

        // In real impl, compute final price from pricing engine
        $amount = (float) $product['base_price'];

        $wallet = $this->wallets
            ->where('api_user_id', $apiUserId)
            ->first();

        if (! $wallet || (float) $wallet['current_balance'] < $amount) {
            return $this->failValidation('Insufficient balance.');
        }

        $trxCode = 'TRX-' . strtoupper(bin2hex(random_bytes(5)));

        $now = date('Y-m-d H:i:s');

        $this->db->transStart();

        try {
            $trxId = $this->transactions->insert([
                'api_user_id'     => $apiUserId,
                'api_key_id'      => $payload['api_key_id'] ?? null,
                'product_id'      => $product['id'],
                'trx_code'        => $trxCode,
                'external_ref'    => $ref ?: null,
                'target'          => $target,
                'request_payload' => $body,
                'status'          => 'processing',
                'amount'          => $amount,
                'fee'             => 0,
                'total_deducted'  => $amount,
                'requested_at'    => $now,
            ], true);

            $balanceBefore = (float) $wallet['current_balance'];
            $balanceAfter  = $balanceBefore - $amount;

            $this->wallets->update($wallet['id'], [
                'current_balance' => $balanceAfter,
                'updated_at'      => $now,
            ]);

            $this->walletLogs->insert([
                'api_user_id'    => $apiUserId,
                'direction'      => 'debit',
                'amount'         => $amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'reference_type' => 'transaction',
                'reference_id'   => (string) $trxId,
                'meta'           => [
                    'trx_code' => $trxCode,
                    'sku'      => $sku,
                ],
            ]);

            $this->logs->insert([
                'transaction_id' => $trxId,
                'status'         => 'processing',
                'description'    => 'Transaction created and balance reserved.',
                'snapshot'       => [
                    'amount' => $amount,
                ],
            ]);

            // External call stub
            $provider = $this->digiflazz->topup([
                'ref_id' => $trxCode,
                'sku'    => $sku,
                'target' => $target,
            ]);

            $this->transactions->update($trxId, [
                'provider_ref'    => $provider['ref_id'] ?? null,
                'provider_status' => $provider['status'] ?? 'unknown',
                'status'          => ($provider['status'] ?? '') === 'success' ? 'success' : 'pending',
                'meta'            => $provider,
            ]);

            $this->logs->insert([
                'transaction_id' => $trxId,
                'status'         => $provider['status'] ?? 'pending',
                'description'    => 'Provider response received (stub).',
                'snapshot'       => $provider,
            ]);

            $this->db->transComplete();
        } catch (Exception) {
            $this->db->transRollback();
            return $this->failServerError('Unable to create transaction.');
        }

        return $this->respondSuccess([
            'trx_code'   => $trxCode,
            'status'     => 'pending',
            'amount'     => $amount,
            'target'     => $target,
            'product'    => [
                'sku'  => $product['sku'],
                'name' => $product['name'],
            ],
        ], [
            'message' => 'Transaction created (provider call stubbed).',
        ], 201);
    }

    public function show(int $id): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $trx = $this->transactions
            ->where('id', $id)
            ->where('api_user_id', $apiUserId)
            ->first();

        if (! $trx) {
            return $this->failNotFound();
        }

        return $this->respondSuccess($trx);
    }

    public function list(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 25);

        $builder = $this->transactions
            ->where('api_user_id', $apiUserId)
            ->orderBy('id', 'DESC');

        $rows = $builder->paginate($perPage, 'default', $page);

        return $this->respondPaginated(
            $rows,
            $this->transactions->pager->getCurrentPage(),
            $this->transactions->pager->getPerPage(),
            $this->transactions->pager->getTotal()
        );
    }

    public function cancel(int $id): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $trx = $this->transactions
            ->where('id', $id)
            ->where('api_user_id', $apiUserId)
            ->first();

        if (! $trx) {
            return $this->failNotFound();
        }

        if (! in_array($trx['status'], ['pending', 'processing'], true)) {
            return $this->failValidation('Only pending/processing transactions can be cancelled.');
        }

        $this->transactions->update($id, [
            'status' => 'cancelled',
        ]);

        $this->logs->insert([
            'transaction_id' => $id,
            'status'         => 'cancelled',
            'description'    => 'Cancelled by API user.',
            'snapshot'       => $trx,
        ]);

        return $this->respondSuccess([
            'id'      => $id,
            'status'  => 'cancelled',
            'trx_code'=> $trx['trx_code'],
        ], [
            'message' => 'Transaction cancelled (no provider rollback in stub).',
        ]);
    }

    public function retry(int $id): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $trx = $this->transactions
            ->where('id', $id)
            ->where('api_user_id', $apiUserId)
            ->first();

        if (! $trx) {
            return $this->failNotFound();
        }

        if ($trx['status'] !== 'failed') {
            return $this->failValidation('Only failed transactions can be retried.');
        }

        // Provider retry stub
        $provider = $this->digiflazz->topup([
            'ref_id' => $trx['trx_code'],
            'sku'    => $trx['product_id'],
            'target' => $trx['target'],
        ]);

        $this->transactions->update($id, [
            'provider_ref'    => $provider['ref_id'] ?? $trx['provider_ref'],
            'provider_status' => $provider['status'] ?? 'unknown',
            'status'          => ($provider['status'] ?? '') === 'success' ? 'success' : 'failed',
            'meta'            => $provider,
        ]);

        $this->logs->insert([
            'transaction_id' => $id,
            'status'         => $provider['status'] ?? 'failed',
            'description'    => 'Retry called (stub).',
            'snapshot'       => $provider,
        ]);

        return $this->respondSuccess([
            'id'      => $id,
            'status'  => $provider['status'] ?? 'failed',
            'trx_code'=> $trx['trx_code'],
        ], [
            'message' => 'Retry executed (provider call stubbed).',
        ]);
    }

    public function statusByRef(string $refId): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $trx = $this->transactions
            ->where('api_user_id', $apiUserId)
            ->groupStart()
                ->where('trx_code', $refId)
                ->orWhere('provider_ref', $refId)
            ->groupEnd()
            ->first();

        if (! $trx) {
            return $this->failNotFound('Transaction not found for given reference.');
        }

        return $this->respondSuccess([
            'trx_code'   => $trx['trx_code'],
            'status'     => $trx['status'],
            'provider'   => [
                'ref'    => $trx['provider_ref'],
                'status' => $trx['provider_status'],
            ],
        ]);
    }
}
