<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWhatsappAndWebhookTables extends Migration
{
    public function up()
    {
        // WhatsApp accounts (multi-account)
        $this->forge->addField([
            'id'            => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'label'         => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'phone_number'  => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'provider'      => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'comment'    => 'e.g., baileys, official_api',
            ],
            'status'        => [
                'type'       => 'ENUM',
                'constraint' => ['disconnected', 'connecting', 'connected', 'error'],
                'default'    => 'disconnected',
            ],
            'last_connected_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'meta'          => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'    => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'    => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('phone_number');
        $this->forge->createTable('wa_accounts', true);

        // WhatsApp messages (outgoing & incoming)
        $this->forge->addField([
            'id'            => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'wa_account_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'direction'     => [
                'type'       => 'ENUM',
                'constraint' => ['out', 'in'],
            ],
            'phone'         => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'message_type'  => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'text',
            ],
            'content'       => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'media_url'     => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'status'        => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'queued',
            ],
            'provider_message_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'meta'          => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at'    => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'    => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('wa_account_id');
        $this->forge->addKey('phone');
        $this->forge->createTable('wa_messages', true);

        // WhatsApp templates
        $this->forge->addField([
            'id'          => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'code'        => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'name'        => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
            ],
            'body'        => [
                'type' => 'TEXT',
            ],
            'variables'   => [
                'type' => 'JSON',
                'null' => true,
            ],
            'category'    => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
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
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('wa_templates', true);

        // Webhook endpoints per API user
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
            'event'       => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'target_url'  => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'secret'      => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
                'null'       => true,
            ],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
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
        $this->forge->addKey(['api_user_id', 'event']);
        $this->forge->createTable('webhook_endpoints', true);

        // Webhook dispatch logs
        $this->forge->addField([
            'id'              => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'webhook_endpoint_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],
            'event'           => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'request_url'     => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'request_body'    => [
                'type' => 'JSON',
                'null' => true,
            ],
            'response_code'   => [
                'type'       => 'SMALLINT',
                'unsigned'   => true,
                'null'       => true,
            ],
            'response_body'   => [
                'type' => 'JSON',
                'null' => true,
            ],
            'status'          => [
                'type'       => 'ENUM',
                'constraint' => ['queued', 'sent', 'failed'],
                'default'    => 'queued',
            ],
            'attempt'         => [
                'type'       => 'INT',
                'unsigned'   => true,
                'default'    => 1,
            ],
            'created_at'      => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at'      => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('webhook_endpoint_id');
        $this->forge->addKey('event');
        $this->forge->createTable('webhook_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('webhook_logs', true);
        $this->forge->dropTable('webhook_endpoints', true);
        $this->forge->dropTable('wa_templates', true);
        $this->forge->dropTable('wa_messages', true);
        $this->forge->dropTable('wa_accounts', true);
    }
}
