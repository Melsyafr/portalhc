<?php

namespace App\Models;

use CodeIgniter\Model;

class KalenderModel extends Model
{
    protected $table = 'fharilibur'; 
    protected $primaryKey = 'TANGGAL'; 
    protected $useAutoIncrement = false;
    protected $allowedFields = ['TANGGAL', 'KETERANGAN', 'STS_LIBUR', 'MK'];
      protected $useTimestamps = false; 
}
