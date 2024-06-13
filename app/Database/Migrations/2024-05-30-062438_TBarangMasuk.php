<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TBarangMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tbm_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'tb_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tbm_merek' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tbm_cabang' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],            
            'tbm_kantor' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tbm_kode' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tbm_noorder' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tbm_date' => [
                'type' => 'DATE',
            ],            
            'tbm_satuan' => [
                'type' => 'int',
                'constraint' => 11,                
            ],            
            'tbm_jumlahharga' => [
                'type' => 'INT',
                'constraint' => 11,  
            ],
            'tbm_jumlahmasuk' => [
                'type' => 'INT',
                'constraint' => 11,                
            ],           
            'tbm_keterangan' => [
                'type' => 'TEXT',
                'default' => '-'
            ],            
            'tbm_progress' => [
                'type' => 'INT',
                'default' => 0
            ],
            'tbm_status' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbm_useride' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tbm_userupde' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => null
            ],
            'tbm_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tbm_updated_at' => [
                'type' => 'timestamp',
                'default' => null
            ]
        ]);
        $this->forge->addPrimaryKey('tbm_id');
        $this->forge->createTable('t_barang_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('t_barang_masuk');
    }
}
