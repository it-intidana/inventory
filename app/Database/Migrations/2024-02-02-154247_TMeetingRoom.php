<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TMeetingRoomTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tmr_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tmr_nama'=>[
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tmr_lantai'=>[
                'type' => 'varchar',
                'constraint' => 25,
            ],
            'tmr_seat' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tmr_fasilitas' => [
                'type' => 'text'
            ],
            'tmr_is_booked' => [
                'type' => 'INT',
                'constraint' => 2,
            ],
            'tmr_deleted_at' => [
                'type' => 'datetime',
                'null' =>true,
            ],
        ]);
        $this->forge->addPrimaryKey('tmr_id');
        $this->forge->createTable('t_meeting_room');
    }

    public function down()
    {
        $this->forge->dropTable('t_meeting_room');
    }
}
