<?php

namespace App\Models;

use CodeIgniter\Model;

class M_kendaraan extends Model
{
    protected $table = 'tb_kendaraan';
    protected $returnType = 'array';
    protected $primaryKey = 'id_kendaraan';
    protected $allowedFields = [
        'plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik', 'id_user'
    ];

    public function getKendaraanById($id)
    {
        return $this->find($id);
    }

    public function getKendaraanByPlat($plat)
    {
        return $this->where('plat_nomor', $plat)->first();
    }

    public function getKendaraanWithUser()
    {
        return $this->select('tb_kendaraan.*, user.username, user.email')
                    ->join('user', 'user.id_user = tb_kendaraan.id_user')
                    ->findAll();
    }

    public function getUsersForDropdown()
    {
        $db = \Config\Database::connect();
        $query = $db->table('user')->get();
        return $query->getResultArray();
    }

    public function isPlatNomorExists($plat_nomor, $exclude_id = null)
    {
        $builder = $this->where('plat_nomor', $plat_nomor);
        
        if ($exclude_id) {
            $builder->where('id_kendaraan !=', $exclude_id);
        }
        
        // Debug: Get the last query
        $query = $builder->get();
        $result = $query->getResult();
        
        // Log debug info
        log_message('debug', 'Checking plat existence: ' . $plat_nomor . 
                   ($exclude_id ? ' excluding ID: ' . $exclude_id : '') . 
                   ' - Found: ' . count($result) . ' results');
        
        return !empty($result);
    }

    public function getKendaraanByPlatMultiple($plat)
    {
        return $this->where('plat_nomor', $plat)->findAll();
    }
}
