<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TIbi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ti_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ti_kode_cabang' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_kode_nama_ao' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_nomor_id' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'ti_nama_calon_debitur' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'ti_kode_jenis_kredit' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_tanggal_submit_dokumen' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'ti_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'ti_jns_usaha' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_plan' => [
                'type'       => 'VARCHAR',
                'constraint' => '6',
            ],
            'ti_chg_iap' => [
                'type'       => 'DATE',
                'null' => true,
            ],
            'ti_plafond' => [
                'type' => 'DOUBLE',
                'constraint'     => "16,2",
            ],
            'ti_date_of_birth' => [
                'type'       => 'DATE',
            ],
            'ti_gender' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_jenis_nasabah' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_domisili' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_userid' => [
                'type' => 'VARCHAR',
                'constraint' => '10',
            ],
            'ti_progress_id' => [
                'type' => 'VARCHAR',
                'constraint' => '1',
            ],
            'ti_status_credit' => [
                'type' => 'VARCHAR',
                'constraint' => '6',
                'null' => true,
            ],
            'ti_businesscd' => [
                'type' => 'VARCHAR',
                'constraint' => '3',
                'null' => true,
            ],
            'ti_keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ti_status' => [
                'type' => 'VARCHAR',
                'constraint' => '1',
                'null' => true,
            ],
            'ti_useride' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'ti_useridu' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'ti_update_dte datetime default current_timestamp',
            'ti_update_dtu datetime default current_timestamp on update current_timestamp',
            'ti_delete_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('ti_id', true);
        $this->forge->createTable('t_ibi');
    }

    public function down()
    {
        $this->forge->dropTable('t_ibi');
    }
}
