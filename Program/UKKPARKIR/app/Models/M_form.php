<?php

namespace App\Models;

use CodeIgniter\Model;

class M_form extends Model
{
    protected $table = 'form';
    protected $returnType = 'array';
    protected $primaryKey = 'id_form';
    protected $allowedFields = [
        'deskripsi', 'route', 'icon','jenis_form'
    ];

    public function getFormById($id)
    {
        return $this->find($id);
    }
}
