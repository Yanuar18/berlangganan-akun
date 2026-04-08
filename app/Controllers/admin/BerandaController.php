<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\DetailAkunModel;
use App\Models\AkunModel;
use App\Models\UserModel;
use App\Models\KategoriAkunModel;

class BerandaController extends BaseController
{
    protected $transaksiModel, $detailAkunModel, $akunModel, $userModel, $kategoriAkunModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->detailAkunModel = new DetailAkunModel();
        $this->akunModel = new AkunModel();
        $this->userModel = new UserModel();
        $this->kategoriAkunModel = new KategoriAkunModel();
    }
    public function beranda()
    {
        // Total Pendapatan (sum dari harga_bayar di tabel transaksi)
        $totalPendapatan = $this->transaksiModel
            ->selectSum('harga_bayar')
            ->get()
            ->getRow()
            ->harga_bayar ?? 0;

        // Total Transaksi
        $totalTransaksi = $this->transaksiModel->countAllResults();

        // Total User (hanya pelanggan)
        $totalUser = $this->userModel
            ->where('role', 'pelanggan')
            ->countAllResults();

       // Total Akun dengan status "ada"
        $totalAkun = $this->detailAkunModel
        ->where('status_akun', 'ada')
        ->countAllResults();


        // Ambil data transaksi (seperti di controller transaksi)
        $data['transaksi'] = $this->transaksiModel
            ->select('
                transaksi.*, 
                users.username, 
                akun.tipe_akun, 
                akun.durasi, 
                kategori_akun.nama_kategori, 
                detail_akun.email_akun, 
                detail_akun.password_akun
            ')
            ->join('users', 'users.id = transaksi.user_id')
            ->join('akun', 'akun.id = transaksi.akun_id')
            ->join('kategori_akun', 'kategori_akun.id = akun.kategori_id')
            ->join('detail_akun', 'detail_akun.id = transaksi.detail_akun_id', 'left')
            ->where('DATE(transaksi.created_at)', date('Y-m-d'))
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();

        // kirim semua data ke view
        $data['totalPendapatan'] = $totalPendapatan;
        $data['totalTransaksi']  = $totalTransaksi;
        $data['totalUser']       = $totalUser;
        $data['totalAkun']       = $totalAkun;

        return view('admin/beranda', $data);
    }
}
