<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitkerjaModel extends Model
{
    protected $table = 'kdtkerj';
    protected $primaryKey = 'KDKRJ';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['KDKRJ', 'DIREKT', 'DIVISI', 'BAGIAN', 'STS', 'TAHUN', 'KDKRJ_UP', 'TMT_UNIT', 'TST_UNIT', 'TINGKAT', 'NAMAUNIT', 'FLAG', 'SAPSINGK', 'CJNUMBER', 'COST_CENTER', 'FLAG_GL', 'SAPDIVISI', 'GL_ACCOUNT'];
    
    public function search($keyword) {
        return $this->like('KDKRJ', $keyword)
                    ->orLike('DIVISI', $keyword)
                    ->findAll();
    }
}
