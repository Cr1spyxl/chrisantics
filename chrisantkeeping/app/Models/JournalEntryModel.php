<?php

namespace App\Models;

use CodeIgniter\Model;

final class JournalEntryModel extends Model
{
    protected $table = 'journal_entries';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['slug', 'title', 'excerpt', 'body', 'youtube_id', 'is_published', 'published_at', 'created_at', 'updated_at'];
    protected $useTimestamps = false;
}
