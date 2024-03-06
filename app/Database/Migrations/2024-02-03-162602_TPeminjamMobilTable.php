<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TPeminjamMobilTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tpm_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tm_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpm_nama' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpm_divisi' => [
                'type' => 'varchar',
                'constraint' => 30,
                'null' => true
            ],
            'tpm_posisi' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpm_keperluan' => [
                'type' => 'text',
            ],
            'tpm_start_date' => [
                'type' => 'datetime',
            ],
            'tpm_end_date' => [
                'type' => 'datetime',
            ],
            'tpm_start_km' => [
                'type' => 'int',
                'constraint' => 10,
                'null' =>true,
            ],
            'tpm_end_km' => [
                'type' => 'int',
                'constraint' => 10,
                'null' => true,
            ],
            'tpm_actual_start' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpm_actual_end' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpm_start_bbm' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'tpm_start_bbm_path' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true
            ],
            'tpm_end_bbm_path' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true
            ],
            'tpm_end_bbm' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'tpm_user_id' => [
                'type' => 'int',
                'constraint' => 11,
                'null' => true,
            ],
            'tpm_progress' => [
                'type' => 'varchar',
                'constraint' => 5,
                'null' => true,
            ],
            'tpm_is_active' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tpm_status' => [
                'type' => 'varchar',
                'constraint' => 25,
                'null' => true,
            ],
            'tpm_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('tpm_id');
        $this->forge->createTable('t_peminjam_mobil');
    }

    public function down()
    {
        $this->forge->dropTable('t_peminjam_mobil');
    }
}
