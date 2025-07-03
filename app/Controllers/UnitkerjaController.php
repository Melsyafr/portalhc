<?php namespace App\Controllers;

use App\Models\UnitkerjaModel;
use App\Models\TingkatjabatanModel;
use CodeIgniter\Controller;

class UnitkerjaController extends Controller
{
    private $unitkerjaModel;
    private $tingkatjabatanModel;

    public function __construct() {
        $this->unitkerjaModel = new UnitkerjaModel();
        $this->tingkatjabatanModel = new TingkatjabatanModel();
    }

    public function index() {
        $keyword = $this->request->getGet('keyword');
        $db = \Config\Database::connect();

        $builder = $db->table('kdtkerj');
        $builder->select('kdtkerj.*, hc_tingkat_jabatan.KETERANGAN as jabatan_keterangan');
        $builder->join('hc_tingkat_jabatan', 'kdtkerj.TINGKAT = hc_tingkat_jabatan.TINGKATJABATAN', 'left');

        if ($keyword) {
            $builder->groupStart()
                    ->like('kdtkerj.KDKRJ', $keyword)
                    ->orLike('kdtkerj.DIREKT', $keyword)
                    ->orLike('kdtkerj.DIVISI', $keyword)
                    ->orLike('kdtkerj.BAGIAN', $keyword)
                    ->orLike('hc_tingkat_jabatan.KETERANGAN', $keyword)
                    ->groupEnd();
        }

        $data['kdtkerj'] = $builder->get()->getResultArray();

        return view('kdtkerj', $data);
    }

   public function view($kdkrj) {
    $db = \Config\Database::connect();
    $builder = $db->table('kdtkerj');
    $builder->select('kdtkerj.*, hc_tingkat_jabatan.KETERANGAN as jabatan_keterangan');
    $builder->join('hc_tingkat_jabatan', 'kdtkerj.TINGKAT = hc_tingkat_jabatan.TINGKATJABATAN', 'left');
    $builder->where('kdtkerj.KDKRJ', $kdkrj);
    
    $data['kdtkerj'] = $builder->get()->getRowArray();

    return view('view_kdtkerj', $data);
}


    public function create()
{
    $kdtkerj = $this->unitkerjaModel->findAll();

    // Ambil data dari tabel hc_tingkat_jabatan menggunakan query builder
    $db = \Config\Database::connect();
    $hc_tingkat_jabatan = $db->table('hc_tingkat_jabatan')->get()->getResultArray();

    return view('create_kdtkerj', [
        'kdtkerj' => $kdtkerj,
        'hc_tingkat_jabatan' => $hc_tingkat_jabatan,
    ]);
}

    public function store() {
        $data = $this->request->getPost();
        $this->unitkerjaModel->save($data);
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        return redirect()->to('kdtkerj');
    }

    public function edit($kdkrj) {
        $kdtkerj = $this->unitkerjaModel->find($kdkrj);
        $hc_tingkat_jabatan = $this->tingkatjabatanModel->findAll();
        return view('edit_kdtkerj', [
            'kdtkerj' => $kdtkerj,
            'hc_tingkat_jabatan' => $hc_tingkat_jabatan,
        ]);
    }

    public function update($kdkrj) {
        $data = $this->request->getPost();
        $this->unitkerjaModel->update($kdkrj, $data);
        session()->setFlashdata('message', 'Data berhasil diperbarui.');
        return redirect()->to('/kdtkerj');
    }

    public function delete($kdkrj) {
        $this->unitkerjaModel->delete($kdkrj);
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        return redirect()->to('/kdtkerj');
    }
}
