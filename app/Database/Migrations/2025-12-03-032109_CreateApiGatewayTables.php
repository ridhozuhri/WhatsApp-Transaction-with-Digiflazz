<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateApiGatewayTables extends Migration
{
    public function up()
    {
        // API keys attached to api_users
        $this->forge->addField([
            'id'           => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'api_user_id'  => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'key'          => [
                'type'       => 'CHAR',
                'constraint' => 64,
            ],
            'secret'       => [
                'type'       => 'CHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'type'         => [
                'type'       => 'ENUM',
                'constraint' => ['read_only', 'transaction', 'webhook', 'admin'],
                'default'    => 'transaction',
            ],
            'label'        => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'rate_limit_tier' => [
                'type'       => 'ENUM',
                'constraint' => ['free', 'premium', 'enterprise'],
                'default'    => 'free',
            ],
            'allowed_ips'  => [
                'type' => 'TEXT',
                'null' => true,
                // comma-separated IPv4/IPv6 or CIDR
            ],
            'expires_at'   => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'last_used_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'status'       => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'revoked', 'expired'],
                'default'    => 'active',
            ],
            'created_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->addKey('key', false, true);
        $this->forge->createTable('api_keys', true);

        // API access tokens (JWT reference)
        $this->forge->addField([
            'id'          => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'api_user_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'api_key_id'  => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'jti'         => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'token_type'  => [
                'type'       => 'ENUM',
                'constraint' => ['access', 'refresh'],
                'default'    => 'access',
            ],
            'issued_at'   => [
                'type' => 'DATETIME',
            ],
            'expires_at'  => [
                'type' => 'DATETIME',
            ],
            'revoked_at'  => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'revoked_reason' => [
                'type' => 'VARCHAR',
                'constraint' => 191,
                'null' => true,
            ],
            'meta'        => [
                'type' => 'JSON',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->addKey('api_key_id');
        $this->forge->addKey('jti', false, true);
        $this->forge->createTable('api_tokens', true);

        // API request logs (auditing & analytics)
        $this->forge->addField([
            'id'           => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'api_user_id'  => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'api_key_id'   => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'endpoint'     => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'http_method'  => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'request_ip'   => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'request_id'   => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'status_code'  => [
                'type'       => 'SMALLINT',
                'unsigned'   => true,
            ],
            'duration_ms'  => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'error_code'   => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'request_body' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'response_body' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->addKey('api_key_id');
        $this->forge->addKey('endpoint');
        $this->forge->addKey('request_id', false, true);
        $this->forge->createTable('api_request_logs', true);

        // Simple rate-limit counter per key & window
        $this->forge->addField([
            'id'           => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'api_key_id'   => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'window_start' => [
                'type' => 'DATETIME',
            ],
            'window_size'  => [
                'type'       => 'INT',
                'unsigned'   => true,
                'comment'    => 'window size in seconds',
            ],
            'max_requests' => [
                'type'       => 'INT',
                'unsigned'   => true,
            ],
            'current_count' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'default'    => 0,
            ],
            'created_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_key_id');
        $this->forge->addKey(['api_key_id', 'window_start']);
        $this->forge->createTable('api_rate_limits', true);
    }

    public function down()
    {
        $this->forge->dropTable('api_rate_limits', true);
        $this->forge->dropTable('api_request_logs', true);
        $this->forge->dropTable('api_tokens', true);
        $this->forge->dropTable('api_keys', true);
    }
}
