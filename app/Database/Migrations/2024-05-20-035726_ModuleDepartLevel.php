<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class ModuleDepartLevel extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'mdl_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'mdl_depart_id' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'mdl_level_id' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'mdl_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('mdl_id');
        $this->forge->createTable('m_depart_level');
    }

    public function down()
    {
        $this->forge->dropTable('m_depart_level');
    }
}
