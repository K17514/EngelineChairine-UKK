<?php

namespace App\Controllers;

use App\Models\M_transaksi;
use App\Models\M_kendaraan;
use App\Models\M_tarif;
use App\Models\M_area_parkir;
use App\Models\M_web_detail;
use Dompdf\Dompdf;
use Dompdf\Options;

class Transaksi extends BaseController
{
    protected $M_transaksi;
    protected $M_kendaraan;
    protected $M_tarif;
    protected $M_area_parkir;
    protected $M_login;
    protected $M_web_detail;

    public function __construct()
    {
        $this->M_transaksi = new M_transaksi();
        $this->M_kendaraan = new \App\Models\M_kendaraan();
        $this->M_tarif = new \App\Models\M_tarif();
        $this->M_area_parkir = new \App\Models\M_area_parkir();
        $this->M_login = new \App\Models\M_login();
        $this->M_web_detail = new M_web_detail();
    }

        public function index()
{
    $webData['webDetail'] = $this->M_web_detail->getWebDetail();

    $status = $this->request->getGet('status');
    $tanggalAwal = $this->request->getGet('tanggal_awal');
    $tanggalAkhir = $this->request->getGet('tanggal_akhir');
    
    $data['status'] = $status;
    $data['tanggal_awal'] = $tanggalAwal;
    $data['tanggal_akhir'] = $tanggalAkhir;

    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        // Filter berdasarkan tanggal dan status
        $statusLower = !empty($status) ? strtolower($status) : null;
        $data['transaksi'] = $this->M_transaksi->getLaporan($tanggalAwal, $tanggalAkhir, $statusLower);
    } elseif (!empty($status)) {
        // Filter berdasarkan status saja
        $data['transaksi'] = $this->M_transaksi->getTransaksiByStatus2(strtolower($status));
    } else {
        // Ambil semua data
        $data['transaksi'] = $this->M_transaksi->getTransaksiWithRelations();
    }

    $data['title'] = 'Data Transaksi Parkir';

    echo view('header', $webData);
    echo view('menu');
    echo view('transaksi_index', $data);
    echo view('footer');
}

    public function masuk()
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['kendaraan'] = $this->M_kendaraan->getKendaraanWithUser();
        $data['area_parkir'] = $this->M_area_parkir->getAreaWithAvailability();
        $data['tarif'] = $this->M_tarif->getAllTarif();
        $data['transaksi_aktif'] = $this->M_transaksi->getTransaksiAktif();
        $data['title'] = 'Kendaraan Masuk';
        
        // Debug: Log data untuk debugging
        log_message('debug', 'Kendaraan data count: ' . count($data['kendaraan']));
        log_message('debug', 'Area parkir data count: ' . count($data['area_parkir']));
        log_message('debug', 'Tarif data count: ' . count($data['tarif']));
        log_message('debug', 'Transaksi aktif count: ' . count($data['transaksi_aktif']));
        
        echo view('header', $webData);
        echo view('menu');
        return view('transaksi_masuk', $data);
        echo view('footer');
    }

    public function storeMasuk()
    {
        $platNomor = $this->request->getPost('plat_nomor');
        $idArea = $this->request->getPost('id_area');
        $idTarif = $this->request->getPost('id_tarif');
        $waktuMasuk = $this->request->getPost('waktu_masuk') ?: date('Y-m-d H:i:s');
        
        // Cek kendaraan berdasarkan plat nomor
        $kendaraan = $this->M_kendaraan->getKendaraanByPlat($platNomor);
        if (!$kendaraan) {
            session()->setFlashdata('error', 'Kendaraan dengan plat nomor tersebut tidak terdaftar');
            return redirect()->back()->withInput();
        }
        
        // Cek apakah kendaraan sudah ada transaksi aktif
        $activeTransaksi = $this->M_transaksi->getActiveTransaksiByPlat($platNomor);
        if ($activeTransaksi) {
            session()->setFlashdata('error', 'Kendaraan dengan plat nomor ' . $platNomor . ' masih berada di dalam area parkir. Waktu masuk: ' . date('H:i, d M Y', strtotime($activeTransaksi['waktu_masuk'])));
            return redirect()->back()->withInput();
        }
        
        // Cek area tersedia
        $area = $this->M_area_parkir->find($idArea);
        if ($area['terisi'] >= $area['kapasitas']) {
            session()->setFlashdata('error', 'Area parkir sudah penuh');
            return redirect()->back()->withInput();
        }
        
        // Simpan transaksi
        $data = [
            'id_kendaraan' => $kendaraan['id_kendaraan'],
            'waktu_masuk' => $waktuMasuk,
            'id_tarif' => $idTarif,
            'status' => 'masuk',
            'id_user' => session()->get('id_user'),
            'id_area' => $idArea
        ];
        
        if ($this->M_transaksi->save($data)) {
            // Update area parkir
            $this->M_area_parkir->updateTerisi($idArea, true);
            
            session()->setFlashdata('success', 'Transaksi parkir masuk berhasil dicatat');
            return redirect()->to('/transaksi/masuk');
        } else {
            session()->setFlashdata('error', 'Gagal mencatat transaksi masuk');
            return redirect()->back()->withInput();
        }
    }

    public function keluar()
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        // Jika POST request, proses transaksi keluar
        if ($this->request->getMethod() === 'post') {
            return $this->processKeluar();
        }
        
        // Jika GET request, tampilkan form
        $data['transaksi_aktif'] = $this->M_transaksi->getTransaksiAktif();
        $data['title'] = 'Transaksi Parkir Keluar';
        echo view('header', $webData);
        echo view('menu');
        return view('transaksi_keluar', $data);
        echo view('footer');
    }
    
    public function processKeluar()
    {
        $idParkir = $this->request->getPost('id_parkir');
        $waktuKeluar = $this->request->getPost('waktu_keluar') ?: date('Y-m-d H:i:s');
        $durasiJam = $this->request->getPost('durasi_jam');
        $biayaTotal = $this->request->getPost('biaya_total');
        
        // Validasi transaksi
        $transaksi = $this->M_transaksi->getTransaksiById($idParkir);
        if (!$transaksi || $transaksi['status'] != 'masuk') {
            session()->setFlashdata('error', 'Transaksi tidak valid atau sudah selesai');
            return redirect()->to('/transaksi/keluar');
        }
        
        // Update transaksi
        $data = [
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'status' => 'keluar'
        ];
        
        if ($this->M_transaksi->update($idParkir, $data)) {
            // Update area parkir
            $this->M_area_parkir->updateTerisi($transaksi['id_area'], false);
            
            session()->setFlashdata('success', 'Kendaraan berhasil keluar. Total biaya: Rp ' . number_format($biayaTotal, 0, ',', '.'));
            return redirect()->to('/transaksi/keluar');
        } else {
            session()->setFlashdata('error', 'Gagal mencatat kendaraan keluar');
            return redirect()->back()->withInput();
        }
    }

    public function struk($id)
    {
        $transaksi = $this->M_transaksi->getTransaksiWithRelations($id);
        
        if (!$transaksi) {
            session()->setFlashdata('error', 'Transaksi tidak ditemukan');
            return redirect()->to('/transaksi');
        }
        
        $data['transaksi'] = $transaksi[0]; // Get first result
        return view('struk_parkir', $data);
    }

    public function strukMasuk($id)
    {
        $transaksi = $this->M_transaksi->getTransaksiWithRelations($id);
        
        if (!$transaksi) {
            session()->setFlashdata('error', 'Transaksi tidak ditemukan');
            return redirect()->to('/transaksi');
        }
        
        $data['transaksi'] = $transaksi[0]; // Get first result
        return view('struk_masuk', $data);
    }

    public function strukKeluar($id)
    {
        $transaksi = $this->M_transaksi->getTransaksiByIdWithRelations($id);
        
        if (!$transaksi) {
            session()->setFlashdata('error', 'Transaksi tidak ditemukan');
            return redirect()->to('/transaksi');
        }
        
        $data['transaksi'] = $transaksi;
        return view('struk_parkir', $data);
    }

    public function aktif()
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $data['transaksi'] = $this->M_transaksi->getTransaksiAktif();
        $data['title'] = 'Transaksi Aktif';
        echo view('header', $webData);
        echo view('menu');
        return view('transaksi/aktif', $data);
        echo view('footer');
    }

    public function laporan()
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $status = $this->request->getGet('status');
        
        $data['transaksi'] = $this->M_transaksi->getLaporan($tanggalAwal, $tanggalAkhir, $status);
        $data['summary'] = $this->M_transaksi->getSummary($tanggalAwal, $tanggalAkhir, $status);
        $data['tanggal_awal'] = $tanggalAwal;
        $data['tanggal_akhir'] = $tanggalAkhir;
        $data['status'] = $status;
        
        echo view('header', $webData);
        echo view('menu');
        return view('laporan_transaksi', $data);
        echo view('footer');
    }


public function exportPdf()
{
    $tanggal_awal  = $this->request->getGet('tanggal_awal');
    $tanggal_akhir = $this->request->getGet('tanggal_akhir');
    $status        = $this->request->getGet('status');

    $builder = $this->M_transaksi->getTransaksiWithRelations2();

    if ($tanggal_awal) {
        $builder->where('DATE(waktu_masuk) >=', $tanggal_awal);
    }

    if ($tanggal_akhir) {
        $builder->where('DATE(waktu_masuk) <=', $tanggal_akhir);
    }

    if ($status) {
        $builder->where('status', $status);
    }

    $data['transaksi'] = $builder->findAll();

    // Load view PDF
    $html = view('laporan_pdf', $data);

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    // FORCE DOWNLOAD
    $dompdf->stream('laporan-transaksi.pdf', [
        'Attachment' => true
    ]);
}
}
