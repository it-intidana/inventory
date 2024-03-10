<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TCoreBankingTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tcb_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true,
            ],
            'cb_no_reff' => [
                'type' => 'varchar',
                'constraint' => 30,
                'null' => true,
            ],
            'cb_tgl_transaksi' => [
                'type' => 'date',
            ],
            'cb_ghstat' => [
                'type' => 'int',
                'constraint' => 3,
            ],
            'cb_ghseqn' => [
                'type' => 'int',
                'constraint' => 3,
            ],
            'cb_ghwico' => [
                'type' => 'int',
                'constraint' => 3,
            ],
            'cb_ghbrco' => [
                'type' => 'int',
                'constraint' => 3,
            ],
            'cb_ghglco' => [
                'type' => 'int',
                'constraint' => 10,
            ],
            'cb_ghcyco' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'cb_ghcost' => [
                'type' => 'varchar',
                'constraint' => 10,
            ],
            'cb_ghdtpo' => [
                'type' => 'date',
            ],
            'cb_ghdtvl' => [
                'type' => 'date',
            ],
            'cb_ghrefn' => [
                'type' => 'varchar',
                'constraint' => 35,
            ],
            'cb_ghdesc' => [
                'type' => 'varchar',
                'constraint' => 200,
            ],
            'cb_ghdept' => [
                'type' => 'varchar',
                'constraint' => 20,
            ],
            'cb_ghamnt' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'cb_ghameq' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'cb_ghprog' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'cb_ghmodu' => [
                'type' => 'varchar',
                'constraint' => 10,
            ],
            'cb_ghuser' => [
                'type' => 'varchar',
                'constraint' => 25,
            ],
        ]);
        $this->forge->addPrimaryKey('tcb_id');
        $this->forge->createTable('t_core_banking');
    }

    public function down()
    {
        $this->forge->dropTable('t_core_banking');
    }
}
