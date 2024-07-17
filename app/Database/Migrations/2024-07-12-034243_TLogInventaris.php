<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class HInventaris extends Migration
{
    public function up()
    {
        $this->forge->addField([
           'hi_id' => [
            'type' => 'INT',
            'constraint' => 11,            
            'auto_increment' => true
           ],
           'tbi_id' => [
            'type' => 'INT',
            'constraint' => 11,
           ],
           'hi_keterangan' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'hi_username' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
           ],
           'hi_created_at' => [
            'type' => 'datetime',
            'default' => new RawSql('CURRENT_TIMESTAMP'),
           ],
        ]);
        $this->forge->addPrimaryKey('hi_id');
        $this->forge->createTable('h_inventaris');
    }

    public function down()
    {
        $this->forge->dropTable('h_inventaris');
    }
}
