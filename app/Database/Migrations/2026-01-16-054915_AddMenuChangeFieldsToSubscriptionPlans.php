<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMenuChangeFieldsToSubscriptionPlans extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscription_plans', [
            'menu_change_enabled' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'choice_per_day_limit',
            ],
            'menu_change_limit' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'after' => 'menu_change_enabled',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscription_plans', ['menu_change_enabled', 'menu_change_limit']);
    }
}
