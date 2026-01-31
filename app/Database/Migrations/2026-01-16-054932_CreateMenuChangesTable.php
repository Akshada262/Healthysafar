<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMenuChangesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'subscription_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'delivery_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'old_menu_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'new_menu_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'changed_by' => [
                'type' => 'ENUM',
                'constraint' => ['customer', 'admin'],
                'default' => 'customer',
            ],
            'changed_at' => [
                'type' => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('subscription_id');
        $this->forge->addKey('delivery_id');
        $this->forge->createTable('menu_changes');
    }

    public function down()
    {
        $this->forge->dropTable('menu_changes');
    }
}
