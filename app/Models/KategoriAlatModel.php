<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriAlatModel extends Model
{
    protected $table            = 'kategori_alat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['kode_kategori', 'nama_kategori', 'deskripsi'];
}
