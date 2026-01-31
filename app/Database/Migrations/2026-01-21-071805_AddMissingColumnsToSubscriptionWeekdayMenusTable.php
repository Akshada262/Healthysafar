<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingColumnsToSubscriptionWeekdayMenusTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscription_weekday_menus', [
            'menu_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'weekday',
            ],
            'short_description' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'menu_name',
            ],
            'long_description' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'short_description',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'long_description',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscription_weekday_menus', 'menu_name');
        $this->forge->dropColumn('subscription_weekday_menus', 'short_description');
        $this->forge->dropColumn('subscription_weekday_menus', 'long_description');
        $this->forge->dropColumn('subscription_weekday_menus', 'is_active');
    }
}
