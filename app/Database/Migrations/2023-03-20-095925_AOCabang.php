<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AOCabang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ac_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ac_kode_cabang' => [
                'type'       => 'VARCHAR',
                'constraint' => '5',
            ],
            'ac_employee_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
            ],
            'ac_nama_ao' => [
                'type'       => 'VARCHAR',
                'constraint' => '125',
            ],
            'ac_businesscd' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'null' => true,
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp',
            'ac_delete_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('ac_id', true);
        $this->forge->createTable('ao_cabang');
    }

    public function down()
    {
        $this->forge->dropTable('ao_cabang');
    }
}
