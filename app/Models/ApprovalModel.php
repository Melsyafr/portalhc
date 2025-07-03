<?php

namespace App\Models;

use CodeIgniter\Model;

class ApprovalModel extends Model
{
    protected $table = 'approval';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['JENIS_IJIN', 'BAYAR', 'KODE_SAP', 'STATUS', 'KD_IJIN','NIPEG','NAMA','TGL_MULAI','TGL_SELESAI'];
    protected $useTimestamps = true;
}
