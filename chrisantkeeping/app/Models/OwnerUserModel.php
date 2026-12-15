<?php

namespace App\Models;

use CodeIgniter\Model;

final class OwnerUserModel extends Model
{
    protected $table = 'owner_users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['owner_slot', 'email', 'password_hash', 'created_at', 'updated_at'];
    protected $useTimestamps = false;
}
