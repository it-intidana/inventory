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
            'tbi_id' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tbk_date' => [
                'type' => 'DATE',
            ],
            'tbk_selesai' => [
                'type' => 'DATE',
                'default' => null
            ],
            'tbk_jumlahkeluar' => [
                'type' => 'INT',
                'constraint' => 11,                
            ],
            'tbk_keperluan' => [
                'type' => 'TEXT',
                'default' => '-'
            ],
            'tbk_progress' => [
                'type' => 'INT',
                'default' => 0
            ],
            'tbk_status' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbk_username' => [
                'type' => 'varchar',
                'constraint' => 50,
                'null' => true,
            ],            
            'tbk_user' => [
                'type' => 'varchar',
                'constraint' => 50,
                'null' => true,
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
