<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderStatusLogModel extends Model
{
    protected $table         = 'order_status_logs';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_id', 'status_lama', 'status_baru', 'user_id', 'created_at'];
    protected $useTimestamps = false;
}
