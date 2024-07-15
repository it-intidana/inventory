<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class TLogInventaris extends Migration
{
    public function up()
    {
        $this->forge->addField([
           'tli_id' => [
            'type' => 'INT',
            'constraint' => 11,            
            'auto_increment' => true
           ],
           'tbi_id' => [
            'type' => 'INT',
            'constraint' => 11,
           ],
           'tli_keterangan' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'tli_username' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'tli_created_at' => [
            'type' => 'datetime',
            'default' => new RawSql('CURRENT_TIMESTAMP'),
           ],
        ]);
        $this->forge->addPrimaryKey('tli_id');
        $this->forge->createTable('t_log_inventaris');
    }

    public function down()
    {
        $this->forge->dropTable('t_log_inventaris');
    }
}
