<?php namespace App\Controllers;

use App\Models\TingkatjabatanModel;
use CodeIgniter\Controller;

class TingkatjabatanController extends Controller
{
    private $tingkatjabatanModel;

    public function __construct() {
        $this->tingkatjabatanModel = new TingkatjabatanModel();
    }

    public function index() {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
           
            $data['hc_tingkat_jabatan'] = $this->tingkatjabatanModel->search($keyword);
        } else {
           
            $data['hc_tingkat_jabatan'] = $this->tingkatjabatanModel->findAll();
        }

        return view('hc_tingkat_jabatan', $data);
    }

    public function create() {
        return view('create_hc_tingkat_jabatan');
    }

    public function store() {
        $data = $this->request->getPost();
        $this->tingkatjabatanModel->save($data);
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        return redirect()->to('/hc_tingkat_jabatan');
    }

    public function edit($tingkatjabatan) {
        $data['hc_tingkat_jabatan'] = $this->tingkatjabatanModel->find($tingkatjabatan);
        return view('edit_hc_tingkat_jabatan', $data);
    }

    public function update($tingkatjabatan) {
        $data = $this->request->getPost();
        $this->tingkatjabatanModel->update($tingkatjabatan, $data);
        session()->setFlashdata('message', 'Data berhasil diperbarui.');
        return redirect()->to('/hc_tingkat_jabatan');
    }

    public function delete($tingkatjabatan) {
        $this->tingkatjabatanModel->delete($tingkatjabatan);  
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        return redirect()->to('/hc_tingkat_jabatan');
    }

}
