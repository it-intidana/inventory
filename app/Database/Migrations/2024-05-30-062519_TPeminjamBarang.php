<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TPeminjamBarang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tpb_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tb_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tbi_id' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tpb_nama' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpb_nip' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => null,
            ],
            'tpb_divisi' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tpb_posisi' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpb_jumlah' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpb_keperluan' => [
                'type' => 'text',
            ],
            'tpb_start_date' => [
                'type' => 'date',
            ],
            'tpb_end_date' => [
                'type' => 'date',
                'default' => null,
            ],            
            'tpb_progress' => [
                'type' => 'int',
                'constraint' => 1,
            ],            
            'tpb_active' => [
                'type' => 'int',
                'constraint' => 1,
            ],            
            'tpb_status' => [
                'type' => 'varchar',
                'constraint' => 25,
            ],
            'tpb_useride' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpb_userupde' => [
                'type' => 'int',
                'constraint' => 11,
                'null' => true
            ],
            'tpb_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'tpb_updated_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('tpb_id');
        $this->forge->createTable('t_peminjam_barang');
    }

    public function down()
    {
        $this->forge->dropTable('t_peminjam_barang');
    }
}
