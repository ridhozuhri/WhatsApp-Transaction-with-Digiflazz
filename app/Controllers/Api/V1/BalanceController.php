<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Models\ApiDepositModel;
use App\Models\ApiWalletLogModel;
use App\Models\ApiWalletModel;
use CodeIgniter\HTTP\ResponseInterface;

class BalanceController extends BaseApiController
{
    protected ApiWalletModel $wallets;
    protected ApiWalletLogModel $walletLogs;
    protected ApiDepositModel $deposits;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->wallets   = new ApiWalletModel();
        $this->walletLogs = new ApiWalletLogModel();
        $this->deposits  = new ApiDepositModel();
    }

    public function balance(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $wallet = $this->wallets
            ->where('api_user_id', $apiUserId)
            ->first();

        if (! $wallet) {
            return $this->respondSuccess([
                'balance'  => 0,
                'currency' => 'IDR',
            ]);
        }

        return $this->respondSuccess([
            'balance'  => (float) $wallet['current_balance'],
            'currency' => $wallet['currency'],
        ]);
    }

    public function history(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 25);

        $builder = $this->walletLogs
            ->where('api_user_id', $apiUserId)
            ->orderBy('id', 'DESC');

        $rows = $builder->paginate($perPage, 'default', $page);

        return $this->respondPaginated(
            $rows,
            $this->walletLogs->pager->getCurrentPage(),
            $this->walletLogs->pager->getPerPage(),
            $this->walletLogs->pager->getTotal()
        );
    }

    public function requestDeposit(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $body   = $this->getJsonBody();
        $amount = (float) ($body['amount'] ?? 0);
        $channel = trim($body['channel'] ?? 'manual');

        if ($amount <= 0) {
            return $this->failValidation('amount must be greater than zero.');
        }

        $code = 'DP-' . strtoupper(bin2hex(random_bytes(4)));

        $now = date('Y-m-d H:i:s');

        $this->deposits->insert([
            'api_user_id'  => $apiUserId,
            'deposit_code' => $code,
            'amount'       => $amount,
            'channel'      => $channel,
            'status'       => 'pending',
            'requested_at' => $now,
            'meta'         => [
                'requested_via' => 'api',
            ],
        ]);

        return $this->respondSuccess([
            'deposit_code' => $code,
            'amount'       => $amount,
            'channel'      => $channel,
            'status'       => 'pending',
        ], [
            'message' => 'Deposit request created. Awaiting admin verification.',
        ], 201);
    }

    public function depositShow(string $code): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $deposit = $this->deposits
            ->where('api_user_id', $apiUserId)
            ->where('deposit_code', $code)
            ->first();

        if (! $deposit) {
            return $this->failNotFound('Deposit not found.');
        }

        return $this->respondSuccess($deposit);
    }

    public function depositHistory(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 25);

        $builder = $this->deposits
            ->where('api_user_id', $apiUserId)
            ->orderBy('id', 'DESC');

        $rows = $builder->paginate($perPage, 'default', $page);

        return $this->respondPaginated(
            $rows,
            $this->deposits->pager->getCurrentPage(),
            $this->deposits->pager->getPerPage(),
            $this->deposits->pager->getTotal()
        );
    }
}

