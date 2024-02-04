<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PCommonFraudTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pcf_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'auto_increment' => true,
            ],
            'pf_id' => [
                'type' => 'bigint',
                'constraint' => 20,
            ],
            'pcf_descrip' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'pcf_value' => [
                'type' => 'varchar',
                'constraint' => 50
            ]
        ]);

        $this->forge->addPrimaryKey('pcf_id');
        $this->forge->createTable('p_common_fraud');
    }

    public function down()
    {
        $this->forge->dropTable('p_common_fraud');
    }
}
