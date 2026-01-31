<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMenuDescriptions extends Migration
{
    public function up()
    {
        $columns = [];
        if (!$this->db->fieldExists('short_description', 'menus')) {
            $columns['short_description'] = [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'menu_name'
            ];
        }
        if (!$this->db->fieldExists('long_description', 'menus')) {
            $columns['long_description'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'short_description'
            ];
        }
        if (!empty($columns)) {
            $this->forge->addColumn('menus', $columns);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('menus', 'short_description');
        $this->forge->dropColumn('menus', 'long_description');
    }
}
