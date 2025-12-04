<?php

namespace App\Libraries;

use CodeIgniter\Config\Services;
use Config\Api as ApiConfig;
use DateInterval;
use DateTimeImmutable;
use Exception;

class JwtService
{
    private ApiConfig $config;

    public function __construct(?ApiConfig $config = null)
    {
        $this->config = $config ?? config(ApiConfig::class);
    }

    private function getSecret(): string
    {
        $env = env($this->config->jwtSecretEnvKey);
        if (! $env) {
            // fallback to encryption key if available
            $env = env('encryption.key', '');
        }

        if ($env === '') {
            throw new Exception('JWT secret is not configured.');
        }

        return $env;
    }

    public function generate(array $claims, bool $refresh = false): string
    {
        $now   = new DateTimeImmutable('now');
        $ttl   = $refresh ? $this->config->jwtRefreshTtl : $this->config->jwtAccessTtl;
        $exp   = $now->add(new DateInterval('PT' . $ttl . 'S'))->getTimestamp();
        $jti   = bin2hex(random_bytes(16));

        $payload = array_merge([
            'iss' => base_url(),
            'iat' => $now->getTimestamp(),
            'exp' => $exp,
            'jti' => $jti,
            'typ' => $refresh ? 'refresh' : 'access',
        ], $claims);

        return $this->encode($payload);
    }

    public function encode(array $payload): string
    {
        $header = [
            'alg' => $this->config->jwtSigner,
            'typ' => 'JWT',
        ];

        $segments = [
            $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES)),
            $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES)),
        ];

        $signingInput = implode('.', $segments);
        $signature    = hash_hmac('sha256', $signingInput, $this->getSecret(), true);

        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    public function decode(string $token): array
    {
        [$header64, $payload64, $signature64] = explode('.', $token);

        $header    = json_decode($this->base64UrlDecode($header64), true) ?? [];
        $payload   = json_decode($this->base64UrlDecode($payload64), true) ?? [];
        $signature = $this->base64UrlDecode($signature64);

        if (($header['alg'] ?? '') !== $this->config->jwtSigner) {
            throw new Exception('JWT algorithm mismatch.');
        }

        $expected = hash_hmac('sha256', $header64 . '.' . $payload64, $this->getSecret(), true);

        if (! hash_equals($expected, $signature)) {
            throw new Exception('JWT signature invalid.');
        }

        $now = time();
        if (isset($payload['exp']) && $payload['exp'] < $now) {
            throw new Exception('JWT has expired.');
        }

        return $payload;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $padLen = 4 - $remainder;
            $data  .= str_repeat('=', $padLen);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }
}

