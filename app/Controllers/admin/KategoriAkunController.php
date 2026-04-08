<?php

namespace App\Controllers\admin;

use App\Models\KategoriAkunModel;
use App\Controllers\BaseController;
use CodeIgniter\Controller;

class KategoriAkunController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriAkunModel();
    }

    public function index()
    {
        $data['kategori'] = $this->kategoriModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/kategoriakun', $data);
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = date('Ymd_His') . '_' . $file->getClientName();
            $file->move(FCPATH . 'assets/produk', $newName);
        } else {
            $newName = 'default.png';
        }

        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'foto'          => $newName
        ]);

        session()->setFlashdata('success', 'Kategori berhasil ditambahkan!');
        return redirect()->to(base_url('kategori'));
    }

    public function update($id)
    {
        $data = $this->kategoriModel->find($id);
        if (!$data) {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
            return redirect()->back();
        }

        $file = $this->request->getFile('foto');
        $fotoName = $data['foto'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($fotoName && file_exists(FCPATH . 'assets/produk/' . $fotoName)) {
                unlink(FCPATH . 'assets/produk/' . $fotoName);
            }
            $newName = date('Ymd_His') . '_' . $file->getClientName();
            $file->move(FCPATH . 'assets/produk', $newName);
            $fotoName = $newName;
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'foto'          => $fotoName
        ]);

        session()->setFlashdata('success', 'Kategori berhasil diperbarui!');
        return redirect()->to(base_url('kategori'));
    }

    public function delete($id)
    {
        $data = $this->kategoriModel->find($id);
        if ($data && file_exists(FCPATH . 'assets/produk/' . $data['foto'])) {
            unlink(FCPATH . 'assets/produk/' . $data['foto']);
        }

        $this->kategoriModel->delete($id);
        session()->setFlashdata('success', 'Kategori berhasil dihapus!');
        return redirect()->to(base_url('kategori'));
    }
}
