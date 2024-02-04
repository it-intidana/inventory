<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HTTransactionTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'htr_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true,
            ],
            'htr_no_rekening' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'htr_user_id' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'htr_tujuan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'htr_nama_pelanggan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'htr_harga_pokok' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'htr_biaya_admin' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'htr_jumlah' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'htr_no_reff' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'htr_tgl_eksekusi' => [
                'type' => 'datetime',
            ],
            'htr_status' => [
                'type' => 'varchar',
                'constraint' => 20,
            ],
            'htr_tgl_transaksi' => [
                'type' => 'date',
                'null' => true,
            ],
            'ttr_useride' => [
                'type' => 'varchar',
                'constraint' => 15,
            ],
            'ttr_update_dte' => [
                'type' => 'datetime',
            ],
            'htr_update_dte' => [
                'type' => 'datetime',
            ],
        ]);
        $this->forge->addPrimaryKey('htr_id');
        $this->forge->createTable('h_t_transaction');
    }

    public function down()
    {
        $this->forge->dropTable('h_t_transaction');
    }
}
