<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TPeminjamDocumentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tpd_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'td_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpd_divisi' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tpd_nama' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpd_posisi' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpd_keperluan' => [
                'type' => 'text',
            ],
            'tpd_start_date' => [
                'type' => 'datetime',
            ],
            'tpd_end_date' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpd_actual_start' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpd_actual_end' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpd_user_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpd_progress' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tpd_is_active' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tpd_status' => [
                'type' => 'varchar',
                'constraint' => 25,
            ],
            'tpd_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'tpd_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('tpd_id');
        $this->forge->createTable('t_peminjam_document');
    }

    public function down()
    {
        $this->forge->dropTable('t_peminjam_document');
    }
}
