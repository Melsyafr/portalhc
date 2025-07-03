<?php

namespace App\Controllers;

use App\Models\ApprovalModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userRole = session()->get('role');

        if ($userRole === 'admin') {
            // Ambil data admin
            $data = $this->getAdminData();
        } else {
            // Ambil data untuk user biasa
            $data = $this->getUserData();
        }

        // Kirimkan data ke view 'dashboard'
        return view('dashboard', $data);  // Pastikan data dikirim dengan benar
    }

    private function getAdminData()
    {
        $approvalModel = new ApprovalModel();

        // Hitung jumlah cuti dengan status pending
        $pendingCount = $approvalModel->where('STATUS', 'pending')->countAllResults();

        // Pastikan data yang dikirim memiliki nama variabel yang benar
        return [
            'pendingCount' => $pendingCount,  // Kirimkan data pendingCount
        ];
    }

    private function getUserData()
    {
        // Ambil data untuk user biasa
        return [];  // Sesuaikan dengan logika untuk user
    }
}
