<?php

namespace App\Controllers;

use App\Models\M_pengaduan;
use App\Models\M_siswa;
use App\Models\M_form;
use App\Models\M_group_form;
use App\Models\M_guru;

class Laporan extends BaseController
{
    protected $pengaduanModel;
    protected $siswaModel;
    protected $formModel;
    protected $groupFormModel;
    protected $db;

    public function __construct()
    {
        $this->pengaduanModel = new M_pengaduan();
        $this->siswaModel = new M_siswa();
        $this->formModel = new M_form();
        $this->groupFormModel = new M_group_form();
        $this->guruModel = new M_guru();
        $this->db = \Config\Database::connect();
    }

    private function checkPermissions()
    {
        $user_level = session()->get('level');
        
        $can_read = 0;
        $can_create = 0;
        $can_approve = 0;
        
        $form = $this->formModel->where('route', 'laporan')->first();
        if ($form) {
            $perm = $this->groupFormModel
                ->where('id_form', $form['id_form'])
                ->where('id_level', $user_level)
                ->first();
            
            if ($perm) {
                $can_read = $perm['can_read'] ?? 0;
                $can_create = $perm['can_create'] ?? 0;
                $can_approve = $perm['can_approve'] ?? 0;
            }
        }
        
        return [
            'can_read' => $can_read,
            'can_create' => $can_create,
            'can_approve' => $can_approve,
            'has_all' => ($can_read && $can_create && $can_approve)
        ];
    }

    public function index()
    {
        $perms = $this->checkPermissions();
        
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/home')->with('error', 'Anda tidak memiliki hak akses untuk melihat laporan.');
        }

        // Get date range from request
        $tanggal_awal = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        $id_rombel_filter = $this->request->getGet('id_rombel');

        // Set default date range if not provided (last 30 days)
        if (!$tanggal_awal) {
            $tanggal_awal = date('Y-m-d', strtotime('-30 days'));
        }
        if (!$tanggal_akhir) {
            $tanggal_akhir = date('Y-m-d');
        }

        // Get data based on permissions
        $pengaduan = $this->getFilteredPengaduanByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);
        $monthlyStats = $this->getMonthlyStatsByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);
        
        // Get rombel list for filter (only for can_approve users)
        $rombelList = [];
        if ($perms['can_approve'] || $perms['has_all']) {
            $rombelList = $this->getRombelList();
        }

        $data = [
            'pengaduan' => $pengaduan,
            'monthlyStats' => $monthlyStats,
            'totalPengaduan' => count($pengaduan),
            'can_read' => $perms['can_read'],
            'can_create' => $perms['can_create'],
            'can_approve' => $perms['can_approve'],
            'has_all' => $perms['has_all'],
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'id_rombel_filter' => $id_rombel_filter,
            'rombelList' => $rombelList
        ];

        echo view('header');
        echo view('menu');
        echo view('laporan', $data);
        echo view('footer');
    }

    private function getMonthlyStats($tanggal_awal = null, $tanggal_akhir = null)
    {
        $builder = $this->db->table('pengaduan');
        $builder->select('DATE_FORMAT(tanggal, "%Y-%m") as month, COUNT(*) as total');
        
        // Apply date filter if provided
        if ($tanggal_awal) {
            $builder->where('tanggal >=', $tanggal_awal);
        }
        if ($tanggal_akhir) {
            $builder->where('tanggal <=', $tanggal_akhir);
        }
        
        $builder->groupBy('DATE_FORMAT(tanggal, "%Y-%m")');
        $builder->orderBy('month', 'DESC');
        
        $results = $builder->get()->getResultArray();
        
        $monthlyStats = [];
        foreach ($results as $result) {
            $monthlyStats[$result['month']] = $result['total'];
        }
        
        return $monthlyStats;
    }

    private function getRombelList()
    {
        $builder = $this->db->table('rombel');
        $builder->select('rombel.id_rombel, rombel.nama_rombel, kelas.nama_kelas, jurusan.nama_jurusan');
        $builder->join('kelas', 'kelas.id_kelas = rombel.id_kelas', 'left');
        $builder->join('jurusan', 'jurusan.id_jurusan = rombel.id_jurusan', 'left');
        $builder->orderBy('kelas.nama_kelas', 'ASC');
        $builder->orderBy('jurusan.nama_jurusan', 'ASC');
        $builder->orderBy('rombel.nama_rombel', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    private function getFilteredPengaduanByRole($perms, $tanggal_awal = null, $tanggal_akhir = null, $id_rombel_filter = null)
    {
        $query = $this->pengaduanModel->select('pengaduan.*, siswa.nama_siswa, siswa.id_rombel')
            ->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left');
        
        // Apply date filter
        if ($tanggal_awal) {
            $query->where('pengaduan.tanggal >=', $tanggal_awal);
        }
        if ($tanggal_akhir) {
            $query->where('pengaduan.tanggal <=', $tanggal_akhir);
        }

        // Apply role-based filtering
        if ($perms['has_all']) {
            // Full access - can see all data
            if ($id_rombel_filter) {
                $query->where('siswa.id_rombel', $id_rombel_filter);
            }
        } elseif ($perms['can_approve']) {
            // Can approve - can see all students with optional rombel filter
            if ($id_rombel_filter) {
                $query->where('siswa.id_rombel', $id_rombel_filter);
            }
        } elseif ($perms['can_create']) {
            // Can create - only see students from same rombel
            $user_id = session()->get('id_user');
            $guru = $this->guruModel->where('id_user', $user_id)->first();
            
            if ($guru) {
                // Get rombel where this guru is assigned
                $rombel = $this->db->table('rombel')->where('id_guru', $guru->id_guru)->get()->getRow();
                if ($rombel) {
                    $query->where('siswa.id_rombel', $rombel->id_rombel);
                }
            }
        } elseif ($perms['can_read']) {
            // Can read - only see their own data
            $siswa_id = session()->get('id_siswa');
            if ($siswa_id) {
                $query->where('pengaduan.id_pelapor', $siswa_id);
            }
        }
        
        return $query->orderBy('pengaduan.tanggal', 'DESC')->findAll();
    }

    private function getMonthlyStatsByRole($perms, $tanggal_awal = null, $tanggal_akhir = null, $id_rombel_filter = null)
    {
        $builder = $this->db->table('pengaduan');
        $builder->select('DATE_FORMAT(pengaduan.tanggal, "%Y-%m") as month, COUNT(*) as total');
        $builder->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left');
        
        // Apply date filter
        if ($tanggal_awal) {
            $builder->where('pengaduan.tanggal >=', $tanggal_awal);
        }
        if ($tanggal_akhir) {
            $builder->where('pengaduan.tanggal <=', $tanggal_akhir);
        }

        // Apply role-based filtering
        if ($perms['has_all']) {
            // Full access - can see all data
            if ($id_rombel_filter) {
                $builder->where('siswa.id_rombel', $id_rombel_filter);
            }
        } elseif ($perms['can_approve']) {
            // Can approve - can see all students with optional rombel filter
            if ($id_rombel_filter) {
                $builder->where('siswa.id_rombel', $id_rombel_filter);
            }
        } elseif ($perms['can_create']) {
            // Can create - only see students from same rombel
            $user_id = session()->get('id_user');
            $guru = $this->guruModel->where('id_user', $user_id)->first();
            
            if ($guru) {
                // Get rombel where this guru is assigned
                $rombel = $this->db->table('rombel')->where('id_guru', $guru->id_guru)->get()->getRow();
                if ($rombel) {
                    $builder->where('siswa.id_rombel', $rombel->id_rombel);
                }
            }
        } elseif ($perms['can_read']) {
            // Can read - only see their own data
            $siswa_id = session()->get('id_siswa');
            if ($siswa_id) {
                $builder->where('pengaduan.id_pelapor', $siswa_id);
            }
        }
        
        $builder->groupBy('DATE_FORMAT(pengaduan.tanggal, "%Y-%m")');
        $builder->orderBy('month', 'DESC');
        
        $results = $builder->get()->getResultArray();
        
        $monthlyStats = [];
        foreach ($results as $result) {
            $monthlyStats[$result['month']] = $result['total'];
        }
        
        return $monthlyStats;
    }

    public function exportPDF()
    {
        $perms = $this->checkPermissions();
        
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/laporan')->with('error', 'Anda tidak memiliki hak akses untuk export PDF.');
        }

        // Get date range from request
        $tanggal_awal = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        $id_rombel_filter = $this->request->getGet('id_rombel');

        // Set default date range if not provided (last 30 days)
        if (!$tanggal_awal) {
            $tanggal_awal = date('Y-m-d', strtotime('-30 days'));
        }
        if (!$tanggal_akhir) {
            $tanggal_akhir = date('Y-m-d');
        }

        $pengaduan = $this->getFilteredPengaduanByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);
        $monthlyStats = $this->getMonthlyStatsByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);

        $data = [
            'pengaduan' => $pengaduan,
            'monthlyStats' => $monthlyStats,
            'totalPengaduan' => count($pengaduan),
            'exportDate' => date('d-m-Y H:i:s'),
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'id_rombel_filter' => $id_rombel_filter,
            'perms' => $perms
        ];

        // Check if DomPDF is available
        if (class_exists('Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $html = view('laporan_pdf', $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream('Laporan_Pengaduan_' . date('Y-m-d') . '.pdf');
        } else {
            // Fallback to HTML view if DomPDF is not installed
            return view('laporan_pdf', $data);
        }
    }

    public function exportExcel()
    {
        $perms = $this->checkPermissions();
        
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/laporan')->with('error', 'Anda tidak memiliki hak akses untuk export Excel.');
        }

        // Get date range from request
        $tanggal_awal = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        $id_rombel_filter = $this->request->getGet('id_rombel');

        // Set default date range if not provided (last 30 days)
        if (!$tanggal_awal) {
            $tanggal_awal = date('Y-m-d', strtotime('-30 days'));
        }
        if (!$tanggal_akhir) {
            $tanggal_akhir = date('Y-m-d');
        }

        $pengaduan = $this->getFilteredPengaduanByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);
        $monthlyStats = $this->getMonthlyStatsByRole($perms, $tanggal_awal, $tanggal_akhir, $id_rombel_filter);

        // Check if PhpSpreadsheet is available
        if (class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set headers
            $sheet->setCellValue('A1', 'LAPORAN PENGADUAN');
            $sheet->setCellValue('A2', 'Tanggal Export: ' . date('d-m-Y H:i:s'));
            $sheet->setCellValue('A3', 'Periode: ' . date('d-m-Y', strtotime($tanggal_awal)) . ' s/d ' . date('d-m-Y', strtotime($tanggal_akhir)));
            
            // Add rombel filter info if applicable
            if ($id_rombel_filter && ($perms['can_approve'] || $perms['has_all'])) {
                $rombelInfo = $this->getRombelInfo($id_rombel_filter);
                if ($rombelInfo) {
                    $sheet->setCellValue('A4', 'Filter Rombel: ' . $rombelInfo['nama_kelas'] . ' ' . $rombelInfo['nama_jurusan'] . ' ' . $rombelInfo['nama_rombel']);
                    $sheet->setCellValue('A5', 'Total Pengaduan: ' . count($pengaduan));
                    $sheet->setCellValue('A7', '');
                } else {
                    $sheet->setCellValue('A4', 'Total Pengaduan: ' . count($pengaduan));
                    $sheet->setCellValue('A6', '');
                }
            } else {
                $sheet->setCellValue('A4', 'Total Pengaduan: ' . count($pengaduan));
                $sheet->setCellValue('A6', '');
            }

            // Monthly Statistics
            $row_start = ($id_rombel_filter && ($perms['can_approve'] || $perms['has_all'])) ? 8 : 7;
            $sheet->setCellValue('A' . $row_start, 'STATISTIK BULANAN');
            $sheet->setCellValue('A' . ($row_start + 1), 'Bulan');
            $sheet->setCellValue('B' . ($row_start + 1), 'Jumlah Pengaduan');
            
            $row = $row_start + 2;
            foreach ($monthlyStats as $month => $total) {
                $sheet->setCellValue('A' . $row, $month);
                $sheet->setCellValue('B' . $row, $total);
                $row++;
            }

            // Pengaduan Details
            $row += 2;
            $sheet->setCellValue('A' . $row, 'DATA PENGADUAN');
            $row++;
            
            $headers = ['ID', 'Nama Pelapor', 'Judul', 'Lokasi', 'Tanggal', 'Status'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . $row, $header);
                $col++;
            }
            $row++;

            foreach ($pengaduan as $item) {
                $sheet->setCellValue('A' . $row, $item->id_pengaduan);
                $sheet->setCellValue('B' . $row, $item->nama_siswa);
                $sheet->setCellValue('C' . $row, $item->judul);
                $sheet->setCellValue('D' . $row, $item->lokasi);
                $sheet->setCellValue('E' . $row, $item->tanggal);
                $sheet->setCellValue('F' . $row, $item->status);
                $row++;
            }

            // Auto-size columns
            foreach (range('A', 'F') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Laporan_Pengaduan_' . date('Y-m-d') . '.xlsx"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
        } else {
            // Fallback to CSV if PhpSpreadsheet is not installed
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment;filename="Laporan_Pengaduan_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($output, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($output, ['ID', 'Nama Pelapor', 'Judul', 'Lokasi', 'Tanggal', 'Status']);
            
            // Data
            foreach ($pengaduan as $item) {
                fputcsv($output, [
                    $item->id_pengaduan,
                    $item->nama_siswa,
                    $item->judul,
                    $item->lokasi,
                    $item->tanggal,
                    $item->status
                ]);
            }
            
            fclose($output);
            exit;
        }
    }

    private function getRombelInfo($id_rombel)
    {
        $builder = $this->db->table('rombel');
        $builder->select('rombel.id_rombel, rombel.nama_rombel, kelas.nama_kelas, jurusan.nama_jurusan');
        $builder->join('kelas', 'kelas.id_kelas = rombel.id_kelas', 'left');
        $builder->join('jurusan', 'jurusan.id_jurusan = rombel.id_jurusan', 'left');
        $builder->where('rombel.id_rombel', $id_rombel);
        
        return $builder->get()->getRowArray();
    }
}
