<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAkunModel extends Model
{
    protected $table            = 'detail_akun';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'akun_id',
        'email_akun',
        'password_akun',
        'slot_tersedia',
        'status_akun'
    ];

    protected $useTimestamps = true;
}
