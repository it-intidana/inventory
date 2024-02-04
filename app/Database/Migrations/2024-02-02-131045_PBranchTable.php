<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PBranchTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pb_brncd' => [
                'type' => 'char',
                'constraint' => 6,
            ],
            'pb_brnnm' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'pb_address' => [
                'type' => 'varchar',
                'constraint' => 110,
            ],
            'pb_ctrlbrncd' => [
                'type' => 'varchar',
                'constraint' => 100,
            ],
            'pb_target' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'pb_target_ia' => [
                'type' => 'double',
                'constraint' => '16,2',
            ],
            'pb_target_bia_p' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'pb_target_ia_p' => [
                'type' => 'double',
                'constraint' => '16,2',
                'null' => true,
            ],
            'pb_useride' => [
                'type' => 'varchar',
                'constraint' => 10,
            ],
            'pb_updatedte' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('pb_brncd');
        $this->forge->createTable('p_branch');
    }

    public function down()
    {
        $this->forge->dropTable('p_branch');
    }
}
