<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TTransactionTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ttr_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true,
            ],
            'ttr_no_rekening' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'ttr_user_id' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'ttr_tujuan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'ttr_nama_pelanggan' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'ttr_harga_pokok' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'ttr_biaya_admin' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'ttr_jumlah' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'ttr_no_reff' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'ttr_tgl_eksekusi' => [
                'type' => 'datetime',
            ],
            'ttr_status' => [
                'type' => 'varchar',
                'constraint' => 20,
                'null' => true,
            ],
            'ttr_tgl_transaksi' => [
                'type' => 'date',
                'null' => true,
            ],
            'ttr_useride' => [
                'type' => 'varchar',
                'constraint' => 15,
                'null' => true,
            ],
            'ttr_update_dte' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('ttr_id');
        $this->forge->createTable('t_transaction');
    }

    public function down()
    {
        $this->forge->dropTable('t_transaction');
    }
}
