<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TFiles extends Migration
{
    public function up()
    {
        $this->forge->addField([            
            'tf_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'tf_td_id' => [
                'type' => 'INT',
                'constraint' => 11,                
            ],
            'tf_filename' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'tf_url' => [
                'type' => 'varchar',
                'constraint' => 255,                
            ],            
            'tf_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('current_timestamp'),
            ],            
            'tf_updated_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'tf_deleted_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('tf_id');
        $this->forge->createTable('t_files');
    }

    public function down()
    {
        $this->forge->dropTable('t_files');
    }
}
