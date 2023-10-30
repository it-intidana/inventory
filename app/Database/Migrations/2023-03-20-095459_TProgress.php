<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TProgress extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tp_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ti_id' => [
                'type'           => 'BIGINT',
                'constraint'     => "20",
            ],
            'tp_status' => [
                'type'       => 'VARCHAR',
                'constraint' => '1',
            ],
            'tp_progress_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '1',
            ],
            'tp_businesscd' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'null' =>true,
            ],
            'tp_plafond' => [
                'type' => 'DOUBLE',
                'constraint'     => "16,2",
                'null' => true,
            ],
            'tp_date' => [
                'type'       => 'DATE',
                'null' => true,
            ],
            'tp_document_in' => [
                'type'       => 'DATE',
                'null' => true,
            ],
            'tp_document_out' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tp_keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tp_attachment_1' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'tp_attachment_2' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'tp_attachment_3' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'tp_useride' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tp_useridu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tp_update_dte datetime default current_timestamp',
            'tp_update_dtu datetime default current_timestamp on update current_timestamp'
        ]);
        $this->forge->addKey('tp_id', true);
        $this->forge->createTable('t_progress');
    }

    public function down()
    {
        $this->forge->dropTable('t_progress');
    }
}
