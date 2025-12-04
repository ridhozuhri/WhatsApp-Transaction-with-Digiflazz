<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'api_user_id',
        'api_key_id',
        'product_id',
        'trx_code',
        'external_ref',
        'target',
        'request_payload',
        'provider_ref',
        'provider_status',
        'status',
        'amount',
        'fee',
        'total_deducted',
        'requested_at',
        'completed_at',
        'meta',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'request_payload' => 'json',
        'meta'            => 'json',
    ];

    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

