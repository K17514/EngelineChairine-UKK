<?php

namespace App\Helpers;

use App\Models\M_log;

class LogHelper
{
    /**
     * Log user activity
     * 
     * @param int $userId User ID performing the action
     * @param string $activity Description of what happened
     * @return bool Success status
     */
    public static function logActivity($userId, $activity)
    {
        try {
            $logModel = new M_log();
            
            $data = [
                'id_user' => $userId,
                'what_happen' => $activity,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
            ];
            
            return $logModel->insert($data);
        } catch (\Exception $e) {
            // Log error but don't break the application
            log_message('error', 'Failed to log activity: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get recent activities for a user with pagination
     * 
     * @param int $userId User ID
     * @param int $page Current page number
     * @param int $perPage Number of records per page
     * @return array
     */
    public static function getUserActivities($userId, $page = 1, $perPage = 25)
    {
        try {
            $logModel = new M_log();
            
            $offset = ($page - 1) * $perPage;
            
            $data = $logModel
                ->where('id_user', $userId)
                ->orderBy('happens_at', 'DESC')
                ->get($perPage, $offset)
                ->getResult();
            
            $total = $logModel
                ->where('id_user', $userId)
                ->countAllResults();
            
            return [
                'data' => $data,
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage)
            ];
        } catch (\Exception $e) {
            log_message('error', 'Failed to get user activities: ' . $e->getMessage());
            return [
                'data' => [],
                'total' => 0,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => 0
            ];
        }
    }
    
    /**
     * Get all recent activities with pagination
     * 
     * @param int $page Current page number
     * @param int $perPage Number of records per page
     * @return array
     */
    public static function getAllActivities($page = 1, $perPage = 25)
    {
        try {
            $logModel = new M_log();
            
            $offset = ($page - 1) * $perPage;
            
            $data = $logModel
                ->select('log_activity.*, user.username, level.nama_level')
                ->join('user', 'user.id_user = log_activity.id_user')
                ->join('level', 'level.id_level = user.level')
                ->orderBy('log_activity.happens_at', 'DESC')
                ->get($perPage, $offset)
                ->getResult();
            
            $total = $logModel
                ->select('log_activity.*, user.username, level.nama_level')
                ->join('user', 'user.id_user = log_activity.id_user')
                ->join('level', 'level.id_level = user.level')
                ->countAllResults();
            
            return [
                'data' => $data,
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage)
            ];
        } catch (\Exception $e) {
            log_message('error', 'Failed to get all activities: ' . $e->getMessage());
            return [
                'data' => [],
                'total' => 0,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => 0
            ];
        }
    }
}
