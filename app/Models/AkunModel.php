<?php

namespace App\Models;

use CodeIgniter\Model;

class AkunModel extends Model
{
    protected $table            = 'akun';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'kategori_id', 'tipe_akun', 'durasi', 'harga', 'stok'
    ];
    
    protected $useTimestamps = true;
    

}
