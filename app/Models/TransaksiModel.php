<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'user_id', 'akun_id', 'status_proses', 'harga_bayar',
        'tgl_pembayaran', 'bukti_pembayaran', 'detail_akun_id'
    ];

    protected $useTimestamps = true;

}
