<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeliveryDaysToSubscriptionPlans extends Migration
{
    public function up()
    {
        $this->forge->addColumn('subscription_plans', [
            'delivery_days' => [
                'type' => 'json',
                'null' => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('subscription_plans', 'delivery_days');
    }
}
