<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreUsersTables extends Migration
{
    public function up()
    {
        // Users: admin dashboard & internal actors
        $this->forge->addField([
            'id'          => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'uuid'        => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'email'       => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
                'unique'     => true,
            ],
            'username'    => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'role'        => [
                'type'       => 'ENUM',
                'constraint' => ['super_admin', 'admin', 'agent', 'customer'],
                'default'    => 'customer',
            ],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive', 'suspended'],
                'default'    => 'active',
            ],
            'last_login_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'last_login_ip' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'created_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'deleted_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('uuid');
        $this->forge->createTable('users', true);

        // API-specific users (logical separation)
        $this->forge->addField([
            'id'          => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_code'   => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'company_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'contact_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'contact_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'active', 'suspended'],
                'default'    => 'pending',
            ],
            'tier'        => [
                'type'       => 'ENUM',
                'constraint' => ['free', 'premium', 'enterprise'],
                'default'    => 'free',
            ],
            'notes'       => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'deleted_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->createTable('api_users', true);

        // Wallet / balance per API user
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
            'current_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
                'default'    => 0,
            ],
            'currency'    => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => 'IDR',
            ],
            'updated_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->createTable('api_wallets', true);

        // Wallet movement logs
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
            'direction'   => [
                'type'       => 'ENUM',
                'constraint' => ['credit', 'debit'],
            ],
            'amount'      => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'balance_before' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'balance_after' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'reference_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'reference_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'meta'        => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->addKey('reference_type');
        $this->forge->createTable('api_wallet_logs', true);

        // Deposits from API users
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
            'deposit_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'unique'     => true,
            ],
            'amount'      => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'channel'     => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'waiting_payment', 'paid', 'cancelled', 'failed'],
                'default'    => 'pending',
            ],
            'requested_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'confirmed_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'meta'        => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'  => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->createTable('api_deposits', true);
    }

    public function down()
    {
        $this->forge->dropTable('api_deposits', true);
        $this->forge->dropTable('api_wallet_logs', true);
        $this->forge->dropTable('api_wallets', true);
        $this->forge->dropTable('api_users', true);
        $this->forge->dropTable('users', true);
    }
}
