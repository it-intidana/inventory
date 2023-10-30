<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PCommon extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pc_fieldnm' => [
                'type'           => 'VARCHAR',
                'constraint'     => "15",
            ],
            'pc_fieldcd' => [
                'type'           => 'VARCHAR',
                'constraint'     => "6",
            ],
            'pc_descrip' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'pc_useride' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
            ],
            'pc_updatedte datetime default current_timestamp',

        ]);
        $this->forge->addKey('pc_fieldnm', true);
        $this->forge->addKey('pc_fieldcd', true);
        $this->forge->createTable('p_common');
    }

    public function down()
    {
        $this->forge->dropTable('p_common');
    }
}
