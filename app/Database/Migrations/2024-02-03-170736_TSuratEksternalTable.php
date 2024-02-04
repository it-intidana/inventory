<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TSuratEksternalTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tse_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tse_nomor' => [
                'type' => 'varchar',
                'constraint' => 20,
                'null' => true,
            ],
            'tse_perihal' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tse_bulan' => [
                'type' => 'varchar',
                'constraint' => 5,
                'null' => true,
            ],
            'tse_tahun' => [
                'type' => 'varchar',
                'constraint' => 5,
                'null' => true,
            ],
            'tse_diminta_oleh' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tse_req_initial' => [
                'type' => 'varchar',
                'constraint' => 20,
                'null' => true,
            ],
            'tse_divisi' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tse_divisi_initial' => [
                'type' => 'varchar',
                'constraint' => 10,
                'null' => true,
            ],
            'tse_disetujui_oleh' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'tse_status' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tse_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'tse_updated_at' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            'tse_deleted_at' => [
                'type' => 'datetime',
                'null' =>true,
            ],
        ]);
        $this->forge->addPrimaryKey('tse_id');
        $this->forge->createTable('t_surat_eksternal');
    }

    public function down()
    {
        $this->forge->dropTable('t_surat_eksternal');
    }
}
