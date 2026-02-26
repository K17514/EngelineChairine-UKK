<?php

namespace App\Models;

use CodeIgniter\Model;

class M_group_form extends Model
{
    protected $returnType = 'array';
    protected $table = 'group_form';
    protected $primaryKey = 'id_group_form'; // Assuming auto-increment primary key
    protected $allowedFields = [
        'id_form', 'id_level', 'can_read','can_create', 'can_approve'
    ];


    public function getGroupFormById($id)
    {
        return $this->find($id);
    }

    public function getPermissionsByLevel($id_level)
    {
        return $this->where('id_level', $id_level)->findAll();
    }

    public function getFormsByLevel($id_level)
    {
        return $this->select('group_form.*, form.deskripsi, form.route, form.jenis_form, form.icon')
                    ->join('form', 'form.id_form = group_form.id_form')
                    ->where('group_form.id_level', $id_level)
                    ->findAll();
    }
}
