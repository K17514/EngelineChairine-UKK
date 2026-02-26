<?php

namespace App\Controllers;

use App\Helpers\LogHelper;
use App\Models\M_web_detail;

class LogActivity extends BaseController
{
    protected $M_web_detail;
    
    public function __construct()
    {
        $this->M_web_detail = new M_web_detail();
    }
    
    public function index()
    {
        $webData['webDetail'] = $this->M_web_detail->getWebDetail();
        $page = $this->request->getGet('page') ?? 1;
        $perPage = $this->request->getGet('per_page') ?? 25;
        
        $logs = LogHelper::getAllActivities($page, $perPage);
        
        $data['logs'] = $logs['data'];
        $data['pagination'] = [
            'total' => $logs['total'],
            'per_page' => $logs['per_page'],
            'current_page' => $logs['current_page'],
            'last_page' => $logs['last_page']
        ];

        echo view('header', $webData);
        echo view('menu');
        echo view('log_activity', $data);
        echo view('footer');
    }

    public function userLogs($userId = null)
    {
        // If no userId provided, show current user's logs
        if (!$userId) {
            $userId = session()->get('id_user');
        }

        // Only allow users to see their own logs unless they're admin
        if (session()->get('level') != 1 && $userId != session()->get('id_user')) {
            return redirect()->to('/home')->with('error', 'Access denied.');
        }

        $page = $this->request->getGet('page') ?? 1;
        $perPage = $this->request->getGet('per_page') ?? 25;
        
        $logs = LogHelper::getUserActivities($userId, $page, $perPage);
        
        $data['logs'] = $logs['data'];
        $data['userId'] = $userId;
        $data['pagination'] = [
            'total' => $logs['total'],
            'per_page' => $logs['per_page'],
            'current_page' => $logs['current_page'],
            'last_page' => $logs['last_page']
        ];

        echo view('header');
        echo view('menu');
        echo view('user_logs', $data);
        echo view('footer');
    }
}
