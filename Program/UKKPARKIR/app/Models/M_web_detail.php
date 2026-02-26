<?php

namespace App\Models;

use CodeIgniter\Model;

class M_web_detail extends Model
{
    protected $table = 'web_detail';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = ['title', 'logo', 'autentikasi'];
    
    public function getWebDetail()
    {
        return $this->first();
    }
    
    public function updateWebDetail($data)
    {
        return $this->update(1, $data); // Assuming single record with id 1
    }
}
