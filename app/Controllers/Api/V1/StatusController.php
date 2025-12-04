<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use CodeIgniter\HTTP\ResponseInterface;

class StatusController extends BaseApiController
{
    public function health(): ResponseInterface
    {
        return $this->respondSuccess([
            'uptime_ms' => (int) (microtime(true) * 1000),
            'timestamp' => date(DATE_ATOM),
        ], [
            'message' => 'OK',
        ]);
    }
}

