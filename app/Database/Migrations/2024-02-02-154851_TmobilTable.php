<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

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
            'tm_ganjil_genap' => [
                'type' => 'int',
                'constraint' => 2
            ],
            'tm_bbm' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'tm_km' => [
                'type' => 'INT',
                'constraint' => 10,
                'null' => true,
            ],
            'tm_status' => [
                'type' => 'INT',
                'constraint' => 1,
                'null' => true,
            ],
            'tm_ganjil_genap' => [
                'type' => 'INT',
                'constraint' => 2,
                'null' => true,
            ],
            'tm_is_booked' => [
                'type' => 'INT',
                'constraint' => 1,
                'null' => true,
            ],
            'tm_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'tm_deleted_at' => [
                'type' => 'timestamp',
                'null' =>true,
            ],
        ]);
        $this->forge->addPrimaryKey('tm_id');
        $this->forge->createTable('t_mobil');
    }

    public function down()
    {
        $this->forge->dropTable('t_mobil');
    }
}
