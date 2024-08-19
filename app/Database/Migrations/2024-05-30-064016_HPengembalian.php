<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class HPengembalian extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'hp_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true  
            ],
            'tbi_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tb_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'tbk_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'hp_username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'hp_divisi' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'hp_start_date' => [
                'type' => 'DATE',
            ],
            'hp_end_date' => [
                'type' => 'DATE',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'hp_keterangan' => [
                'type' => 'TEXT',                
            ],
            'hp_approve' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'hp_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('hp_id');
        $this->forge->createTable('h_pengembalian');
    }

    public function down()
    {
        $this->forge->dropTable('h_pengembalian');
    }
}
