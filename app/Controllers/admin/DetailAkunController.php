<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\DetailAkunModel;
use App\Models\AkunModel;

class DetailAkunController extends BaseController
{
    protected $detailModel;
    protected $akunModel;

    public function __construct()
    {
        $this->detailModel = new DetailAkunModel;
        $this->akunModel   = new AkunModel();
    }

public function index()
{
    // Ambil detail akun + tipe akun
    $data['detail'] = $this->detailModel
        ->select('detail_akun.*, akun.tipe_akun')
        ->join('akun', 'akun.id = detail_akun.akun_id')
        ->orderBy('created_at', 'DESC')
        ->findAll();

    // Ambil akun + nama kategori + durasi
    $data['akun'] = $this->akunModel
        ->select('akun.*, kategori_akun.nama_kategori, akun.durasi')
        ->join('kategori_akun', 'kategori_akun.id = akun.kategori_id')
        ->orderBy('created_at', 'DESC')
        ->findAll();

    return view('admin/detailakun', $data);
}

public function store()
{
    $rules = [
        'akun_id'       => 'required',
        'email_akun'    => 'required|valid_email',
        'password_akun' => 'required',
        'slot_tersedia' => 'required|integer',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->with('error', 'Data tidak valid, periksa kembali inputan Anda.');
    }

    $status = $this->request->getPost('status_akun') ?? 'ada';
    $akunId = $this->request->getPost('akun_id');

    // Simpan detail akun
    $this->detailModel->insert([
        'akun_id'       => $akunId,
        'email_akun'    => $this->request->getPost('email_akun'),
        'password_akun' => $this->request->getPost('password_akun'),
        'slot_tersedia' => $this->request->getPost('slot_tersedia'),
        'status_akun'   => $status,
    ]);

    // Tambah stok +1 di tabel akun
    $akun = $this->akunModel->find($akunId);
    if ($akun) {
        $newStok = $akun['stok'] + 1;
        $this->akunModel->update($akunId, ['stok' => $newStok]);
    }

    return redirect()->to(base_url('detail'))->with('success', 'Detail akun berhasil ditambahkan dan stok akun bertambah 1.');
}

public function update($id = null)
{
    if (!$id) {
        return redirect()->to(base_url('detail'))->with('error', 'ID tidak ditemukan.');
    }

    // Ambil data detail akun lama
    $detailLama = $this->detailModel->find($id);
    
    if (!$detailLama) {
        return redirect()->to(base_url('detail'))->with('error', 'Data detail akun tidak ditemukan.');
    }

    $statusBaru = $this->request->getPost('status_akun');
    $statusLama = $detailLama['status_akun'];
    $akunId = $this->request->getPost('akun_id');

    // Update data detail akun
    $data = [
        'akun_id'       => $akunId,
        'email_akun'    => $this->request->getPost('email_akun'),
        'password_akun' => $this->request->getPost('password_akun'),
        'slot_tersedia' => $this->request->getPost('slot_tersedia'),
        'status_akun'   => $statusBaru,
    ];

    $this->detailModel->update($id, $data);

    if ($statusLama !== $statusBaru) {
        $akun = $this->akunModel->find($akunId);
        
        if ($akun) {
            $stokSekarang = $akun['stok'];
            
            // Jika status berubah dari "ada" ke "habis" → stok -1
            if ($statusLama === 'ada' && $statusBaru === 'habis') {
                if ($stokSekarang > 0) {
                    $this->akunModel->update($akunId, ['stok' => $stokSekarang - 1]);
                }
            }
            // Jika status berubah dari "habis" ke "ada" → stok +1
            elseif ($statusLama === 'habis' && $statusBaru === 'ada') {
                $this->akunModel->update($akunId, ['stok' => $stokSekarang + 1]);
            }
        }
    }

    return redirect()->to(base_url('detail'))->with('success', 'Data berhasil diperbarui.');
}

    public function delete($id = null)
{
    if (!$id) {
        return redirect()->to(base_url('detail'))->with('error', 'ID tidak ditemukan.');
    }

    $detail = $this->detailModel->find($id);

    if (!$detail) {
        return redirect()->to(base_url('detail'))->with('error', 'Data detail akun tidak ditemukan.');
    }

    // Hapus data detail akun
    $this->detailModel->delete($id);

    // Kurangi stok akun terkait
    $akunId = $detail['akun_id'];
    $akun = $this->akunModel->find($akunId);

    if ($akun && $akun['stok'] > 0) {
        $newStok = $akun['stok'] - 1;
        $this->akunModel->update($akunId, ['stok' => $newStok]);
    }

    return redirect()->to(base_url('detail'))->with('success', 'Detail akun berhasil dihapus dan stok akun berkurang 1.');
}

}
