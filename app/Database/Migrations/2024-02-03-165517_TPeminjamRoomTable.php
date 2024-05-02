<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TPeminjamRoomTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tpr_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tmr_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpr_divisi' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tpr_nama' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpr_posisi' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tpr_keperluan' => [
                'type' => 'text',
            ],
            'tpr_start_date' => [
                'type' => 'datetime',
            ],
            'tpr_end_date' => [
                'type' => 'datetime',
            ],
            'tpr_actual_start' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpr_actual_end' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tpr_user_id' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tpr_progress' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tpr_is_active' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tpr_status' => [
                'type' => 'varchar',
                'constraint' => 25,
            ],
            'tpr_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('tpr_id');
        $this->forge->createTable('t_peminjam_room');
    }

    public function down()
    {
        $this->forge->dropTable('t_peminjam_room');
    }
}
