<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table         = 'customers';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'no_wa', 'alamat'];
    protected $useTimestamps = true;
}
