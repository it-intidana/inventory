<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlb_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true  
            ],
            'tb_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tlb_username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tlb_keterangan' => [
                'type' => 'TEXT',
            ],
            'tlb_status' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],            
            'tlb_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('tlb_id');
        $this->forge->createTable('t_log_barang');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_barang');
    }
}
