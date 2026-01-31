<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageColumnToMenus extends Migration
{
    public function up()
    {
        $this->forge->addColumn('menus', [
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
        $this->forge->dropColumn('menus', 'image');
    }
}
