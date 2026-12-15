<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiteTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'VARCHAR', 'constraint' => 128],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45],
            'timestamp' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'data' => ['type' => 'BLOB'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('timestamp');
        $this->forge->createTable('ci_sessions', true);
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'owner_slot' => ['type' => 'SMALLINT', 'constraint' => 1, 'default' => 1],
            'email' => ['type' => 'VARCHAR', 'constraint' => 254],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('owner_slot');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('owner_users', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'bucket' => ['type' => 'CHAR', 'constraint' => 64],
            'attempts' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'window_started' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'locked_until' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('bucket');
        $this->forge->createTable('login_limits', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 100],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'summary' => ['type' => 'VARCHAR', 'constraint' => 500],
            'description' => ['type' => 'TEXT'],
            'image_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('colonies', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 120],
            'title' => ['type' => 'VARCHAR', 'constraint' => 180],
            'excerpt' => ['type' => 'VARCHAR', 'constraint' => 500],
            'body' => ['type' => 'TEXT'],
            'youtube_id' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('journal_entries', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'storage_name' => ['type' => 'VARCHAR', 'constraint' => 80],
            'caption' => ['type' => 'VARCHAR', 'constraint' => 240],
            'alt_text' => ['type' => 'VARCHAR', 'constraint' => 180],
            'mime_type' => ['type' => 'VARCHAR', 'constraint' => 40],
            'byte_size' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'is_published' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('storage_name');
        $this->forge->createTable('media_assets', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 180],
            'body' => ['type' => 'TEXT'],
            'is_private' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('care_logs', true);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'owner_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'email_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'token_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'expires_at' => ['type' => 'DATETIME'],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('owner_id');
        $this->forge->addKey('email_hash');
        $this->forge->createTable('password_resets', true);
    }

    public function down()
    {
        foreach (['password_resets', 'care_logs', 'media_assets', 'journal_entries', 'colonies', 'login_limits', 'owner_users', 'ci_sessions'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
