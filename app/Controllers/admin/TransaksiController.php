<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\DetailAkunModel;
use App\Models\AkunModel;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $detailAkunModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->detailAkunModel = new DetailAkunModel();
    }

    public function index()
    {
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
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();

        // data untuk modal select detail akun (yang sesuai akun_id)
        $data['detail_akun'] = $this->detailAkunModel
            ->select('id, akun_id, email_akun, password_akun, status_akun')
            ->where('status_akun', 'ada')
            ->findAll();

        return view('admin/transaksi', $data);
    }

    public function updateAkun($id)
{
    $transaksi = $this->transaksiModel->find($id);
    $akunModel = new AkunModel();

    $detailAkunId = $this->request->getPost('detail_akun_id');
    $statusProses = $this->request->getPost('status_proses');

    if (!$transaksi) {
        return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
    }

    // Update transaksi
    $this->transaksiModel->update($id, [
        'detail_akun_id' => $detailAkunId,
        'status_proses' => $statusProses
    ]);

    if ($statusProses === 'disetujui' && $detailAkunId) {
        $detailAkun = $this->detailAkunModel->find($detailAkunId);
        $akun = $akunModel->find($transaksi['akun_id']);

        if ($detailAkun && $akun) {
            $slotBaru = max(0, $detailAkun['slot_tersedia'] - 1);
            $statusAkun = $slotBaru === 0 ? 'habis' : 'ada';

            // Update detail akun
            $this->detailAkunModel->update($detailAkunId, [
                'slot_tersedia' => $slotBaru,
                'status_akun' => $statusAkun
            ]);

            // Update stok akun
            $akunModel->update($transaksi['akun_id'], [
                'stok' => max(0, $akun['stok'] - 1)
            ]);
        }
    }

    return redirect()->back()->with('success', 'Data transaksi berhasil diperbarui.');
}

public function updateStatus($id)
{
    $transaksi = $this->transaksiModel->find($id);
    $akunModel = new AkunModel();

    $statusProses = $this->request->getPost('status_proses');

    if (!$transaksi) {
        return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
    }

    $this->transaksiModel->update($id, ['status_proses' => $statusProses]);

    if ($statusProses === 'selesai' && $transaksi['detail_akun_id']) {
        $detailAkun = $this->detailAkunModel->find($transaksi['detail_akun_id']);
        $akun = $akunModel->find($transaksi['akun_id']);

        if ($detailAkun && $akun) {
            $slotSebelum = $detailAkun['slot_tersedia'];
            $slotBaru = $slotSebelum + 1;

            $updateDetail = ['slot_tersedia' => $slotBaru];

            // Jika sebelumnya 0 → ubah status & tambah stok
            if ($slotSebelum == 0) {
                $updateDetail['status_akun'] = 'ada';
                $akunModel->update($transaksi['akun_id'], [
                    'stok' => $akun['stok'] + 1
                ]);
            }

            $this->detailAkunModel->update($transaksi['detail_akun_id'], $updateDetail);
        }
    }

    return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
}

}
