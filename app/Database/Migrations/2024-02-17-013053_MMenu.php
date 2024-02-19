<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MMenu extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'm_id' => [
                'type' => 'int',
                'constraint' => 11,                
                'auto_increment' => true
            ],
            'm_name' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'm_url' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],            
            'm_icon' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'm_parent' => [
                'type' => 'int',
                'constraint' => 1,
                'default' => 0
            ],
            'm_module_id' => [
                'type' => 'int',
                'constraint' => 1,
                'default' => 1
            ],
            'created_at' => [
                'type' => 'datetime',
                'default' => date('Y-m-d H:i:s')
            ],
            'updated_at' => [
                'type' => 'datetime',
                'default' => date('Y-m-d H:i:s')
            ],
        ]);
        $this->forge->addPrimaryKey('m_id');
        $this->forge->createTable('m_menu');
    }

    public function down()
    {
        $this->forge->dropTable('m_menu');
    }
}
