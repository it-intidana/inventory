<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogPeminjamBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlpb_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true  
            ],
            'tpb_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tlpb_username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tlpb_keterangan' => [
                'type' => 'TEXT',
            ],            
            'tlpb_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('tlpb_id');
        $this->forge->createTable('t_log_peminjam_barang');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_peminjam_barang');
    }
}
