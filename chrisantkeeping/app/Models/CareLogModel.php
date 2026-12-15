<?php

namespace App\Models;

use CodeIgniter\Model;

final class CareLogModel extends Model
{
    protected $table = 'care_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['title', 'body', 'is_private', 'created_at'];
    protected $useTimestamps = false;
}
