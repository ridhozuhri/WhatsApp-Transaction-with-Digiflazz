<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiRequestLogModel extends Model
{
    protected $table            = 'api_request_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'api_user_id',
        'api_key_id',
        'endpoint',
        'http_method',
        'request_ip',
        'request_id',
        'status_code',
        'duration_ms',
        'error_code',
        'request_body',
        'response_body',
        'created_at',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'request_body'  => 'json',
        'response_body' => 'json',
    ];

    protected array $castHandlers = [];

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

