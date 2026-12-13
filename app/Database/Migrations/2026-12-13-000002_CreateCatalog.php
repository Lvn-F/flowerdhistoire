<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCatalog extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $fk = ['type' => 'INT', 'unsigned' => true];
        $ts = ['type' => 'DATETIME', 'null' => true];
        $money = ['type' => 'INT', 'unsigned' => true, 'default' => 0];

        $this->forge->addField([
            'id'         => $id,
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'deskripsi'  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'harga'      => $money,
            'stok'       => $money,
            'foto'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'aktif'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => $ts,
            'updated_at' => $ts,
            'deleted_at' => $ts,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', false, ['ENGINE' => 'InnoDB']);
        $this->forge->addField([
            'id'         => $id,
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'no_wa'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat'     => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'created_at' => $ts,
            'updated_at' => $ts,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('customers', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('customers', true);
    }
}
