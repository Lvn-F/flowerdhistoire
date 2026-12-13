<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table         = 'chat_messages';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'peran', 'pesan', 'created_at'];
    protected $useTimestamps = false;
}
