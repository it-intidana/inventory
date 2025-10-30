<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TUSer extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tu_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'tu_nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tu_employee_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
            ],
            'tu_email' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tu_password' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'tu_department_id' => [
                'type' => 'VARCHAR',
                'constraint' => '5',
                'NULL' => true,
            ],
            'tu_kode_cabang' => [
                'type' => 'VARCHAR',
                'constraint' => '5',
                'NULL' => true,
            ],
            'tu_last_login' => [
                'type' => 'DATETIME',
                'NULL' => true,
            ],
            'tu_last_updated_password' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'created_at datetime default current_timestamp',
            'updated_at datetime default current_timestamp on update current_timestamp'
        ]);
        $this->forge->addKey('tu_id', true);
        $this->forge->createTable('t_users');
    }

    public function down()
    {
        $this->forge->dropTable('t_users');
    }
}
