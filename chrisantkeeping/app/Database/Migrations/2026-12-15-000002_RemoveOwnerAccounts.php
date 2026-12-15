<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveOwnerAccounts extends Migration
{
    public function up()
    {
        foreach (['password_resets', 'login_limits', 'owner_users', 'ci_sessions'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }

    public function down()
    {
        // Account data is intentionally not restored by rollback.
    }
}
