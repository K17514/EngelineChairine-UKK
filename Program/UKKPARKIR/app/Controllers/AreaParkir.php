<?php

namespace App\Controllers;

use App\Models\M_area_parkir;
use App\Models\M_web_detail;

class AreaParkir extends BaseController
{
    protected $M_area_parkir;
    protected $M_web_detail;

    public function __construct()
    {
        $this->M_area_parkir = new M_area_parkir();
        $this->M_web_detail = new M_web_detail();
    }

    public function store()
    {
        $data = [
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi' => 0
        ];

        if ($this->M_area_parkir->save($data)) {
            session()->setFlashdata('success', 'Area parkir berhasil ditambahkan');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan area parkir');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['area'] = $this->M_area_parkir->getAreaById($id);
        $data['title'] = 'Edit Area Parkir';
        
        if (empty($data['area'])) {
            session()->setFlashdata('error', 'Data area parkir tidak ditemukan');
            return redirect()->to('/tampildata');
        }
        
        echo view('header', $webData);
        return view('earea_parkir', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $area = $this->M_area_parkir->getAreaById($id);
        $kapasitas_baru = $this->request->getPost('kapasitas');
        
        if ($kapasitas_baru < $area['terisi']) {
            session()->setFlashdata('error', 'Kapasitas baru tidak boleh kurang dari jumlah kendaraan yang terisi');
            return redirect()->back()->withInput();
        }

        $data = [
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $kapasitas_baru
        ];

        if ($this->M_area_parkir->update($id, $data)) {
            session()->setFlashdata('success', 'Area parkir berhasil diupdate');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal mengupdate area parkir');
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        $area = $this->M_area_parkir->getAreaById($id);
        
        if ($area['terisi'] > 0) {
            session()->setFlashdata('error', 'Tidak dapat menghapus area yang masih memiliki kendaraan terparkir');
            return redirect()->to('/tampildata');
        }

        if ($this->M_area_parkir->delete($id)) {
            session()->setFlashdata('success', 'Area parkir berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus area parkir');
        }
        
        return redirect()->to('/tampildata');
    }

    public function status($id)
    {
        $area = $this->M_area_parkir->getAreaById($id);
        
        if ($area) {
            $data = [
                'area' => $area,
                'tersedia' => $this->M_area_parkir->getAvailableSlots($id),
                'persentase' => $area['kapasitas'] > 0 ? 
                    round(($area['terisi'] / $area['kapasitas']) * 100, 2) : 0
            ];
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Area parkir tidak ditemukan'
            ]);
        }
    }

    public function reset($id)
    {
        $area = $this->M_area_parkir->getAreaById($id);
        
        if ($area['terisi'] > 0) {
            session()->setFlashdata('error', 'Tidak dapat mereset area yang masih memiliki kendaraan terparkir');
            return redirect()->to('/area-parkir');
        }

        if ($this->M_area_parkir->update($id, ['terisi' => 0])) {
            session()->setFlashdata('success', 'Kapasitas area berhasil direset');
        } else {
            session()->setFlashdata('error', 'Gagal mereset kapasitas area');
        }
        
        return redirect()->to('/area-parkir');
    }
}
