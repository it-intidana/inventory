<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TDocumentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'td_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'td_name' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'td_description' => [
                'type' => 'text',
            ],
            'td_divisi' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'td_category' => [
                'type' => 'varchar',
                'constraint' => 50,                
            ],
            'td_referensi' => [
                'type' => 'varchar',
                'constraint' => 50,                
            ],            
            'td_kelurahan' => [
                'type' => 'varchar',
                'constraint' => 50,
                'null' => true,
            ],
            'td_user_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'td_user_update' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'td_file_name_1' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'td_file_1' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_name_2' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_2' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_name_3' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_3' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_name_4' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_4' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_name_5' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_file_5' => [
                'type' => 'varchar',
                'constraint' => 255,
                'null' => true,
            ],
            'td_is_booked' => [
                'type' => 'INT',
                'constraint' => 2,
            ],
            'td_created_at' => [
                'type' => 'datetime',
                'default' => new RawSql('current_timestamp'),
            ],            
            'td_updated_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'td_deleted_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('td_id');
        $this->forge->createTable('t_document');
    }

    public function down()
    {
        $this->forge->dropTable('t_document');
    }
}
