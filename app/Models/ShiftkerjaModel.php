<?php

namespace App\Models;

use CodeIgniter\Model;

class ShiftkerjaModel extends Model
{
    protected $table = 'fwaktukerj';
    protected $primaryKey = 'KD_SHIFT';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['KD_SHIFT', 'KETERANGAN', 'WAKTU_AWAL', 'WAKTU_AKHIR', 'TOLERANSI', 'BERLAKU'];

  
    public function search($keyword)
    {
        return $this->like('KETERANGAN', $keyword)
                    ->orLike('KD_SHIFT', $keyword) 
                    ->findAll();
    }
}
