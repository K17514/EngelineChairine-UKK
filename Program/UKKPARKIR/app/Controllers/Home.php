<?php

namespace App\Controllers;

use App\Models\M_login;
use App\Models\M_level;
use App\Models\M_kendaraan;
use App\Models\M_tarif;
use App\Models\M_area_parkir;
use App\Models\M_web_detail;







class Home extends BaseController
{
    public function __construct()
    {
        $this->model = new M_login();
        $this->mlevel = new M_level();
        $this->mkendaraan = new M_kendaraan();
        $this->mtarif = new M_tarif();
        $this->marea_parkir = new M_area_parkir();
        $this->mtransaksi = new \App\Models\M_transaksi();
        $this->mweb_detail = new M_web_detail();
    }

    public function index()
    {
        if (session()->get('level') > 0) {
            $webData['webDetail'] = $this->mweb_detail->getWebDetail();
            
            // Get user data with level join
            $userId = session()->get('id_user');
            $userData = $this->model->select('user.*, level.nama_level')
                                   ->join('level', 'level.id_level = user.level')
                                   ->where('user.id_user', $userId)
                                   ->first();
            
            $data['user'] = $userData;
            $data['level_name'] = $userData['nama_level'] ?? 'Unknown';
            
            echo view('header', $webData);
            echo view('menu');
            echo view('index', $data);
            echo view('footer');
        } else {
            return redirect()->to('/');
        }
    }

    public function tampildata()
    {
        $webData['webDetail'] = $this->mweb_detail->getWebDetail();
        $parent['user'] = $this->model->getUserWithLevel();
        $parent['level'] = $this->mlevel->findAll();
        $parent['kendaraan'] = $this->mkendaraan->getKendaraanWithUser();
        $parent['tarif'] = $this->mtarif->getAllTarif();
        $parent['area_parkir'] = $this->marea_parkir->getAreaWithAvailability();

        echo view('header', $webData);
        echo view('menu');
        echo view('tampildata', $parent);
    }

    public function formdatas()
    {
        $webData['webDetail'] = $this->mweb_detail->getWebDetail();
        $parent['user'] = $this->model->findAll();
        $parent['kendaraan'] = $this->mkendaraan->getKendaraanWithUser();
        $parent['tarif'] = $this->mtarif->getAllTarif();
        $parent['area_parkir'] = $this->marea_parkir->getAreaWithAvailability();
        $parent['transaksi_aktif'] = $this->mtransaksi->getTransaksiAktif();
        echo view('header', $webData);
        echo view ('menu');
        echo view ('inputdatas', $parent);
        echo view ('footer');
    }


}
