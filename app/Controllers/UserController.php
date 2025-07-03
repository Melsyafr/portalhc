<?php namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll(); // Ambil semua pengguna

        return view('dashboard', $data); // Tampilkan view dengan data pengguna
    }

    public function search()
    {
        $userModel = new UserModel();
        $keyword = $this->request->getVar('keyword');
        
        // Cari pengguna berdasarkan keyword
        $data['users'] = $userModel->like('username', $keyword)->findAll();
        
        return view('dashboard', $data); // Tampilkan hasil pencarian
    }
}
