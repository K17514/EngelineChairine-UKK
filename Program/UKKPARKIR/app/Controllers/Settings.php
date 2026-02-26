<?php

namespace App\Controllers;

use App\Models\M_web_detail;

class Settings extends BaseController
{
    protected $M_web_detail;

    public function __construct()
    {
        $this->M_web_detail = new M_web_detail();
    }

    public function index()
    {
        // Get current web settings
        $webDetail = $this->M_web_detail->getWebDetail();
        
        // Add display version of autentikasi (empty for security)
        if ($webDetail) {
            $webDetail['autentikasi_display'] = ''; // Don't display current password
        }
        
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();

        $data['child'] = $webDetail;
        
        echo view('header',$webData);
        echo view('menu');
        return view('settings', $data);
        echo view('footer');
    }

    public function update_setting()
    {
        $id_detail = $this->request->getPost('id_detail');
        $title = $this->request->getPost('fullName');

        
        // Get current data first
        $currentData = $this->M_web_detail->find($id_detail);
        
        if (!$currentData) {
            session()->setFlashdata('error', 'Web settings not found');
            return redirect()->back()->withInput();
        }
        
        $data = [
            'title' => $title
        ];
        
        // Handle logo upload
        $logo = $this->request->getFile('profile_image');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $newName = $logo->getRandomName();
            $logo->move(ROOTPATH . 'public/images/', $newName);
            $data['logo'] = $newName;
        } else {
            // Keep existing logo
            $data['logo'] = $currentData['logo'];
        }
        
        
        if ($this->M_web_detail->update($id_detail, $data)) {
            session()->setFlashdata('successprofil', 'Web settings updated successfully!');
            return redirect()->to('/settings');
        } else {
            session()->setFlashdata('error', 'Failed to update web settings');
            return redirect()->back()->withInput();
        }
    }

    public function backup_database()
    {
        // Check if user is logged in
        if (!session()->get('id_user')) {
            return redirect()->to('/login');
        }
        
        try {
            $db = \Config\Database::connect();
            $dbname = $db->database;
            
            // Get all tables
            $tables = $db->query("SHOW TABLES")->getResultArray();
            $sql_content = "-- Database Backup: " . $dbname . "\n";
            $sql_content .= "-- Generated on: " . date('Y-m-d H:i:s') . "\n\n";
            
            foreach ($tables as $table) {
                $table_name = array_values($table)[0];
                $sql_content .= "-- Table structure for `{$table_name}`\n";
                $sql_content .= $db->query("SHOW CREATE TABLE `{$table_name}`")->getRow()->{'Create Table'} . ";\n\n";
                
                // Get table data
                $data = $db->query("SELECT * FROM `{$table_name}`")->getResultArray();
                if (!empty($data)) {
                    $sql_content .= "-- Data for table `{$table_name}`\n";
                    $sql_content .= "INSERT INTO `{$table_name}` VALUES\n";
                    
                    foreach ($data as $row) {
                        $values = array_map(function($value) use ($db) {
                            if ($value === null) return 'NULL';
                            if (is_string($value)) return "'" . $db->escape($value) . "'";
                            return $value;
                        }, $row);
                        $sql_content .= "(" . implode(', ', $values) . "),\n";
                    }
                    $sql_content = rtrim($sql_content, ",\n") . ";\n\n";
                }
            }
            
            $this->response->setHeader('Content-Type', 'application/octet-stream');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="database_backup_' . date('Y-m-d_H-i-s') . '.sql"');
            return $this->response->setBody($sql_content);
            
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Database backup failed: ' . $e->getMessage());
            return redirect()->to('/settings');
        }
    }

    public function import_database()
    {
        // Check if user is logged in
        if (!session()->get('id_user')) {
            return redirect()->to('/login');
        }
        
        $file = $this->request->getFile('database_file');
        
        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'Invalid file uploaded');
            return redirect()->to('/settings');
        }
        
        $sql_content = file_get_contents($file->getTempName());
        
        try {
            $db = \Config\Database::connect();
            
            // Split SQL file into individual statements
            $statements = array_filter(array_map('trim', explode(';', $sql_content)));
            
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $db->query($statement);
                }
            }
            
            session()->setFlashdata('successprofil', 'Database imported successfully!');
            return redirect()->to('/settings');
            
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Database import failed: ' . $e->getMessage());
            return redirect()->to('/settings');
        }
    }
}
