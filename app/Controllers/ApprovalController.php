<?php

namespace App\Controllers;

use App\Models\ApprovalModel;
use App\Models\CutiModel;
use App\Models\QuotaModel; // Tambahkan ini
use App\Models\PersonModel; // Tambahkan ini karena digunakan di ajukan() dan formPengajuan()
use CodeIgniter\Controller;

class ApprovalController extends BaseController
{
    // Tampilkan form pengajuan cuti
    public function formPengajuan()
    {
        $nipeg = session()->get('nipeg'); // Ambil NIPEG dari session
        $sisaKuotaTahunan = 12; // Nilai default jika tidak ditemukan

        if ($nipeg) { // Hanya proses jika NIPEG ditemukan di session
            $quotaModel = new QuotaModel(); // Inisialisasi QuotaModel
            $tahun = date('Y'); // Ambil tahun saat ini
            $quota = $quotaModel->where(['NIPEG' => $nipeg, 'tahun' => $tahun])->first(); // Cari kuota pegawai untuk tahun ini

            if ($quota) { // Jika data kuota ditemukan
                $sisaKuotaTahunan = $quota['quota_tahunan']; // Ambil nilai sisa kuota
            }
        }

        // Kirim sisa kuota ke view
        return view('pengajuan_cuti', ['sisaKuotaTahunan' => $sisaKuotaTahunan]);
    }

    // Simpan pengajuan cuti ke tabel approval
    public function ajukan()
    {
        $nipeg = session()->get('nipeg'); // atau dari session lain jika berbeda
        $personModel = new \App\Models\PersonModel();
        $person = $personModel->where('NIPEG', $nipeg)->first();

        if (!$person) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $approvalModel = new \App\Models\ApprovalModel();

        $data = [
            'JENIS_IJIN'     => $this->request->getPost('JENIS_IJIN'),
            'BAYAR'          => $this->request->getPost('BAYAR'),
            'KODE_SAP'       => $this->request->getPost('KODE_SAP'),
            'NIPEG'          => $person['NIPEG'],
            'NAMA'           => $person['NAMA'],
            'TGL_MULAI'      => $this->request->getPost('TGL_MULAI'),
            'TGL_SELESAI'    => $this->request->getPost('TGL_SELESAI'),
            'STATUS'         => 'pending'
        ];

        // Tambahkan validasi kuota di sini juga, sebagai langkah keamanan
        if ($data['JENIS_IJIN'] === 'Cuti Tahunan') { // Jika jenis izin adalah Cuti Tahunan
            $quotaModel = new QuotaModel(); // Inisialisasi QuotaModel
            $tahun = date('Y'); // Ambil tahun saat ini
            $quota = $quotaModel->where(['NIPEG' => $nipeg, 'tahun' => $tahun])->first(); // Cari kuota untuk pegawai dan tahun ini
            $sisaKuota = $quota ? $quota['quota_tahunan'] : 12; // Dapatkan sisa kuota, default 12

            if ($sisaKuota <= 0) { // Jika sisa kuota 0 atau kurang
                return redirect()->back()->with('error', 'Anda tidak dapat mengajukan Cuti Tahunan karena kuota sudah habis.'); // Tampilkan pesan error
            }
        }


        if (!$approvalModel->insert($data)) {
            return redirect()->back()->with('error', 'Gagal menyimpan data.')->withInput();
        }

        return redirect()->to('/status_cuti')->with('success', 'Cuti berhasil diajukan');
    }


    // Tampilkan daftar pengajuan untuk admin
    public function index()
    {
        $model = new ApprovalModel();
        $data['approval'] = $model->findAll();

        return view('approval', $data);
    }

    // Setujui pengajuan dan pindahkan ke tabel tblijin
    public function setujui($id)
    {
        $approvalModel = new ApprovalModel();
        $data = $approvalModel->find($id);

        if ($data) {
            $ijinModel = new CutiModel();
            $quotaModel = new QuotaModel(); // Inisialisasi QuotaModel

            // Ambil KD_IJIN terakhir yang sudah ada
            $last = $ijinModel->orderBy('KD_IJIN', 'DESC')->first();
            $lastNumber = 0;

            if ($last && isset($last['KD_IJIN']) && preg_match('/CT-(\d+)/', $last['KD_IJIN'], $matches)) {
                $lastNumber = (int) $matches[1];
            }

            $newId = 'CT-' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

            // Logic pengurangan kuota cuti tahunan
            if ($data['JENIS_IJIN'] === 'Cuti Tahunan') { // Jika jenis izin adalah Cuti Tahunan
                $nipeg = $data['NIPEG'];
                $tahun = date('Y'); // Ambil tahun saat ini

                // Cari kuota pegawai untuk tahun ini
                $quota = $quotaModel->where(['NIPEG' => $nipeg, 'tahun' => $tahun])->first();

                if ($quota) { // Jika kuota ditemukan
                    // Jika kuota ditemukan, kurangi 1
                    if ($quota['quota_tahunan'] > 0) { // Pastikan kuota masih positif
                        $quotaModel->update($quota['id'], ['quota_tahunan' => $quota['quota_tahunan'] - 1]); // Kurangi kuota
                    } else {
                        // Handle jika kuota sudah habis
                        return redirect()->to('/approval')->with('error', 'Kuota cuti tahunan pegawai sudah habis.'); // Pesan error
                    }
                } else {
                    // Jika belum ada data kuota untuk tahun ini, buat baru dengan kuota awal 12, lalu kurangi 1
                    $quotaModel->insert([
                        'NIPEG' => $nipeg,
                        'quota_tahunan' => 11, // 12 - 1
                        'tahun' => $tahun
                    ]);
                }
            }


            // Simpan ke tblijin dengan status disetujui
            $ijinModel->insert([
                'KD_IJIN'    => $newId,
                'JENIS_IJIN' => $data['JENIS_IJIN'],
                'BAYAR'      => $data['BAYAR'],
                'KODE_SAP'   => $data['KODE_SAP'],
                'USER_ID'    => $data['USER_ID'] ?? null,
                'NIPEG'      => $data['NIPEG'],
                'NAMA'       => $data['NAMA'],
                'TGL_MULAI'  => $data['TGL_MULAI'],
                'TGL_SELESAI'=> $data['TGL_SELESAI'],
                'STATUS'     => 'disetujui',
                'alasan_penolakan' => null
            ]);

            $approvalModel->delete($id);

            return redirect()->to('/approval')->with('message', 'Pengajuan disetujui dan dipindahkan ke data cuti.');
        }

        return redirect()->to('/approval')->with('error', 'Data pengajuan tidak ditemukan.');
    }

    // Tolak pengajuan dan simpan alasan penolakan
    public function tolak($id)
    {
        $approvalModel = new ApprovalModel();
        $data = $approvalModel->find($id);

        if ($data) {
            $alasan = $this->request->getPost('alasan_penolakan');

            $cutiModel = new CutiModel();

            $last = $cutiModel->orderBy('KD_IJIN', 'DESC')->first();
            $lastNumber = 0;
            if ($last && preg_match('/CT-(\d+)/', $last['KD_IJIN'], $matches)) {
                $lastNumber = (int)$matches[1];
            }

            $newId = 'CT-' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            $cutiModel->insert([
                'KD_IJIN'    => $newId,
                'JENIS_IJIN' => $data['JENIS_IJIN'],
                'BAYAR'      => $data['BAYAR'],
                'KODE_SAP'   => $data['KODE_SAP'],
                'USER_ID'    => $data['USER_ID'] ?? null,
                'NIPEG'      => $data['NIPEG'],
                'NAMA'       => $data['NAMA'],
                'TGL_MULAI'  => $data['TGL_MULAI'],
                'TGL_SELESAI'=> $data['TGL_SELESAI'],
                'STATUS'     => 'ditolak',
                'alasan_penolakan' => $alasan
            ]);


            $approvalModel->delete($id);

            return redirect()->to('/approval')->with('message', 'Pengajuan ditolak dan disimpan ke data cuti.');
        }

        return redirect()->to('/approval')->with('error', 'Data pengajuan tidak ditemukan.');
    }


    public function statusCuti()
    {
        $nipeg = session()->get('nipeg');

        $approvalModel = new ApprovalModel();
        $cutiModel = new CutiModel();
        $quotaModel = new QuotaModel(); // Inisialisasi QuotaModel

        $pending = $approvalModel->where('NIPEG', $nipeg)->findAll();
        $riwayat = $cutiModel->where('NIPEG', $nipeg)->findAll();

        // Ambil sisa kuota cuti tahunan
        $tahun = date('Y');
        $quota = $quotaModel->where(['NIPEG' => $nipeg, 'tahun' => $tahun])->first(); // Cari kuota untuk pegawai dan tahun ini
        $sisaKuota = $quota ? $quota['quota_tahunan'] : 12; // Jika belum ada data, asumsikan 12

        // Sesuaikan struktur agar statusnya seragam
        foreach ($pending as &$p) {
            $p['STATUS'] = 'pending';
            $p['KD_IJIN'] = '-'; // tidak ada di tabel approval
            $p['alasan_penolakan'] = null;
            $p['created_at'] = $p['created_at'] ?? null;
        }
        unset($p);

        $data['pengajuan'] = array_merge($pending, $riwayat);
        $data['sisaKuota'] = $sisaKuota; // Kirim sisa kuota ke view

        return view('status_cuti', $data);
    }
}