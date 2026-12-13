<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrders extends Migration
{
    public function up()
    {
        $id = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $fk = ['type' => 'INT', 'unsigned' => true];
        $ts = ['type' => 'DATETIME', 'null' => true];
        $money = ['type' => 'INT', 'unsigned' => true, 'default' => 0];

        $this->forge->addField([
            'id'          => $id,
            'kode'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'customer_id' => $fk,
            'user_id'     => $fk,
            'status'      => ['type' => 'ENUM', 'constraint' => ['baru', 'diproses', 'dikirim', 'selesai', 'batal'], 'default' => 'baru'],
            'total'       => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
            'catatan'     => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'created_at'  => $ts,
            'updated_at'  => $ts,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders', false, ['ENGINE' => 'InnoDB']);
        $this->forge->addField([
            'id'           => $id,
            'order_id'     => $fk,
            'product_id'   => $fk,
            'nama_produk'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga_satuan' => $money,
            'qty'          => ['type' => 'INT', 'unsigned' => true],
            'subtotal'     => ['type' => 'BIGINT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('order_items', false, ['ENGINE' => 'InnoDB']);
        $this->forge->addField([
            'id'          => $id,
            'order_id'    => $fk,
            'status_lama' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'status_baru' => ['type' => 'VARCHAR', 'constraint' => 10],
            'user_id'     => $fk,
            'created_at'  => $ts,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('order_status_logs', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('order_status_logs', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
    }
}
