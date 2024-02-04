<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TSuratInternal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tsi_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tsi_nomor' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tsi_perihal' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tsi_bulan' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tsi_tahun' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tsi_diminta_oleh' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tsi_req_initial' => [
                'type' => 'varchar',
                'constraint' => 10,
            ],
            'tsi_divisi' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tsi_disetujui_oleh' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tsi_status' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tsi_created_at' => [
                'type' => 'datetime',
            ],
            'tsi_updated_at' => [
                'type' => 'datetime',
            ],
            'tsi_deleted_at' => [
                'type' => 'datetime',
            ],
        ]);
        $this->forge->addPrimaryKey('tsi_id');
        $this->forge->createTable('t_surat_internal');
    }

    public function down()
    {
        $this->forge->dropTable('t_surat_internal');
    }
}
