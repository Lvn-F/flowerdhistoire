<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChatMessages extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $fk = ['type' => 'INT', 'unsigned' => true];
        $ts = ['type' => 'DATETIME', 'null' => true];
        $money = ['type' => 'INT', 'unsigned' => true, 'default' => 0];

        $this->forge->addField([
            'id'         => $id,
            'user_id'    => $fk,
            'peran'      => ['type' => 'ENUM', 'constraint' => ['user', 'bot']],
            'pesan'      => ['type' => 'TEXT'],
            'created_at' => $ts,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'created_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('chat_messages', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('chat_messages', true);
    }
}
