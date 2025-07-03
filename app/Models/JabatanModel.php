<?php namespace App\Models;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table      = 'jobtitle';
    protected $primaryKey = 'IDJOB';
    protected $useAutoIncrement = false;
    protected $allowedFields = [ 'IDJOB','IDJOB_UP','JOBTITLE','TMTJOBDESC','TSTJOBDESC','KDKRJ','STS','Z_TAHUN', 'TINGKATJABATAN' ];

    public function search($keyword) {
        return $this->like('IDJOB', $keyword)
                    ->orLike('JOBTITLE', $keyword)
                    ->findAll();
    }
}