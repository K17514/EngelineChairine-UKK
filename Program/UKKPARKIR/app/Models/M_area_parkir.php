<?php

namespace App\Models;

use CodeIgniter\Model;

class M_area_parkir extends Model
{
    protected $table = 'tb_area_parkir';
    protected $returnType = 'array';
    protected $primaryKey = 'id_area';
    protected $allowedFields = [
        'nama_area', 'kapasitas', 'terisi'
    ];

    public function getAreaById($id)
    {
        return $this->find($id);
    }

    public function updateTerisi($id, $increment = true)
    {
        $area = $this->find($id);
        if ($area) {
            $terisi = $increment ? $area['terisi'] + 1 : $area['terisi'] - 1;
            $terisi = max(0, min($terisi, $area['kapasitas']));
            return $this->update($id, ['terisi' => $terisi]);
        }
        return false;
    }

    public function getAvailableSlots($id)
    {
        $area = $this->find($id);
        if ($area) {
            return $area['kapasitas'] - $area['terisi'];
        }
        return 0;
    }

    public function getAllArea()
    {
        return $this->findAll();
    }

    public function resetArea($id)
    {
        return $this->update($id, ['terisi' => 0]);
    }

    public function getAreaWithAvailability()
    {
        $areas = $this->findAll();
        foreach ($areas as &$area) {
            $area['tersedia'] = $area['kapasitas'] - $area['terisi'];
            $area['persentase'] = $area['kapasitas'] > 0 ? 
                round(($area['terisi'] / $area['kapasitas']) * 100, 2) : 0;
        }
        return $areas;
    }
}
