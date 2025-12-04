<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Api extends BaseConfig
{
    /**
     * Default API version.
     */
    public string $defaultVersion = 'v1';

    /**
     * Envelope response toggles.
     */
    public bool $useEnvelope = true;

    /**
     * JWT configuration.
     */
    public string $jwtSigner       = 'HS256';
    public string $jwtSecretEnvKey = 'jwt.secret';
    public int $jwtAccessTtl      = 3600;   // 1 hour
    public int $jwtRefreshTtl     = 604800; // 7 days

    /**
     * Rate limit tiers (per minute).
     */
    public array $rateLimitTiers = [
        'free'       => 60,
        'premium'    => 300,
        'enterprise' => 1000,
    ];

    /**
     * List of public API endpoints that do not require auth.
     */
    public array $publicEndpoints = [
        'POST /api/v1/auth/register',
        'POST /api/v1/auth/login',
        'POST /api/v1/auth/refresh',
        'GET  /api/v1/status/health',
    ];
}
