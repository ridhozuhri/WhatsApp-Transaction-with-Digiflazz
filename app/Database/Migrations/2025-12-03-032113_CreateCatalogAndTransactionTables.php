<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCatalogAndTransactionTables extends Migration
{
    public function up()
    {
        // Product categories
        $this->forge->addField([
            'id'          => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'slug'        => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'name'        => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'position'    => [
                'type'       => 'INT',
                'unsigned'   => true,
                'default'    => 0,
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
        $this->forge->createTable('product_categories', true);

        // Products synced from Digiflazz
        $this->forge->addField([
            'id'             => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id'    => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'sku'            => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'provider_code'  => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'name'           => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'description'    => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'base_price'     => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
                'default'    => 0,
            ],
            'markup_type'    => [
                'type'       => 'ENUM',
                'constraint' => ['flat', 'percent'],
                'default'    => 'flat',
            ],
            'markup_value'   => [
                'type'       => 'DECIMAL',
                'constraint' => '10,4',
                'default'    => 0,
            ],
            'min_price'      => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
                'default'    => 0,
            ],
            'max_price'      => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
                'default'    => 0,
            ],
            'status'         => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
            ],
            'raw_payload'    => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'     => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'     => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('category_id');
        $this->forge->addKey('provider_code');
        $this->forge->createTable('products', true);

        // Per-API-user pricing overrides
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
            'product_id'   => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'custom_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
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
        $this->forge->addKey('product_id');
        $this->forge->addUniqueKey(['api_user_id', 'product_id']);
        $this->forge->createTable('product_prices', true);

        // Transactions (top-level)
        $this->forge->addField([
            'id'                => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'api_user_id'       => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'api_key_id'        => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'product_id'        => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'trx_code'          => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'unique'     => true,
            ],
            'external_ref'      => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'comment'    => 'client-supplied reference',
            ],
            'target'            => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'request_payload'   => [
                'type' => 'JSON',
                'null' => true,
            ],
            'provider_ref'      => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'provider_status'   => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'status'            => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'processing', 'success', 'failed', 'cancelled', 'refunded'],
                'default'    => 'pending',
            ],
            'amount'            => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'fee'               => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
                'default'    => 0,
            ],
            'total_deducted'    => [
                'type'       => 'DECIMAL',
                'constraint' => '20,4',
            ],
            'requested_at'      => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'completed_at'      => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'meta'              => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'        => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'        => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('api_user_id');
        $this->forge->addKey('product_id');
        $this->forge->addKey('external_ref');
        $this->forge->addKey('provider_ref');
        $this->forge->createTable('transactions', true);

        // Transaction status timeline
        $this->forge->addField([
            'id'           => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transaction_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'status'       => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'description'  => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'snapshot'     => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'   => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('transaction_id');
        $this->forge->createTable('transaction_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('transaction_logs', true);
        $this->forge->dropTable('transactions', true);
        $this->forge->dropTable('product_prices', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('product_categories', true);
    }
}
