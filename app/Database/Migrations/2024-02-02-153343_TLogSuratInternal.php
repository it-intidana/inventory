<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogSuratInternal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlsi_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tsi_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tlsi_useride' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tlsi_keterangan' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'tlsi_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('tlsi_id');
        $this->forge->createTable('t_log_surat_internal');
    }

    public function down()
    {
       $this->forge->dropTable('t_log_surat_internal');
    }
}
