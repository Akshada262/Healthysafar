<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLockedToSubscriptionDeliveries extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscription_deliveries', [
            'is_locked' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'status',
            ],
            'locked_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'is_locked',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscription_deliveries', ['is_locked', 'locked_at']);
    }
}
