<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\KategoriAkunModel;
use App\Models\UlasanModel;

class IndexController extends BaseController
{
public function index()
{
    $kategoriModel = new KategoriAkunModel();
    $ulasanModel = new UlasanModel();

    // Ambil username dari session
    $data['username'] = session()->get('username');
    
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

        // Siapkan data kategori
        if (!isset($kategoriList[$kategoriId])) {
            $kategoriList[$kategoriId] = [
                'id' => $row['id'],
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
                'akun_id' => $row['akun_id'],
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

    // Kirim semua data ke view
    $data['kategoriList'] = $kategoriList;

    return view('user/index', $data);
}

    public function storeUlasan()
    {
        $session = session();

        // Pastikan user sudah login
        $userId = $session->get('user_id');
        if (!$userId) {
            return redirect()->to(base_url('/login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $ulasanModel = new UlasanModel();

        $data = [
            'user_id' => $userId,
            'rating'  => $this->request->getPost('rating'),
            'ulasan'  => $this->request->getPost('ulasan'),
        ];

        // Simpan data ke database
        $ulasanModel->insert($data);

        // Redirect ke homepage dan langsung ke section ulasan
        return redirect()
            ->to(base_url('/index#ulasan'))
            ->with('success', 'Ulasan kamu berhasil dikirim! Makasih udah berbagi pengalaman');
    }

public function order()
{
    $kategoriModel = new KategoriAkunModel();
    $transaksiModel = new \App\Models\TransaksiModel();
    $akunModel = new \App\Models\AkunModel();
    
    // Ambil username dan user_id dari session
    $data['username'] = session()->get('username');
    $userId = session()->get('user_id');
    
    // Ambil parameter dari URL
    $kategoriId = $this->request->getGet('kategori_id');
    
    // Query semua kategori untuk dropdown dengan filter stok
    $kategoriData = $kategoriModel
        ->select('kategori_akun.*, akun.id AS akun_id, akun.tipe_akun, akun.durasi, akun.harga, akun.stok')
        ->join('akun', 'akun.kategori_id = kategori_akun.id', 'left')
        ->where('akun.stok >=', 1)
        ->orderBy('kategori_akun.id', 'ASC')
        ->orderBy('akun.tipe_akun', 'ASC')
        ->findAll();

    $kategoriList = [];
    foreach ($kategoriData as $row) {
        $katId = $row['id'];
        $tipe = $row['tipe_akun'];

        // Siapkan data kategori
        if (!isset($kategoriList[$katId])) {
            $kategoriList[$katId] = [
                'id' => $row['id'],
                'nama_kategori' => $row['nama_kategori'],
                'akun' => []
            ];
        }

        // Grouping akun berdasarkan tipe_akun (hanya yang ada stoknya)
        if ($tipe && $row['stok'] >= 1) {
            if (!isset($kategoriList[$katId]['akun'][$tipe])) {
                $kategoriList[$katId]['akun'][$tipe] = [];
            }

            $kategoriList[$katId]['akun'][$tipe][] = [
                'akun_id' => $row['akun_id'],
                'durasi' => $row['durasi'],
                'harga' => $row['harga'],
                'stok' => $row['stok'] // ⬅️ Simpan info stok untuk keperluan debug
            ];
        }
    }
    
    // ✅ Query transaksi dengan join ke detail_akun
    $transaksiData = $transaksiModel
        ->select('
            transaksi.*, 
            kategori_akun.nama_kategori, 
            akun.tipe_akun, 
            akun.durasi, 
            akun.harga,
            detail_akun.email_akun,
            detail_akun.password_akun
        ')
        ->join('akun', 'akun.id = transaksi.akun_id', 'left')
        ->join('kategori_akun', 'kategori_akun.id = akun.kategori_id', 'left')
        ->join('detail_akun', 'detail_akun.id = transaksi.detail_akun_id', 'left')
        ->where('transaksi.user_id', $userId)
        ->orderBy('transaksi.created_at', 'DESC')
        ->findAll();

    // Data ke view
    $data['transaksiList'] = $transaksiData;
    $data['kategoriList'] = $kategoriList;
    $data['selectedKategoriId'] = $kategoriId;

    return view('user/order', $data);
}


    public function simpanTransaksi()
    {
        $session = session();
        
        // Pastikan user sudah login
        $userId = $session->get('user_id');
        if (!$userId) {
            return redirect()->to(base_url('/login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $transaksiModel = new \App\Models\TransaksiModel();
        $akunModel = new \App\Models\AkunModel();

        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'akun_id' => 'required|numeric',
            'bukti_pembayaran' => 'uploaded[bukti_pembayaran]|max_size[bukti_pembayaran,2048]|is_image[bukti_pembayaran]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Pastikan semua field terisi dengan benar.');
        }

        // Ambil data akun untuk mendapatkan harga
        $akunId = $this->request->getPost('akun_id');
        $akun = $akunModel->find($akunId);
        
        if (!$akun) {
            return redirect()->back()->withInput()->with('error', 'Data akun tidak ditemukan.');
        }

        // Generate ID Transaksi (Format: TRX + timestamp + random)
        $transaksiId = '' . date('YmdHis') . rand(100, 999);

        // Upload bukti pembayaran
        $buktiBayar = $this->request->getFile('bukti_pembayaran');
        $namaBukti = '';
        
        if ($buktiBayar->isValid() && !$buktiBayar->hasMoved()) {
            $namaBukti = $transaksiId . '_' . $buktiBayar->getRandomName();
            $buktiBayar->move(ROOTPATH . 'public/assets/bukti_pembayaran', $namaBukti);
        }

        // Data transaksi
        $dataTransaksi = [
            'id' => $transaksiId,
            'user_id' => $userId,
            'akun_id' => $akunId,
            'status_proses' => 'diproses',
            'harga_bayar' => $akun['harga'],
            'tgl_pembayaran' => date('Y-m-d H:i:s'),
            'bukti_pembayaran' => $namaBukti,
            'detail_akun_id' => null
        ];

        // Simpan ke database
        if ($transaksiModel->insert($dataTransaksi)) {
            return redirect()->to(base_url('order'))->with('success', 'Transaksi berhasil dibuat! Mohon tunggu konfirmasi dari admin.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan transaksi. Silakan coba lagi.');
        }
    }
}