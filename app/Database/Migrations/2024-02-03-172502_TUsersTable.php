<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tu_id' => [
                'type' => 'bigint',
                'constraint' => 20,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'tu_password' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tu_nama' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tu_employee_id' => [
                'type' => 'varchar',
                'constraint' => 30,
            ],
            'tu_email' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'tu_department_id' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tu_kode_cabang' => [
                'type' => 'varchar',
                'constraint' => 5,
            ],
            'tu_level' => [
                'type' => 'int',
                'constraint' => 11,
            ],
            'tu_status' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tu_created_at' => [
                'type' => 'datetime',
            ],
            'tu_updated_at' => [
                'type' => 'datetime',
            ],
            'tu_last_login' => [
                'type' => 'datetime',
            ],
        ]);
        $this->forge->addPrimaryKey('tu_id');
        $this->forge->createTable('t_users');
    }

    public function down()
    {
        $this->forge->dropTable('t_users');
    }
}
