<?php namespace App\Controllers;

use App\Models\StatuspegawaiModel;
use CodeIgniter\Controller;

class StatuspegawaiController extends Controller
{
    private $statuspegawaiModel;

    public function __construct() {
        $this->statuspegawaiModel = new StatuspegawaiModel();
    }

    public function index() {
        $keyword = $this->request->getGet('keyword'); 

        if ($keyword) {
            $data['hc_statuspegawai'] = $this->statuspegawaiModel->search($keyword);
        } else {
            $data['hc_statuspegawai'] = $this->statuspegawaiModel->findAll();  
        }
        
        return view('hc_statuspegawai', $data);
    }

    public function create() {
        return view('create_hc_statuspegawai');
    }

    public function store() {
        $data = $this->request->getPost();
        $this->statuspegawaiModel->save($data);
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        return redirect()->to('/hc_statuspegawai');
    }

    public function edit($stspeg) {
        $data['hc_statuspegawai'] = $this->statuspegawaiModel->find($stspeg);
        return view('edit_hc_statuspegawai', $data);
    }

    public function update($stspeg) {
        $data = $this->request->getPost();
        $this->statuspegawaiModel->update($stspeg, $data);
        session()->setFlashdata('message', 'Data berhasil diperbarui.');
        return redirect()->to('/hc_statuspegawai');
    }

    public function delete($stspeg) {
        $this->statuspegawaiModel->delete($stspeg);  
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        return redirect()->to('/hc_statuspegawai');
    }

}
