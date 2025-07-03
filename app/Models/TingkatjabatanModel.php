<?php namespace App\Models;

use CodeIgniter\Model;

class TingkatjabatanModel extends Model {
    protected $table = 'hc_tingkat_jabatan';
    protected $primaryKey = 'TINGKATJABATAN';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['TINGKATJABATAN','KETERANGAN', 'XUSER', 'XUPDATE']; 
    public function search($keyword) {
        return $this->like('TINGKATJABATAN', $keyword)
                    ->orLike('KETERANGAN', $keyword)
                    ->findAll();
    }
}
