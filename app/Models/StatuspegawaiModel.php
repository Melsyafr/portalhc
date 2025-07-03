<?php namespace App\Models;

use CodeIgniter\Model;

class StatuspegawaiModel extends Model {
    protected $table = 'hc_statuspegawai';
    protected $primaryKey = 'STSPEG';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['STSPEG', 'KETERANGAN', 'XUSER', 'XUPDATE'];

    public function search($keyword) {
        return $this->like('STSPEG', $keyword)
                    ->orLike('KETERANGAN', $keyword)
                    ->findAll();
    }
}
