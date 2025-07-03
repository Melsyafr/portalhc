<?php namespace App\Controllers;

use App\Models\ShiftkerjaModel;
use CodeIgniter\Controller;

class ShiftkerjaController extends Controller
{
    private $shiftkerjaModel; 

    public function __construct() {
        $this->shiftkerjaModel = new ShiftkerjaModel(); 
    }

    public function index() {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
            $data['fwaktukerj'] = $this->shiftkerjaModel->search($keyword);
        } else {
            $data['fwaktukerj'] = $this->shiftkerjaModel->findAll();
        }

        // Menampilkan pesan notifikasi jika ada
        $data['message'] = session()->getFlashdata('message');
        
        return view('fwaktukerj', $data);
    }

    public function create() {
        return view('create_fwaktukerj');
    }

    public function store() {
        $data = $this->request->getPost();
        $this->shiftkerjaModel->save($data);
        
        // Menambahkan pesan notifikasi saat data berhasil disimpan
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        
        return redirect()->to('/fwaktukerj');
    }

    public function edit($kd_shift) {
        $data['fwaktukerj'] = $this->shiftkerjaModel->find($kd_shift);
        return view('edit_fwaktukerj', $data);
    }

    public function update($kd_shift) {
        $data = $this->request->getPost();
        $this->shiftkerjaModel->update($kd_shift, $data);
        
        // Menambahkan pesan notifikasi saat data berhasil diperbarui
        session()->setFlashdata('message', 'Data berhasil diperbarui.');
        
        return redirect()->to('/fwaktukerj');
    }

    public function delete($kd_shift) {
        $this->shiftkerjaModel->delete($kd_shift);  
        
        // Menambahkan pesan notifikasi saat data berhasil dihapus
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        
        return redirect()->to('/fwaktukerj');
    }
}
