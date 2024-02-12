<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TAkses extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ta_id' => [
                'type' => 'int',
                'constraint' => 11,
                'auto_increment' => true
            ],
            'ta_karyawan' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'ta_department' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'ta_department_id' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'ta_level' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'ta_user_id' => [
                'type' => 'int',
                'constraint' => 11
            ],
            'created_at' => [
                'type' => 'datetime',
                'default' => date('Y-m-d H:i:s')
            ],
            'updated_at' => [
                'type' => 'datetime',
                'default' => date('Y-m-d H:i:s')
            ]
        ]);
        $this->forge->addPrimaryKey("ta_id");
        $this->forge->createTable("t_akses");
    }

    public function down()
    {
        $this->forge->dropTable("t_akses");
    }
}
