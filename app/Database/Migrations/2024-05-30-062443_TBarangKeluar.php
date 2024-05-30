<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TBarangKeluar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tbk_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'tb_id' => [
                'type' => 'INT',
                'constraint' => 11
            ],            
            'tbk_date' => [
                'type' => 'DATE',
            ],
            'tbk_jumlahkeluar' => [
                'type' => 'INT',
                'constraint' => 11,                
            ],
            'tbk_keperluan' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'tbk_noso' => [
                'type' => 'VARCHAR',
                'constraint' => 50,                
            ],
            'tbk_note' => [
                'type' => 'TEXT',
            ],
            'tbk_useride' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tbk_userupde' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'tbk_created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tbk_updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);
        $this->forge->addPrimaryKey('tbk_id');
        $this->forge->createTable('t_barang_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('t_barang_keluar');
    }
}
