<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogSuratEksternal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlse_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tse_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tlse_useride' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tlse_keterangan' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'tlse_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('tlse_id');
        $this->forge->createTable('t_log_surat_eksternal');
    }

    public function down()
    {
       $this->forge->dropTable('t_log_surat_eksternal');
    }
}
