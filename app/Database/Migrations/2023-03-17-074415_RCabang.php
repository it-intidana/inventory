<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RCabang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'rc_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'rc_kode_cabang' => [
                'type'       => 'INT',
                'constraint' => '5',
            ],
            'rc_attachment' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'rc_date' => [
                'type'       => 'DATE',
                'null' => true,
            ],
            'rc_useride' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'rc_update_dte datetime default current_timestamp',
            'rc_update_dtu datetime default current_timestamp on update current_timestamp'
        ]);
        $this->forge->addKey('rc_id', true);
        $this->forge->createTable('r_cabang');
    }

    public function down()
    {
        $this->forge->dropTable('r_cabang');
    }
}
