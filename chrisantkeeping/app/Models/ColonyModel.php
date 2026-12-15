<?php

namespace App\Models;

use CodeIgniter\Model;

final class ColonyModel extends Model
{
    protected $table = 'colonies';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['slug', 'name', 'summary', 'description', 'image_id', 'is_published', 'created_at', 'updated_at'];
    protected $useTimestamps = false;
}
