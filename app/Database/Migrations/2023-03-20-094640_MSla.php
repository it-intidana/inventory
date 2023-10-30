<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Msla extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ms_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ms_tl_id' => [
                'type'       => 'INT',
                'constraint' => '1',
            ],
            'ms_tl_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '125',
            ],
            'ms_sla' => [
                'type' => 'INT',
                'constraint' => '2',
                'null' => true,
            ],
            'colspan' => [
                'type' => 'INT',
                'constraint' => '1',
                'null' => true,
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp'
        ]);
        $this->forge->addKey('ms_id', true);
        $this->forge->createTable('m_sla');
    }

    public function down()
    {
        $this->forge->dropTable('m_sla');
    }
}
