<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class HLogInventaris extends Migration
{
    public function up()
    {
        $this->forge->addField([
           'hli_id' => [
            'type' => 'INT',
            'constraint' => 11,            
            'auto_increment' => true
           ],
           'tbi_id' => [
            'type' => 'INT',
            'constraint' => 11,
           ],
           'hli_keterangan' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'hli_username' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'hli_created_at' => [
            'type' => 'datetime',
            'default' => new RawSql('CURRENT_TIMESTAMP'),
           ],
        ]);
        $this->forge->addPrimaryKey('hli_id');
        $this->forge->createTable('h_log_inventaris');
    }

    public function down()
    {
        $this->forge->dropTable('h_log_inventaris');
    }
}
