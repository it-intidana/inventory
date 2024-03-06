<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TSuratInternal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tsi_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tsi_nomor' => [
                'type' => 'varchar',
                'constraint' => 30,
                'null' => true,
            ],
            'tsi_perihal' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tsi_diminta_oleh' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tsi_divisi' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tsi_status' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tsi_date' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tsi_user_id' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'tsi_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tsi_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')
            ],
            'tsi_deleted_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('tsi_id');
        $this->forge->createTable('t_surat_internal');
    }

    public function down()
    {
        $this->forge->dropTable('t_surat_internal');
    }
}
