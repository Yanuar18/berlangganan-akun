<?php

namespace App\Controllers\admin;

use App\Models\AkunModel;
use App\Models\KategoriAkunModel;
use App\Controllers\BaseController;

class AkunController extends BaseController
{
    protected $akunModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->akunModel = new AkunModel();
        $this->kategoriModel = new KategoriAkunModel();
    }

    public function index()
    {
        $data['akun'] = $this->akunModel
            ->select('akun.*, kategori_akun.nama_kategori')
            ->join('kategori_akun', 'kategori_akun.id = akun.kategori_id')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['kategori'] = $this->kategoriModel->findAll();

        return view('admin/akun', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'kategori_id'   => 'required',
            'tipe_akun'     => 'required|in_list[Private,Sharing]',
            'durasi'        => 'required',
            'harga'         => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Data tidak valid, periksa kembali inputan Anda.');
        }

        $this->akunModel->insert([
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'tipe_akun'     => $this->request->getPost('tipe_akun'),
            'durasi'        => $this->request->getPost('durasi'),
            'harga'         => $this->request->getPost('harga'),
            'stok'          => 0,
        ]);

        return redirect()->to(base_url('akun'))->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update($id = null)
    {
        if (!$id) {
            return redirect()->to(base_url('akun'))->with('error', 'ID akun tidak ditemukan.');
        }

        $data = [
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'tipe_akun'     => $this->request->getPost('tipe_akun'),
            'durasi'        => $this->request->getPost('durasi'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'harga'         => $this->request->getPost('harga'),
        ];

        $updated = $this->akunModel->update($id, $data);

        if ($updated) {
            return redirect()->to(base_url('akun'))->with('success', 'Data akun berhasil diperbarui.');
        } else {
            return redirect()->to(base_url('akun'))->with('error', 'Gagal memperbarui data akun.');
        }
    }

    public function delete($id = null)
    {
        if (!$id) {
            return redirect()->to(base_url('akun'))->with('error', 'ID akun tidak ditemukan.');
        }

        $deleted = $this->akunModel->delete($id);

        if ($deleted) {
            return redirect()->to(base_url('akun'))->with('success', 'Akun berhasil dihapus.');
        } else {
            return redirect()->to(base_url('akun'))->with('error', 'Gagal menghapus akun.');
        }
    }
}
