<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MScore extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'msc_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'msc_month' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
            ],
            'msc_year' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
            ],
            'msc_branch' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
            ],
            'msc_booking' => [
                'type'       => 'DOUBLE',
                'constraint' => '16,2',
            ],
            'msc_ia' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'msc_ia_p' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp',
        ]);
        $this->forge->addKey('msc_id', true);
        $this->forge->createTable('m_score');
    }

    public function down()
    {
        $this->forge->dropTable('m_score');
    }
}
