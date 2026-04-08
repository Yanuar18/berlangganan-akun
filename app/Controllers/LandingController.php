<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriAkunModel;
use App\Models\UlasanModel;

class LandingController extends BaseController
{

public function index()
{
    $kategoriModel = new KategoriAkunModel();
    $ulasanModel = new UlasanModel();

    $data['username'] = session()->get('username');
    $data['isLoggedIn'] = session()->get('logged_in') ?? false;

    // Query kategori dan akun dengan filter stok
    $kategoriData = $kategoriModel
        ->select('kategori_akun.*, akun.id AS akun_id, akun.tipe_akun, akun.durasi, akun.harga, akun.stok')
        ->join('akun', 'akun.kategori_id = kategori_akun.id', 'left')
        ->where('akun.stok >=', 1) // ⬅️ Filter hanya yang stok >= 1
        ->orderBy('kategori_akun.id', 'ASC')
        ->findAll();

    $kategoriList = [];
    foreach ($kategoriData as $row) {
        $kategoriId = $row['id'];
        $tipe = $row['tipe_akun'];

        if (!isset($kategoriList[$kategoriId])) {
            $kategoriList[$kategoriId] = [
                'nama_kategori' => $row['nama_kategori'],
                'foto' => $row['foto'],
                'akun' => []
            ];
        }

        // Grouping akun berdasarkan tipe_akun (hanya yang ada stoknya)
        if ($tipe && $row['stok'] >= 1) {
            if (!isset($kategoriList[$kategoriId]['akun'][$tipe])) {
                $kategoriList[$kategoriId]['akun'][$tipe] = [];
            }

            $kategoriList[$kategoriId]['akun'][$tipe][] = [
                'durasi' => $row['durasi'],
                'harga' => $row['harga']
            ];
        }
    }

    $data['ulasans'] = $ulasanModel
        ->select('ulasan.*, users.username as nama')
        ->join('users', 'users.id = ulasan.user_id')
        ->orderBy('ulasan.created_at', 'DESC')
        ->findAll();

    $data['kategoriList'] = $kategoriList;

    return view('landing', $data);
}


}