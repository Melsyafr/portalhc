<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PersonModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
{
    $session = session();
    $userModel = new UserModel();
    $personModel = new PersonModel();

    $nipeg = $this->request->getVar('nipeg');
    $password = $this->request->getVar('password');
    $user = $userModel->where('nipeg', $nipeg)->first();

    if ($user && password_verify($password, $user['password'])) {
        // Cek apakah data person sudah ada
        $person = $personModel->where('NIPEG', $user['nipeg'])->first();

        // Jika belum ada, buat otomatis data awal (minimal NIPEG dan NAMA)
        if (!$person) {
            $personModel->save([
                'NIPEG' => $user['nipeg'],
                'NAMA'  => $user['nama'] ?? 'Belum diisi' // kalau kamu simpan nama di tabel users
            ]);
        }

        // Simpan session
        $session->set([
            'id'       => $user['id'],
            'nipeg'    => $user['nipeg'],
            'role'     => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/dashboard');
    }

    $session->setFlashdata('error', 'Nipeg atau password salah');
    return redirect()->back();
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
