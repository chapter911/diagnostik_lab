<?php

namespace App\Models;

use CodeIgniter\Model;

class KatalogFotoModel extends Model
{
    protected $table            = 'katalog_foto';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['katalog_id', 'file_path', 'is_thumbnail', 'sort_order'];
}
