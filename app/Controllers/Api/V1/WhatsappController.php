<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Libraries\WhatsappClient;
use App\Models\WaAccountModel;
use App\Models\WaTemplateModel;
use CodeIgniter\HTTP\ResponseInterface;

class WhatsappController extends BaseApiController
{
    protected WhatsappClient $client;
    protected WaAccountModel $accounts;
    protected WaTemplateModel $templates;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->client    = new WhatsappClient();
        $this->accounts  = new WaAccountModel();
        $this->templates = new WaTemplateModel();
    }

    public function send(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $body = $this->getJsonBody();

        $accountId = (int) ($body['account_id'] ?? 0);
        $phone     = trim((string) ($body['phone'] ?? ''));
        $message   = (string) ($body['message'] ?? '');

        if ($accountId <= 0 || $phone === '' || $message === '') {
            return $this->failValidation('account_id, phone, dan message wajib diisi.');
        }

        $account = $this->accounts->find($accountId);
        if (! $account || $account['status'] !== 'connected') {
            return $this->failValidation('WhatsApp account tidak dalam status connected (stub).');
        }

        $result = $this->client->sendText($accountId, $phone, $message);

        return $this->respondSuccess([
            'status'    => $result['status'],
            'record_id' => $result['recordId'] ?? null,
        ], [
            'message' => $result['message'] ?? 'Sent to stub transport.',
        ]);
    }

    public function templates(): ResponseInterface
    {
        $rows = $this->templates
            ->orderBy('category', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->respondSuccess($rows);
    }

    public function broadcastPreview(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $body = $this->getJsonBody();

        $templateCode = trim((string) ($body['template_code'] ?? ''));
        $audienceSize = (int) ($body['audience_size'] ?? 0);

        if ($templateCode === '' || $audienceSize <= 0) {
            return $this->failValidation('template_code dan audience_size wajib diisi.');
        }

        $tpl = $this->templates
            ->where('code', $templateCode)
            ->first();

        if (! $tpl) {
            return $this->failNotFound('Template tidak ditemukan.');
        }

        return $this->respondSuccess([
            'template'      => [
                'code' => $tpl['code'],
                'name' => $tpl['name'],
            ],
            'audience_size' => $audienceSize,
            'estimate'      => [
                'messages' => $audienceSize,
            ],
        ]);
    }
}

