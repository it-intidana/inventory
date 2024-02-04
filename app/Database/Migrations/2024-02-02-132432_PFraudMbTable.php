<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PFraudMbTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pf_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true
            ],
            'pf_fieldcd' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'pf_parameter' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
        ]);
        $this->forge->addPrimaryKey('pf_id');
        $this->forge->createTable('p_fraud_mb');
    }

    public function down()
    {
        $this->forge->dropTable('p_fraud_mb');
    }
}
