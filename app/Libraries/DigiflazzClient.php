<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use Config\Digiflazz as DigiflazzConfig;

class DigiflazzClient
{
    private CURLRequest $http;
    private string $baseUrl;
    private string $username;
    private string $apiKey;

    public function __construct(?CURLRequest $http = null)
    {
        $config         = config(DigiflazzConfig::class);
        $this->http     = $http ?? service('curlrequest');
        $this->baseUrl  = rtrim(env($config->baseUrlEnvKey, $config->defaultBaseUrl), '/');
        $this->username = (string) env($config->usernameEnvKey, '');
        $this->apiKey   = (string) env($config->apiKeyEnvKey, '');
    }

    private function buildSignature(): string
    {
        return md5($this->username . $this->apiKey . 'pricelist');
    }

    private function canCall(): bool
    {
        return $this->username !== '' && $this->apiKey !== '';
    }

    public function priceList(): array
    {
        if (! $this->canCall()) {
            return [
                'status'  => 'stub',
                'message' => 'Digiflazz credentials not configured; running in stub mode.',
                'data'    => [],
            ];
        }

        $payload = [
            'cmd'       => 'prepaid',
            'username'  => $this->username,
            'sign'      => $this->buildSignature(),
        ];

        try {
            $response = $this->http->post($this->baseUrl . '/price-list', [
                'json' => $payload,
            ]);

            $data = json_decode($response->getBody(), true) ?? [];

            return [
                'status' => 'ok',
                'raw'    => $data,
            ];
        } catch (\Throwable $e) {
            // Fallback stub on error
            return [
                'status'  => 'error',
                'message' => 'Failed to call Digiflazz price list: ' . $e->getMessage(),
                'data'    => [],
            ];
        }

    public function inquire(string $refId): array
    {
        return [
            'status'  => 'stub',
            'ref_id'  => $refId,
            'message' => 'Digiflazz inquiry stub.',
        ];
    }

    public function topup(array $payload): array
    {
        return [
            'status'  => 'stub',
            'payload' => $payload,
            'message' => 'Digiflazz topup stub.',
        ];
    }
}
