<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class PCommonTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pc_fieldnm' => [
                'type' => 'varchar',
                'constraint' => 15,
            ],
            'pc_fieldcd' => [
                'type' => 'varchar',
                'constraint' => 6,
            ],
            'pc_descrip' => [
                'type' => 'varchar',
                'constraint' => 100,
            ],
            'pc_useride' => [
                'type' => 'varchar',
                'constraint' => 20,
            ],
            'pc_updatedte' => [
                'type' => 'datetime',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('pc_fieldcd');
        $this->forge->createTable('p_common');
    }

    public function down()
    {
        $this->forge->dropTable('p_common');
    }
}
