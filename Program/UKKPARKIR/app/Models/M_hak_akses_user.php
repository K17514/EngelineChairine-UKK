<?php

namespace App\Models;

use CodeIgniter\Model;

class M_hak_akses_user extends Model
{
    protected $table = 'hak_akses_user';
    protected $primaryKey = 'id_hak_akses'; // Assuming auto-increment primary key
    protected $allowedFields = [
        'id_user', 'id_level'
    ];
    protected $returnType = 'array';

    public function __construct()
    {
        parent::__construct();
    }


    public function getUserAccessById($id)
    {
        return $this->find($id);
    }

    public function getUserLevel($id_user)
    {
        return $this->where('id_user', $id_user)->first();
    }

    public function getUsersByLevel($id_level)
    {
        return $this->select('hak_akses_user.*, user.username, user.email')
                    ->join('user', 'user.id_user = hak_akses_user.id_user')
                    ->where('hak_akses_user.id_level', $id_level)
                    ->findAll();
    }
}
