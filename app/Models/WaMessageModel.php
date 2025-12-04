<?php

namespace App\Models;

use CodeIgniter\Model;

class WaMessageModel extends Model
{
    protected $table            = 'wa_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'wa_account_id',
        'direction',
        'phone',
        'message_type',
        'content',
        'media_url',
        'status',
        'provider_message_id',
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

