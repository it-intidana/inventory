<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogPeminjamRoomTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tlpr_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tpr_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tlpr_useride' => [
                'type' => 'varchar',
                'constraint' => 50
            ],
            'tlpr_keterangan' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'tlpr_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);
        $this->forge->addPrimaryKey('tlpr_id');
        $this->forge->createTable('t_log_peminjam_room');
    }

    public function down()
    {
       $this->forge->dropTable('t_log_peminjam_room');
    }
}
