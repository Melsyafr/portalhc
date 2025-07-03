<?php namespace App\Controllers;

use App\Models\PersonModel;
use App\Models\JabatanModel;
use App\Models\UnitkerjaModel;
use App\Models\StatuspegawaiModel;
use App\Models\ShiftkerjaModel;
use CodeIgniter\Controller;

class PersonController extends Controller
{
    private $personModel;
    private $jabatanModel;
    private $unitkerjaModel;
    private $statuspegawaiModel;
    private $shiftkerjaModel;

    public function __construct() {
        $this->personModel = new PersonModel();
        $this->jabatanModel = new JabatanModel();
        $this->unitkerjaModel = new UnitkerjaModel();
        $this->statuspegawaiModel = new StatuspegawaiModel();
        $this->shiftkerjaModel = new ShiftkerjaModel();
    }

   public function index() {
    $keyword = $this->request->getGet('keyword');
    $db = \Config\Database::connect();

    $builder = $db->table('person');
    $builder->select('person.*, jobtitle.JOBTITLE, kdtkerj.NAMAUNIT, hc_statuspegawai.KETERANGAN as status_keterangan');
    $builder->join('jobtitle', 'person.IDJOB = jobtitle.IDJOB', 'left');
    $builder->join('kdtkerj', 'person.KDKRJ = kdtkerj.KDKRJ', 'left');
    $builder->join('hc_statuspegawai', 'person.STSPEG = hc_statuspegawai.STSPEG', 'left');

    if ($keyword) {
        $builder->groupStart()
            ->like('person.NIPEG', $keyword)
            ->orLike('person.NAMA', $keyword)
            ->orLike('jobtitle.JOBTITLE', $keyword)
            ->orLike('hc_statuspegawai.KETERANGAN', $keyword)
            ->orLike('kdtkerj.NAMAUNIT', $keyword)
            ->groupEnd();
    }

    $data['person'] = $builder->get()->getResultArray();
    return view('person', $data);
}

   public function view($nipeg) {
    $db = \Config\Database::connect();

    $builder = $db->table('person');
    $builder->select('
        person.*,
        jobtitle.JOBTITLE,
        jobtitle.IDJOB_UP,
        kdtkerj.NAMAUNIT,
        hc_statuspegawai.KETERANGAN as status_keterangan,
        fwaktukerj.KETERANGAN as shift_keterangan
    ');
    $builder->join('jobtitle', 'person.IDJOB = jobtitle.IDJOB', 'left');
    $builder->join('kdtkerj', 'person.KDKRJ = kdtkerj.KDKRJ', 'left');
    $builder->join('hc_statuspegawai', 'person.STSPEG = hc_statuspegawai.STSPEG', 'left');
    $builder->join('fwaktukerj', 'person.KD_SHIFT = fwaktukerj.KD_SHIFT', 'left'); 
    $builder->where('person.NIPEG', $nipeg);

    $data['person'] = $builder->get()->getRowArray();
    return view('view_person', $data);
}


    public function create() {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        return view('create_person', [
            'person'  => $this->personModel->findAll(),
            'jobtitle' => $this->jabatanModel->findAll(),
            'kdtkerj' => $this->unitkerjaModel->findAll(),
            'hc_statuspegawai' => $this->statuspegawaiModel->findAll(),
            'fwaktukerj' => $this->shiftkerjaModel->findAll(),
        ]);
    }

    public function store() {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $data = $this->request->getPost();
        $data['NIPEG'] = session()->get('nipeg');

        $file = $this->request->getFile('P_FOTO');
        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'Harap unggah file foto.');
            return redirect()->back()->withInput();
        }

        if (in_array($file->getExtension(), ['jpg', 'jpeg', 'png'])) {
            $file->move(FCPATH . 'uploads');
            $data['P_FOTO'] = $file->getName();
        } else {
            session()->setFlashdata('error', 'Format file tidak valid. Harus JPG, JPEG, atau PNG.');
            return redirect()->back()->withInput();
        }

        $this->personModel->save($data);
        session()->setFlashdata('message', 'Data berhasil ditambahkan.');
        return redirect()->to('person');
    }

    public function delete($nipeg) {
        $this->personModel->delete($nipeg);
        session()->setFlashdata('message', 'Data berhasil dihapus.');
        return redirect()->to('person');
    }

    public function edit($nipeg) {
        return view('edit_person', [
            'person' => $this->personModel->find($nipeg),
            'jobtitle' => $this->jabatanModel->findAll(),
            'kdtkerj' => $this->unitkerjaModel->findAll(),
            'hc_statuspegawai' => $this->statuspegawaiModel->findAll(),
            'fwaktukerj' => $this->shiftkerjaModel->findAll(),
        ]);
    }

    public function update($nipeg) {
    $data = $this->request->getPost();
    $file = $this->request->getFile('P_FOTO');

    $person = $this->personModel->find($nipeg);
    if (!$person) {
        session()->setFlashdata('error', 'Data tidak ditemukan.');
        return redirect()->back();
    }

    if ($file && $file->isValid()) {
    if (in_array($file->getExtension(), ['jpg', 'jpeg', 'png'])) {
        // Simpan ke public/foto
        $file->move(FCPATH . 'foto');

        // Simpan nama file ke database
        $data['P_FOTO'] = $file->getName();
    } else {
        session()->setFlashdata('error', 'Format file tidak valid. Harus JPG, JPEG, atau PNG.');
        return redirect()->back()->withInput();
    }
}


    // Ambil IDJOB_UP dari tabel jobtitle sesuai IDJOB yang dipilih
    if (!empty($data['IDJOB'])) {
        $job = $this->jabatanModel->find($data['IDJOB']);
        if ($job && isset($job['IDJOB_UP'])) {
            $data['IDJOB_UP'] = $job['IDJOB_UP'];
        }
        
    }

    // Batasi kolom yang boleh diedit user
    if (session()->get('role') === 'user') {
        $data = array_intersect_key($data, array_flip([
            'P_FOTO', 'TMLHR1', 'TGLHR1', 'KELMIN', 'AGAMA', 'HP', 'E_MAIL',
            'ALMAT1', 'DSKLR1', 'KECMT1', 'KOTA1', 'KODEPOS',
            'PEND_JENJANG_TERAKHIR', 'PEND_NAMA_INSTANSI', 'PEND_JURUSAN',
            'PEND_TAHUN_LULUS', 'PEND_NO_IJAZAH',
            'NAMA_PENGHARGAAN_TERAKHIR', 'PEMBERI_PENGHARGAAN',
            'TAHUN_PENGHARGAAN', 'DESKRIPSI_PENGHARGAAN'
        ]));
    }

    $this->personModel->update($nipeg, $data);
    session()->setFlashdata('message', 'Data berhasil diperbarui.');

    return session()->get('role') === 'user'
        ? redirect()->to('/view_person')
        : redirect()->to('/person');
}


    public function viewLoggedIn() {
    $nipeg = session()->get('nipeg');
    if (!$nipeg) return redirect()->to('/login');

    $db = \Config\Database::connect();
    $builder = $db->table('person');
    $builder->select('
        person.*,
        person.KDKRJ,
        jobtitle.JOBTITLE,
        jobtitle.IDJOB_UP,
        jobtitle.TINGKATJABATAN,
        hc_tingkat_jabatan.KETERANGAN as jabatan_keterangan,
        kdtkerj.NAMAUNIT,
        hc_statuspegawai.KETERANGAN as status_keterangan,
        fwaktukerj.KETERANGAN as shift_keterangan
    ');
    $builder->join('jobtitle', 'person.IDJOB = jobtitle.IDJOB', 'left');
    $builder->join('hc_tingkat_jabatan', 'jobtitle.TINGKATJABATAN = hc_tingkat_jabatan.TINGKATJABATAN', 'left');
    $builder->join('kdtkerj', 'person.KDKRJ = kdtkerj.KDKRJ', 'left');
    $builder->join('hc_statuspegawai', 'person.STSPEG = hc_statuspegawai.STSPEG', 'left');
    $builder->join('fwaktukerj', 'person.KD_SHIFT = fwaktukerj.KD_SHIFT', 'left');
    $builder->where('person.NIPEG', $nipeg);

    $person = $builder->get()->getRowArray();

    if (!$person) {
        dd("NIPEG dari session: $nipeg", "Data person tidak ditemukan");
    }

    return view('view_person', ['person' => $person]);
}
}