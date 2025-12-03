<?php

namespace App\Models;

use CodeIgniter\Model;

class KatalogModel extends Model
{
    protected $table      = 'katalog';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_paket', 'deskripsi', 'harga', 'gambar'];
}
