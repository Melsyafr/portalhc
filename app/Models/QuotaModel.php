<?php

namespace App\Models;

use CodeIgniter\Model;

class QuotaModel extends Model
{
    protected $table = 'quota'; 
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['NIPEG', 'quota_tahunan', 'tahun']; 
    protected $useTimestamps = true; 
}