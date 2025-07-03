<?php namespace App\Controllers;

use App\Models\CutiModel; 
use CodeIgniter\Controller;

class CutiController extends Controller
{
    private $cutiModel; 

    public function __construct() {
        $this->cutiModel = new CutiModel(); 
    }

    public function index() {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
           
            $data['tblijin'] = $this->cutiModel->search($keyword);
        } else {
           
            $data['tblijin'] = $this->cutiModel->findAll();
        }
        return view('tblijin', $data);
    }


    public function delete($kd_ijin) {
        $this->cutiModel->delete($kd_ijin); 
        session()->setFlashdata('message', 'Data berhasil dihapus.'); 
        return redirect()->to('/tblijin');
    }

}
