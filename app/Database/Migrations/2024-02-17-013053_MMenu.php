<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class MMenu extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'm_id' => [
                'type' => 'int',
                'constraint' => 11,                
                'auto_increment' => true
            ],
            'm_name' => [
                'type' => 'varchar',
                'constraint' => 255
            ],
            'm_url' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],            
            'm_icon' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'm_module_id' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ],
            'updated_at' => [
                'type' => 'timestamp',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addPrimaryKey('m_id');
        $this->forge->createTable('m_menu');
    }

    public function down()
    {
        $this->forge->dropTable('m_menu');
    }
}
