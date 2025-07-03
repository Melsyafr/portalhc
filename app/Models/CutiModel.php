<?php

namespace App\Models;

use CodeIgniter\Model;

class CutiModel extends Model
{
    protected $table = 'tblijin';
    protected $primaryKey = 'KD_IJIN';
    protected $useAutoIncrement = true;
protected $useTimestamps = true;

    protected $allowedFields = ['KD_IJIN', 'JENIS_IJIN', 'BAYAR', 'KODE_SAP','STATUS', 'alasan_penolakan','NIPEG','NAMA','TGL_MULAI','TGL_SELESAI'];
    public function search($keyword) {
        return $this->like('KD_IJIN', $keyword)
                    ->orLike('JENIS_IJIN', $keyword)
                    ->findAll();
    }
}
