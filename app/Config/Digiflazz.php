<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Digiflazz extends BaseConfig
{
    public string $baseUrlEnvKey  = 'digiflazz.baseUrl';
    public string $usernameEnvKey = 'digiflazz.username';
    public string $apiKeyEnvKey   = 'digiflazz.apiKey';

    public string $defaultBaseUrl = 'https://api.digiflazz.com/v1';
}
