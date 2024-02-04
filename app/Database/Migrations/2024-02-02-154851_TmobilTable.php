<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TmobilTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tm_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tm_merk' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tm_model' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'tm_nomor_polisi' => [
                'type' => 'VARCHAR',
                'constraint' => 25
            ],
            'tm_bbm' => [
                'type' => 'double',
                'constraint' => '16,2'
            ],
            'tm_km' => [
                'type' => 'INT',
                'constraint' => 10
            ],
            'tm_status' => [
                'type' => 'INT',
                'constraint' => 1
            ],
            'tm_is_booked' => [
                'type' => 'INT',
                'constraint' => 1
            ]
        ]);
        $this->forge->addPrimaryKey('tm_id');
        $this->forge->createTable('t_mobil');
    }

    public function down()
    {
        $this->forge->dropTable('t_mobil');
    }
}
