<?php

namespace App\Controllers;

use App\Models\M_tarif;
use App\Models\M_web_detail;

class Tarif extends BaseController
{
    protected $M_tarif;
    protected $M_web_detail;

    public function __construct()
    {
        $this->M_tarif = new M_tarif();
        $this->M_web_detail = new M_web_detail();
    }

    public function store()
    {
        $data = [
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam' => $this->request->getPost('tarif_per_jam')
        ];

        if ($this->M_tarif->save($data)) {
            session()->setFlashdata('success', 'Data tarif berhasil ditambahkan');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data tarif');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['tarif'] = $this->M_tarif->find($id);
        
        if (empty($data['tarif'])) {
            session()->setFlashdata('error', 'Data tarif tidak ditemukan');
            return redirect()->to('/tampildata');
        }
        
        echo view('header', $webData);
        return view('etarif', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $data = [
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam' => $this->request->getPost('tarif_per_jam')
        ];

        if ($this->M_tarif->update($id, $data)) {
            session()->setFlashdata('success', 'Data tarif berhasil diupdate');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal mengupdate data tarif');
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        if ($this->M_tarif->delete($id)) {
            session()->setFlashdata('success', 'Data tarif berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data tarif');
        }
        
        return redirect()->to('/tampildata');
    }

    public function getTarifByJenis($jenis)
    {
        $tarif = $this->M_tarif->getTarifByJenis($jenis);
        
        if ($tarif) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $tarif
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Tarif tidak ditemukan'
            ]);
        }
    }
}
