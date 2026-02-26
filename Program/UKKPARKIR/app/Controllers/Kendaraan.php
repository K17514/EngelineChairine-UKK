<?php

namespace App\Controllers;

use App\Models\M_kendaraan;
use App\Models\M_web_detail;

class Kendaraan extends BaseController
{
    protected $M_kendaraan;
    protected $M_web_detail;

    public function __construct()
    {
        $this->M_kendaraan = new M_kendaraan();
        $this->M_web_detail = new M_web_detail();
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'plat_nomor' => 'required|min_length[3]|max_length[20]',
            'jenis_kendaraan' => 'required',
            'warna' => 'required|max_length[50]',
            'pemilik' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $platNomor = $this->request->getPost('plat_nomor');
        
        // Check for duplicate license plate
        if ($this->M_kendaraan->isPlatNomorExists($platNomor)) {
            session()->setFlashdata('error', 'Plat nomor "' . $platNomor . '" sudah terdaftar dalam sistem. Setiap kendaraan harus memiliki plat nomor yang unik.');
            return redirect()->back()->withInput();
        }

        $data = [
            'plat_nomor' => $platNomor,
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'warna' => $this->request->getPost('warna'),
            'pemilik' => $this->request->getPost('pemilik'),
            'id_user' => session()->get('id_user')
        ];

        if ($this->M_kendaraan->save($data)) {
            session()->setFlashdata('success', 'Data kendaraan berhasil ditambahkan');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data kendaraan');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['kendaraan'] = $this->M_kendaraan->find($id);
        $data['user'] = $this->M_kendaraan->getUsersForDropdown();
        
        if (empty($data['kendaraan'])) {
            session()->setFlashdata('error', 'Data kendaraan tidak ditemukan');
            return redirect()->to('/tampildata');
        }
        
        echo view('header', $webData);
        return view('ekendaraan', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $platNomor = $this->request->getPost('plat_nomor');
        
        // Check for duplicate license plate (excluding current vehicle)
        if ($this->M_kendaraan->isPlatNomorExists($platNomor, $id)) {
            session()->setFlashdata('error', 'Plat nomor "' . $platNomor . '" sudah digunakan oleh kendaraan lain. Setiap kendaraan harus memiliki plat nomor yang unik.');
            return redirect()->back()->withInput();
        }

        $data = [
            'plat_nomor' => $platNomor,
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'warna' => $this->request->getPost('warna'),
            'pemilik' => $this->request->getPost('pemilik')
        ];

        if ($this->M_kendaraan->update($id, $data)) {
            session()->setFlashdata('success', 'Data kendaraan berhasil diupdate');
            return redirect()->to('/tampildata');
        } else {
            session()->setFlashdata('error', 'Gagal mengupdate data kendaraan');
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        if ($this->M_kendaraan->delete($id)) {
            session()->setFlashdata('success', 'Data kendaraan berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data kendaraan');
        }
        
        return redirect()->to('/tampildata');
    }

    public function search()
    {
        $plat = $this->request->getGet('plat_nomor');
        $kendaraan = $this->M_kendaraan->getKendaraanByPlat($plat);
        
        if ($kendaraan) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $kendaraan
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kendaraan tidak ditemukan'
            ]);
        }
    }

    public function checkPlat()
    {
        try {
            $platNomor = $this->request->getGet('plat_nomor');
            $excludeId = $this->request->getGet('exclude_id');
            
            if (!$platNomor) {
                return $this->response->setJSON([
                    'exists' => false,
                    'debug' => 'No plat nomor provided'
                ]);
            }
            
            $exists = $this->M_kendaraan->isPlatNomorExists($platNomor, $excludeId);
            
            // Debug: Check what the actual result is
            $debugInfo = [
                'plat_nomor' => $platNomor,
                'exclude_id' => $excludeId,
                'exists' => $exists,
                'query_debug' => 'Checking for: ' . $platNomor . ($excludeId ? ' excluding ' . $excludeId : '')
            ];
            
            return $this->response->setJSON([
                'exists' => $exists,
                'debug' => $debugInfo
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Error in checkPlat: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'Internal server error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function detectDuplicates()
    {
        $db = \Config\Database::connect();
        
        // Find all duplicate plates
        $duplicatesQuery = $db->query("
            SELECT plat_nomor, GROUP_CONCAT(id_kendaraan) as ids, COUNT(*) as count 
            FROM tb_kendaraan 
            GROUP BY plat_nomor 
            HAVING count > 1
        ")->getResult();
        
        $duplicates = [];
        
        foreach ($duplicatesQuery as $duplicate) {
            $ids = explode(',', $duplicate->ids);
            $vehicles = [];
            
            foreach ($ids as $id) {
                $vehicle = $this->M_kendaraan->find($id);
                if ($vehicle) {
                    $vehicles[] = $vehicle;
                }
            }
            
            $duplicates[$duplicate->plat_nomor] = $vehicles;
        }
        
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['duplicates'] = $duplicates;
        $data['title'] = 'Deteksi Duplikat Plat Nomor';
        
        echo view('header', $webData);
        echo view('menu');
        return view('fix_duplicates', $data);
        echo view('footer');
    }

    public function updatePlat()
    {
        $id = $this->request->getPost('id_kendaraan');
        $newPlat = $this->request->getPost('plat_nomor');
        
        // Check if new plat already exists (excluding current vehicle)
        if ($this->M_kendaraan->isPlatNomorExists($newPlat, $id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Plat nomor sudah digunakan oleh kendaraan lain'
            ]);
        }
        
        if ($this->M_kendaraan->update($id, ['plat_nomor' => $newPlat])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Plat nomor berhasil diperbarui'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal memperbarui plat nomor'
            ]);
        }
    }

    public function fixAllDuplicates()
    {
        $db = \Config\Database::connect();
        
        // Find all duplicate plates
        $duplicatesQuery = $db->query("
            SELECT plat_nomor, GROUP_CONCAT(id_kendaraan ORDER BY id_kendaraan) as ids, COUNT(*) as count 
            FROM tb_kendaraan 
            GROUP BY plat_nomor 
            HAVING count > 1
        ")->getResult();
        
        $fixedCount = 0;
        
        foreach ($duplicatesQuery as $duplicate) {
            $ids = explode(',', $duplicate->ids);
            
            // Keep first one, fix the rest
            for ($i = 1; $i < count($ids); $i++) {
                $newPlat = $duplicate->plat_nomor . '_DUP' . $i;
                
                // Make sure new plat doesn't exist
                $counter = 1;
                while ($this->M_kendaraan->isPlatNomorExists($newPlat)) {
                    $newPlat = $duplicate->plat_nomor . '_DUP' . ($i + $counter);
                    $counter++;
                }
                
                if ($this->M_kendaraan->update($ids[$i], ['plat_nomor' => $newPlat])) {
                    $fixedCount++;
                }
            }
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => "Berhasil memperbaiki {$fixedCount} plat nomor duplikat"
        ]);
    }
}
