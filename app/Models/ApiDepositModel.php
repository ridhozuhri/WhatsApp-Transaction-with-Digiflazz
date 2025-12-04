<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiDepositModel extends Model
{
    protected $table            = 'api_deposits';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'api_user_id',
        'deposit_code',
        'amount',
        'channel',
        'status',
        'requested_at',
        'confirmed_at',
        'meta',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'meta' => 'json',
    ];

    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

