<?php

namespace App\Models;

use CodeIgniter\Model;

class M_tarif extends Model
{
    protected $table = 'tb_tarif';
    protected $returnType = 'array';
    protected $primaryKey = 'id_tarif';
    protected $allowedFields = [
        'jenis_kendaraan', 'tarif_per_jam'
    ];

    public function getTarifById($id)
    {
        return $this->find($id);
    }

    public function getTarifByJenis($jenis)
    {
        return $this->where('jenis_kendaraan', $jenis)->first();
    }

    public function getAllTarif()
    {
        return $this->findAll();
    }

    public function getTarifOptions()
    {
        return $this->select('id_tarif, jenis_kendaraan, tarif_per_jam')->findAll();
    }
}
