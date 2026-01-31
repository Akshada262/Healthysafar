<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMenuChangeUsedToSubscriptions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscriptions', [
            'menu_change_used' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'after' => 'postponement_used',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscriptions', 'menu_change_used');
    }
}
