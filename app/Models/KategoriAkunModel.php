<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriAkunModel extends Model
{
    protected $table            = 'kategori_akun';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'foto', 'nama_kategori',
    ];

    protected $useTimestamps = true;

    public function getKategoriWithAkun()
    {
        return $this->select('kategori_akun.*, akun.id AS akun_id, akun.tipe_akun, akun.durasi, akun.harga')
            ->join('akun', 'akun.kategori_id = kategori_akun.id', 'left')
            ->where('akun.deleted_at', null)
            ->orderBy('kategori_akun.id', 'ASC')
            ->findAll();
    }
}
