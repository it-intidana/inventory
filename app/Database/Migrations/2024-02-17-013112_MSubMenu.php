<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class MSubMenu extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ms_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'ms_name' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'ms_url' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'ms_menu_id' => [
                'type' => 'int',
                'constraint' => 11
            ],
            'ms_order' => [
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
        $this->forge->addPrimaryKey('ms_id');
        $this->forge->createTable('m_sub_menu');
    }

    public function down()
    {
        $this->forge->dropTable('m_sub_menu');
    }
}
