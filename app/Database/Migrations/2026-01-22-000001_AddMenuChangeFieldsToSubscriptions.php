<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMenuChangeFieldsToSubscriptions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscriptions', [
            'menu_change_credits' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'menu_change_used',
            ],
            'used_menu_changes' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'menu_change_credits',
            ],
            'cutoff_hour' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 22,
                'after'      => 'used_menu_changes',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscriptions', ['menu_change_credits', 'used_menu_changes', 'cutoff_hour']);
    }
}
