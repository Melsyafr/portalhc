<?php namespace App\Controllers;

use App\Models\JabatanModel;
use App\Models\UnitkerjaModel;
use App\Models\TingkatjabatanModel;
use CodeIgniter\Controller;

class JabatanController extends Controller
{
    private $jabatanModel;
    private $tingkatjabatanModel;
    private $unitkerjaModel;

    public function __construct() {
        $this->jabatanModel = new JabatanModel();
        $this->tingkatjabatanModel = new TingkatjabatanModel();
        $this->unitkerjaModel = new UnitkerjaModel();
    }

   public function index() {
    $keyword = $this->request->getGet('keyword');
    $db = \Config\Database::connect();

    $builder = $db->table('jobtitle');
    $builder->select('jobtitle.*, kdtkerj.NAMAUNIT, hc_tingkat_jabatan.KETERANGAN as jabatan_keterangan');
    $builder->join('kdtkerj', 'jobtitle.KDKRJ = kdtkerj.KDKRJ', 'left');
    $builder->join('hc_tingkat_jabatan', 'jobtitle.TINGKATJABATAN = hc_tingkat_jabatan.TINGKATJABATAN', 'left');

    if ($keyword) {
        $builder->groupStart()
            ->like('jobtitle.JOBTITLE', $keyword)
            ->orLike('kdtkerj.NAMAUNIT', $keyword)
            ->orLike('tingkat_jabatan.KETERANGAN', $keyword)
            ->groupEnd();
    }

    $data['jobtitle'] = $builder->get()->getResultArray();

    return view('jobtitle', $data);
}


    public function view($idjob) {
        $db = \Config\Database::connect();
$builder = $db->table('jobtitle');
$builder->select('jobtitle.*, kdtkerj.NAMAUNIT, hc_tingkat_jabatan.KETERANGAN as jabatan_keterangan');
$builder->join('kdtkerj', 'jobtitle.KDKRJ = kdtkerj.KDKRJ', 'left');
$builder->join('hc_tingkat_jabatan', 'jobtitle.TINGKATJABATAN = hc_tingkat_jabatan.TINGKATJABATAN', 'left');
$builder->where('jobtitle.IDJOB', $idjob);
$data['jobtitle'] = $builder->get()->getRowArray();

        return view('view_jobtitle', $data);
    }

   public function create() {
    $jobtitle = $this->jabatanModel->findAll();
    $kdtkerj = $this->unitkerjaModel->findAll(); // pastikan NAMAUNIT tersedia
    $hc_tingkat_jabatan = $this->tingkatjabatanModel->findAll(); // pastikan KETERANGAN tersedia
    
    return view('create_jobtitle', [  
        'jobtitle' => $jobtitle,
        'kdtkerj' => $kdtkerj,
        'hc_tingkat_jabatan' => $hc_tingkat_jabatan,
    ]);
}

    public function store() {
        $data = $this->request->getPost();
        $this->jabatanModel->save($data);
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        return redirect()->to('/jobtitle');
    }

    public function edit($idjob) {
        $jobtitle = $this->jabatanModel->find($idjob); 
        $kdtkerj = $this->unitkerjaModel->findAll();
        $hc_tingkat_jabatan = $this->tingkatjabatanModel->findAll();

        if (!$jobtitle) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Jobtitle dengan ID $idjob tidak ditemukan.");
        }

        return view('edit_jobtitle', [
            'jobtitle' => $jobtitle,  
            'kdtkerj' => $kdtkerj,
            'hc_tingkat_jabatan' => $hc_tingkat_jabatan,
        ]);
    }

    public function update($idjob) {
        $data = $this->request->getPost();
        $this->jabatanModel->update($idjob, $data);
        session()->setFlashdata('message', 'Data berhasil diperbarui.');
        return redirect()->to('/jobtitle');
    }

    public function delete($idjob) {
        // Cek keterkaitan di tabel person
        $db = \Config\Database::connect();
        $builder = $db->table('person');
        $isReferenced = $builder->where('IDJOB', $idjob)->countAllResults();
    
        if ($isReferenced > 0) {
            // Jika terkait, beri pesan error
            session()->setFlashdata('error', 'Data tidak dapat dihapus karena masih digunakan di tabel person.');
            return redirect()->to('/jobtitle');
        }
    
        // Hapus data jika tidak ada keterkaitan
        $this->jabatanModel->delete($idjob);
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        return redirect()->to('/jobtitle');
    }
    
}
