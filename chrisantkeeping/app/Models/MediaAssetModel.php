<?php

namespace App\Models;

use CodeIgniter\Model;

final class MediaAssetModel extends Model
{
    protected $table = 'media_assets';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['storage_name', 'caption', 'alt_text', 'mime_type', 'byte_size', 'is_published', 'created_at'];
    protected $useTimestamps = false;
}
