<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogBarangKeluar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlbk_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true  
            ],
            'tbk_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tlbk_username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tlbk_keterangan' => [
                'type' => 'TEXT',
            ],
            'tlbk_status' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tlbk_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('tlbk_id');
        $this->forge->createTable('t_log_barang_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_barang_keluar');
    }
}
