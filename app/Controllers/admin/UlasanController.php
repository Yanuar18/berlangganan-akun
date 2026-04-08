<?php

namespace App\Controllers\admin;

use App\Models\UlasanModel;
use App\Models\UserModel;
use App\Controllers\BaseController;

class UlasanController extends BaseController
{
    protected $ulasanModel;
    protected $userModel;

    public function __construct()
    {
        $this->ulasanModel = new UlasanModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data['ulasan'] = $this->ulasanModel
            ->select('ulasan.*, users.username')
            ->join('users', 'users.id = ulasan.user_id', 'left')
            ->orderBy('ulasan.id', 'DESC')
            ->findAll();

        return view('admin/ulasan', $data);
    }

    public function delete($id)
    {
        $ulasan = $this->ulasanModel->find($id);
        if (!$ulasan) {
            return redirect()->back()->with('error', 'Data ulasan tidak ditemukan.');
        }

        $this->ulasanModel->delete($id);
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
