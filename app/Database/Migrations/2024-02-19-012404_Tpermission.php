<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Tpermission extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'tp_id' => [
            'type' => 'int',
            'constraint' => 11,
            'auto_incremenet' => true,
        ],
        'tp_karyawan' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_menu' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_submenu' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_level' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_menu_id' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_submenu_id' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'tp_user_id' => [
            'type' => 'varchar',
            'constraint' => 255,            
        ],
        'created_at' => [
            'type' => 'datetime',
            'default' => date('Y-m-d H:i:s'),
        ],
        'updated_at' => [
            'type' => 'datetime',
            'default' => date('Y-m-d H:i:s'),
        ],
        ]);

        $this->forge->addPrimaryKey('tp_id');
        $this->forge->createTable('t_permission');
    }

    public function down()
    {
        $this->forge->dropTable('t_permission');
    }
}
