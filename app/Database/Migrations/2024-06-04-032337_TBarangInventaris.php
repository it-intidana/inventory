<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TBarangInventaris extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tbi_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'tbi_tb_id' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => null
            ],
            'tbi_tbm_id' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => null
            ],
            'tbi_tbk_id' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => null
            ],
            'tbi_user_at' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => null
            ],
            'tbi_noinv' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => '-'
            ],
            'tbi_namainv' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbi_kondisi' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbi_noseri' => [
                'type' => 'varchar',
                'constraint' => 50,
                'default' => "-"
            ],
            'tbi_nomor' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbi_progress' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => 0
            ],
            'tbi_active' => [
                'type' => 'int',
                'constraint' => 11,
                'default' => 0
            ],
            'tbi_status' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tbi_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
        ]);
        $this->forge->addPrimaryKey('tbi_id');
        $this->forge->createTable('t_barang_inventaris');
    }

    public function down()
    {
        $this->forge->dropTable('t_barang_inventaris');
    }
}
