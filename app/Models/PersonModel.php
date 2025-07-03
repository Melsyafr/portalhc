<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonModel extends Model
{
    protected $table = 'person'; 
    protected $primaryKey = 'NIPEG'; 
    protected $useAutoIncrement = false;
    protected $allowedFields = ['NIPEG', 'NAMA', 'TMLHR1', 'TGLHR1', 'ALMAT1', 'DSKLR1', 'KECMT1', 'KOTA1', 'KELMIN', 'AGAMA', 'MULKRJ', 'STSPEG', 'E_MAIL', 'KD_SHIFT', 'KDKRJ', 'IDJOB', 'NIPEG_UP', 'HP','KODEBAND', 'NAMA_UP','IDJOB_UP','P_FOTO','PEND_JENJANG_TERAKHIR', 'PEND_NAMA_INSTANSI', 'PEND_JURUSAN', 'PEND_TAHUN_LULUS', 'PEND_NO_IJAZAH',
    'NAMA_PENGHARGAAN_TERAKHIR', 'PEMBERI_PENGHARGAAN', 'TAHUN_PENGHARGAAN', 'DESKRIPSI_PENGHARGAAN'];
    public function search($keyword) {
        return $this->like('NIPEG', $keyword)
                    ->orLike('NAMA', $keyword)
                    ->findAll();
    }
}
