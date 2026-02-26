<?php

namespace App\Models;

use CodeIgniter\Model;

class M_transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $returnType = 'array';
    protected $primaryKey = 'id_parkir';
    protected $allowedFields = [
        'id_kendaraan', 'waktu_masuk', 'waktu_keluar', 'id_tarif', 
        'durasi_jam', 'biaya_total', 'status', 'id_user', 'id_area'
    ];

    public function getTransaksiById($id)
    {
        return $this->find($id);
    }

    public function getTransaksiWithRelations()
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                            tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                            user.nama_lengkap as nama_petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('user', 'user.id_user = tb_transaksi.id_user', 'left')
                    ->findAll();
    }

    public function getTransaksiByIdWithRelations($id)
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                            tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                            user.nama_lengkap as nama_petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('user', 'user.id_user = tb_transaksi.id_user', 'left')
                    ->where('tb_transaksi.id_parkir', $id)
                    ->first();
    }

    
    public function getTransaksiWithRelations2()
{
    return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                        tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                        user.nama_lengkap as nama_petugas')
                ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                ->join('user', 'user.id_user = tb_transaksi.id_user', 'left');
}

    public function getTransaksiByStatus($status)
    {
        return $this->where('status', $status)->findAll();
    }
    public function getTransaksiByStatus2($status)
{
    return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                            tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                            user.nama_lengkap as nama_petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('user', 'user.id_user = tb_transaksi.id_user', 'left')
        ->where('tb_transaksi.status', strtolower($status))
        ->get()
        ->getResultArray();
}

    public function getTransaksiAktif()
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                            tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                            user.nama_lengkap as nama_petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('user', 'user.id_user = tb_transaksi.id_user', 'left')
                    ->where('tb_transaksi.status', 'masuk')
                    ->findAll();
    }

    public function getLaporan($tanggalAwal, $tanggalAkhir, $status = null)
    {
        $query = $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan, 
                              tb_kendaraan.pemilik, tb_tarif.tarif_per_jam, tb_area_parkir.nama_area,
                              user.nama_lengkap as nama_petugas')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif', 'left')
                    ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area', 'left')
                    ->join('user', 'user.id_user = tb_transaksi.id_user', 'left')
                    ->where('tb_transaksi.waktu_masuk >=', $tanggalAwal)
                    ->where('tb_transaksi.waktu_masuk <=', $tanggalAkhir . ' 23:59:59');
        
        if ($status) {
            $query = $query->where('tb_transaksi.status', $status);
        }
        
        return $query->orderBy('tb_transaksi.waktu_masuk', 'DESC')->findAll();
    }

    public function getSummary($tanggalAwal, $tanggalAkhir, $status = null)
    {
        $query = $this->select('COUNT(*) as total_transaksi, 
                              SUM(CASE WHEN status = "masuk" THEN 1 ELSE 0 END) as transaksi_masuk,
                              SUM(CASE WHEN status = "keluar" THEN 1 ELSE 0 END) as transaksi_keluar,
                              SUM(COALESCE(biaya_total, 0)) as total_pendapatan')
                    ->where('waktu_masuk >=', $tanggalAwal)
                    ->where('waktu_masuk <=', $tanggalAkhir . ' 23:59:59');
        
        if ($status) {
            $query = $query->where('status', $status);
        }
        
        $result = $query->first();
        return [
            'total_transaksi' => $result['total_transaksi'] ?? 0,
            'transaksi_masuk' => $result['transaksi_masuk'] ?? 0,
            'transaksi_keluar' => $result['transaksi_keluar'] ?? 0,
            'total_pendapatan' => $result['total_pendapatan'] ?? 0
        ];
    }

    public function hitungDurasi($waktu_masuk, $waktu_keluar)
    {
        $masuk = new \DateTime($waktu_masuk);
        $keluar = new \DateTime($waktu_keluar);
        $interval = $masuk->diff($keluar);
        return $interval->h + ($interval->days * 24);
    }

    public function hitungBiaya($durasi, $tarif_per_jam)
    {
        return $durasi * $tarif_per_jam;
    }

    public function getTarifById($id)
    {
        return $this->find($id);
    }

    public function getTarifByJenis($jenis)
    {
        return $this->where('jenis_kendaraan', $jenis)->first();
    }

    public function getActiveTransaksiByKendaraan($id_kendaraan)
    {
        return $this->where('id_kendaraan', $id_kendaraan)
                    ->where('status', 'masuk')
                    ->first();
    }

    public function getActiveTransaksiByPlat($plat_nomor)
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor')
                    ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan', 'left')
                    ->where('tb_kendaraan.plat_nomor', $plat_nomor)
                    ->where('tb_transaksi.status', 'masuk')
                    ->first();
    }
}
