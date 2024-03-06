<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogPeminjamMobil extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlpm_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tpm_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tlpm_useride' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tlpm_message' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'tlpm_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('tlpm_id');
        $this->forge->createTable('t_log_peminjam_mobil');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_peminjam_mobil');
    }
}
