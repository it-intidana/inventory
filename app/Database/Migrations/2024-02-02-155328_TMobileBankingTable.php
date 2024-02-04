<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TMobileBankingTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tmb_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true,
            ],
            'mb_no_rekening' => [
                'type' => 'varchar',
                'constraint' => 30,
                'null' =>true,
            ],
            'mb_user_id' => [
                'type' => 'varchar',
                'constraint' => 30,
                'null' =>true,
            ],
            'mb_tujuan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'mb_nama_pelanggan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'mb_harga_pokok' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'mb_biaya_admin' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'mb_jumlah' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'mb_no_reff' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'mb_tgl_eksekusi' => [
                'type' => 'datetime',
            ],
            'mb_status' => [
                'type' => 'varchar',
                'constraint' => 20,
                'null' =>true,
            ],
            'mb_tgl_transaksi' => [
                'type' => 'date',
                'null' => true,
            ],
            'mb_useride' => [
                'type' => 'varchar',
                'constraint' => 15,
                'null' => true
            ],
            'mb_update_dte' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('tmb_id');
        $this->forge->createTable('t_mobile_banking');
    }

    public function down()
    {
        $this->forge->dropTable('t_mobile_banking');
    }
}
