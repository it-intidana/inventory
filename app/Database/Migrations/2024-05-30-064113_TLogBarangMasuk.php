<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogBarangMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlbm_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true  
            ],
            'tbm_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tlbm_username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tlbm_keterangan' => [
                'type' => 'TEXT',
            ],            
            'tlbm_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('tlbm_id');
        $this->forge->createTable('t_log_barang_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_barang_masuk');
    }
}
