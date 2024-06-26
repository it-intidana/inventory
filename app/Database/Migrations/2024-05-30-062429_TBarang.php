<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tb_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'tb_name' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tb_desc' => [
                'type' => 'TEXT'
            ],
            'tb_category' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tb_kode' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tb_jenis' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],            
            'tb_stok' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'tb_minstok' => [
                'type' => 'INT',
                'constraint' => 11
            ],                       
            'tb_dipinjam' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => null
            ],
            'tb_useride' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tb_userupde' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'tb_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tb_updated_at' => [
                'type' => 'timestamp',
                'null' => true,
            ],
            'tb_deleted_at' => [
                'type' => 'timestamp',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('tb_id');
        $this->forge->createTable('t_barang');
    }

    public function down()
    {
        $this->forge->dropTable('t_barang');
    }
}
