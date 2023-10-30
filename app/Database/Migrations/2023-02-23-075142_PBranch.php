<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PBranch extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pb_brncd' => [
                'type'           => 'CHAR',
                'constraint'     => "4",
            ],
            'pb_brnnm' => [
                'type'           => 'VARCHAR',
                'constraint'     => "50",
            ],
            'pb_address' => [
                'type'       => 'VARCHAR',
                'constraint' => '110',
            ],
            'pb_ctrlbrncd' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'pb_target' => [
                'type' => 'DOUBLE',
                'constraint' => '16,2',
            ],
            'pb_useride' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'pb_updatedte datetime default current_timestamp',

        ]);
        $this->forge->addKey('pb_brncd', true);
        $this->forge->createTable('p_branch');
    }

    public function down()
    {
        $this->forge->dropTable('p_branch');
    }
}
