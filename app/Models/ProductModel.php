<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'deskripsi', 'harga', 'stok', 'foto', 'aktif'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
}
