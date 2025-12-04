<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\JwtService;
use App\Models\ApiKeyModel;
use App\Models\ApiTokenModel;
use App\Models\ApiUserModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Api as ApiConfig;
use Exception;

class AuthController extends BaseController
{
    protected ApiUserModel $apiUsers;
    protected ApiKeyModel $apiKeys;
    protected ApiTokenModel $apiTokens;
    protected JwtService $jwt;
    protected ApiConfig $apiConfig;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->apiUsers  = new ApiUserModel();
        $this->apiKeys   = new ApiKeyModel();
        $this->apiTokens = new ApiTokenModel();
        $this->jwt       = new JwtService();
        $this->apiConfig = config(ApiConfig::class);
    }

    public function register(): ResponseInterface
    {
        $body = $this->request->getJSON(true) ?? [];

        $company = trim($body['company_name'] ?? '');
        $email   = trim($body['contact_email'] ?? '');

        if ($company === '' || $email === '') {
            return $this->failValidation('company_name and contact_email are required.');
        }

        $userCode = 'API-' . strtoupper(bin2hex(random_bytes(3)));

        $apiUserId = $this->apiUsers->insert([
            'user_code'     => $userCode,
            'company_name'  => $company,
            'contact_email' => $email,
            'contact_phone' => $body['contact_phone'] ?? null,
            'status'        => 'pending',
            'tier'          => 'free',
            'notes'         => $body['notes'] ?? null,
        ], true);

        $apiKey = bin2hex(random_bytes(32));
        $secret = bin2hex(random_bytes(32));

        $this->apiKeys->insert([
            'api_user_id'    => $apiUserId,
            'key'            => $apiKey,
            'secret'         => $secret,
            'type'           => 'transaction',
            'label'          => 'Default Transaction Key',
            'rate_limit_tier'=> 'free',
            'status'         => 'active',
        ]);

        return $this->respondCreated([
            'data' => [
                'user_code' => $userCode,
                'api_key'   => $apiKey,
                'api_secret'=> $secret,
                'status'    => 'pending',
            ],
            'meta' => [
                'message' => 'API user registered. Awaiting approval.',
            ],
        ]);
    }

    public function login(): ResponseInterface
    {
        $body = $this->request->getJSON(true) ?? [];

        $apiKey   = trim($body['api_key'] ?? '');
        $apiSecret = trim($body['api_secret'] ?? '');

        if ($apiKey === '' || $apiSecret === '') {
            return $this->failValidation('api_key and api_secret are required.');
        }

        $keyRow = $this->apiKeys
            ->where('key', $apiKey)
            ->where('secret', $apiSecret)
            ->where('status', 'active')
            ->first();

        if (! $keyRow) {
            return $this->failUnauthorized('Invalid API credentials.');
        }

        $user = $this->apiUsers
            ->where('id', $keyRow['api_user_id'])
            ->where('status', 'active')
            ->first();

        if (! $user) {
            return $this->failUnauthorized('API user is not active.');
        }

        $claims = [
            'sub'        => (string) $user['id'],
            'api_user'   => [
                'id'    => (int) $user['id'],
                'code'  => $user['user_code'],
                'tier'  => $user['tier'],
            ],
            'api_key_id' => (int) $keyRow['id'],
        ];

        try {
            $accessToken  = $this->jwt->generate($claims, false);
            $refreshToken = $this->jwt->generate($claims, true);
        } catch (Exception $e) {
            return $this->failServerError('Unable to generate token.');
        }

        $now = date('Y-m-d H:i:s');

        $this->apiTokens->insert([
            'api_user_id' => $user['id'],
            'api_key_id'  => $keyRow['id'],
            'jti'         => json_decode(base64_decode(explode('.', $accessToken)[1]), true)['jti'] ?? null,
            'token_type'  => 'access',
            'issued_at'   => $now,
            'expires_at'  => date('Y-m-d H:i:s', time() + $this->apiConfig->jwtAccessTtl),
        ]);

        return $this->respond([
            'data' => [
                'access_token'  => $accessToken,
                'refresh_token' => $refreshToken,
                'token_type'    => 'Bearer',
                'expires_in'    => $this->apiConfig->jwtAccessTtl,
            ],
            'meta' => [
                'message' => 'Authentication successful.',
            ],
        ]);
    }

    public function refresh(): ResponseInterface
    {
        $body         = $this->request->getJSON(true) ?? [];
        $refreshToken = trim($body['refresh_token'] ?? '');

        if ($refreshToken === '') {
            return $this->failValidation('refresh_token is required.');
        }

        try {
            $payload = $this->jwt->decode($refreshToken);
        } catch (Exception $e) {
            return $this->failUnauthorized('Invalid refresh token.');
        }

        if (($payload['typ'] ?? '') !== 'refresh') {
            return $this->failUnauthorized('Token is not a refresh type.');
        }

        $claims = [
            'sub'        => $payload['sub'] ?? null,
            'api_user'   => $payload['api_user'] ?? null,
            'api_key_id' => $payload['api_key_id'] ?? null,
        ];

        try {
            $newAccessToken = $this->jwt->generate($claims, false);
        } catch (Exception $e) {
            return $this->failServerError('Unable to generate token.');
        }

        return $this->respond([
            'data' => [
                'access_token' => $newAccessToken,
                'token_type'   => 'Bearer',
                'expires_in'   => $this->apiConfig->jwtAccessTtl,
            ],
            'meta' => [
                'message' => 'Token refreshed.',
            ],
        ]);
    }

    public function profile(): ResponseInterface
    {
        // Placeholder; will be wired after JWT middleware.
        return $this->respond([
            'data' => [
                'message' => 'Profile endpoint skeleton.',
            ],
        ]);
    }

    private function respond(array $body, int $statusCode = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON($body);
    }

    private function respondCreated(array $body): ResponseInterface
    {
        return $this->respond($body, 201);
    }

    private function failValidation(string $message): ResponseInterface
    {
        return $this->respond([
            'error' => [
                'type'    => 'validation_error',
                'message' => $message,
            ],
        ], 422);
    }

    private function failUnauthorized(string $message): ResponseInterface
    {
        return $this->respond([
            'error' => [
                'type'    => 'unauthorized',
                'message' => $message,
            ],
        ], 401);
    }

    private function failServerError(string $message): ResponseInterface
    {
        return $this->respond([
            'error' => [
                'type'    => 'server_error',
                'message' => $message,
            ],
        ], 500);
    }
}

