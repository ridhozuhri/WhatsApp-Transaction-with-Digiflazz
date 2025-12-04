<?php

namespace App\Libraries;

use App\Models\WaAccountModel;
use App\Models\WaMessageModel;
use CodeIgniter\HTTP\CURLRequest;

class WhatsappClient
{
    protected WaMessageModel $messages;
    protected WaAccountModel $accounts;
    protected CURLRequest $http;

    public function __construct(?CURLRequest $http = null)
    {
        $this->messages = new WaMessageModel();
        $this->accounts = new WaAccountModel();
        $this->http     = $http ?? service('curlrequest');
    }

    public function sendText(int $accountId, string $phone, string $content): array
    {
        $account = $this->accounts->find($accountId);

        $mode     = env('wa.mode', 'stub'); // stub | cloud
        $provider = $account['provider'] ?? 'stub';

        $status            = 'queued';
        $providerMessageId = null;
        $meta              = [];

        if ($mode === 'cloud' && $provider === 'official_api') {
            $result = $this->sendViaCloudApi($account, $phone, $content);
            $status            = $result['status'] ?? 'queued';
            $providerMessageId = $result['message_id'] ?? null;
            $meta              = $result;
        } else {
            $meta = [
                'note' => 'WhatsApp sending is stubbed. Configure wa.mode=cloud and Cloud API tokens to activate.',
            ];
        }

        $id = $this->messages->insert([
            'wa_account_id'      => $accountId,
            'direction'          => 'out',
            'phone'              => $phone,
            'message_type'       => 'text',
            'content'            => $content,
            'status'             => $status,
            'provider_message_id'=> $providerMessageId,
            'meta'               => $meta,
        ], true);

        return [
            'status'   => $status,
            'message'  => $mode === 'cloud' ? 'WhatsApp Cloud API invoked.' : 'WhatsApp client stub; message stored for inspection.',
            'recordId' => $id,
        ];
    }

    private function sendViaCloudApi(array $account, string $phone, string $content): array
    {
        $token = env('wa.cloud.access_token');
        $phoneId = $account['meta']['cloud_phone_id'] ?? env('wa.cloud.phone_id');
        $apiVersion = env('wa.cloud.api_version', 'v20.0');

        if (! $token || ! $phoneId) {
            return [
                'status'  => 'queued',
                'message' => 'Cloud API credentials not configured.',
            ];
        }

        $url = sprintf('https://graph.facebook.com/%s/%s/messages', $apiVersion, $phoneId);

        try {
            $response = $this->http->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'messaging_product' => 'whatsapp',
                    'to'                => $phone,
                    'type'              => 'text',
                    'text'              => ['body' => $content],
                ],
            ]);

            $body = json_decode($response->getBody(), true) ?? [];

            return [
                'status'     => isset($body['messages']) ? 'sent' : 'failed',
                'message_id' => $body['messages'][0]['id'] ?? null,
                'raw'        => $body,
            ];
        } catch (\Throwable $e) {
            return [
                'status'  => 'failed',
                'message' => 'Cloud API error: ' . $e->getMessage(),
            ];
        }
    }
}
