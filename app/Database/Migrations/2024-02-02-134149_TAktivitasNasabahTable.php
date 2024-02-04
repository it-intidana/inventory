<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TAktivitasNasabahTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tan_id' => [
                'type' => 'bigint',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tan_user_id' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tan_type' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tan_info' => [
                'type' => 'text',
            ],
            'tan_useride' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tan_update_dte' => [
                'type' => 'timestamp',
            ],
            'tan_date' => [
                'type' => 'timestamp',
                'default' => date('h:i:s'),
            ],
        ]);
        $this->forge->addPrimaryKey('tan_id');
        $this->forge->createTable('t_aktivitas_nasabah');
    }

    public function down()
    {
        $this->forge->dropTable('t_aktivitas_nasabah');
    }
}
