<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Tpermission extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tp_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tp_department_id' => [
                'type' => 'varchar',
                'constraint' => 100,
            ],
            'tp_level_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tp_menu_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tp_submenu_id' => [
                'type' => 'int',
                'constraint' => 11,
                'null' => true
            ],
            'created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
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
