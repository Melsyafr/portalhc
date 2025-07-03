<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';     
    protected $primaryKey = 'id';

    protected $allowedFields = ['nipeg', 'password', 'role']; 

    protected $useTimestamps = false; // atau true jika kamu punya kolom created_at/updated_at
    protected $returnType    = 'array'; 

    
    public function getUserByNipeg($nipeg)
    {
        return $this->where('nipeg', $nipeg)->first();
    }
}
