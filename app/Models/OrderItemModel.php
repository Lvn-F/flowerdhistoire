<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_id', 'product_id', 'nama_produk', 'harga_satuan', 'qty', 'subtotal'];
    protected $useTimestamps = false;
}
