<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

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
                'constraint' => 50,
                'null' => true,
            ],
            'tu_kode_cabang' => [
                'type' => 'varchar',
                'constraint' => 5,
                'null' => true,
            ],
            'tu_level' => [
                'type' => 'varchar',
                'constraint' => 11,
                'null' => true,
            ],
            'tu_status' => [
                'type' => 'int',
                'constraint' => 1,
            ],
            'tu_created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'tu_updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
            'tu_last_login' => [
                'type' => 'datetime',
                'null' => true,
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
