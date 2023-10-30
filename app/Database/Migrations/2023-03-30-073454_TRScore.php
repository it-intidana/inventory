<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TRScore extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tr_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'tr_branch' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
            ],
            'tr_ao' => [
                'type'       => 'VARCHAR',
                'constraint' => '5',
            ],
            'tr_booking' => [
                'type'       => 'DOUBLE',
                'constraint' => '16,2',
            ],
            'tr_date' => [
                'type'       => 'DATE',
            ],
            'tr_ia' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'tr_ia_p' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp',
        ]);
        $this->forge->addKey('tr_id', true);
        $this->forge->createTable('t_rscore');
    }

    public function down()
    {
        $this->forge->dropTable('t_rscore');
    }
}
