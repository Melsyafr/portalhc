<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('login'); 
    }

    public function loginProcess()
    {
        $session = session(); 
        $userModel = new UserModel(); 
    
        $nipeg = $this->request->getPost('nipeg'); 
        $password = $this->request->getPost('password'); 
   
        $user = $userModel->where('nipeg', $nipeg)->first();
    
        if ($user && password_verify($password, $user['password'])) {
            // Menyimpan informasi pengguna di sesi
            $session->set([
                'id' => $user['id'],
                'nipeg' => $user['nipeg'],
                'role' => $user['role'],
                'isLoggedIn' => true,
            ]);
    
            return redirect()->to('/dashboard'); // Mengarahkan ke dashboard setelah login berhasil
        } else {
            return redirect()->back()->with('error', 'Nipeg atau password salah'); // Mengarahkan kembali dengan pesan kesalahan
        }
    }

    public function logout()
    {
        session()->destroy(); // Menghancurkan sesi
        return redirect()->to('/login'); // Mengarahkan kembali ke halaman login
    }
    
}
