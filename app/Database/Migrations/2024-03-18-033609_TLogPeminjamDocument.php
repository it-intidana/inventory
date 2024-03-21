<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogPeminjamDocument extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlpd_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tpd_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tlpd_useride' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tlpd_keterangan' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'tlpd_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('tlpd_id');
        $this->forge->createTable('t_log_peminjam_document');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_peminjam_document');
    }
}
