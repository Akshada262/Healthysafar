<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToSubscriptionWeekdayMenusTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscription_weekday_menus', [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'long_description',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscription_weekday_menus', 'image');
    }
}
