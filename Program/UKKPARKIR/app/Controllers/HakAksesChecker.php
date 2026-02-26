<?php

namespace App\Controllers;

use App\Models\M_hak_akses_user;
use App\Models\M_group_form;

class HakAksesChecker extends BaseController
{
    protected $hak_akses_user;
    protected $group_form;

    public function __construct()
    {
        $this->hak_akses_user = new M_hak_akses_user();
        $this->group_form = new M_group_form();
    }

    /**
     * Check if user has permission for a specific route and action
     */
    public function checkPermission($route, $action = 'can_read')
    {
        $session = session();
        $id_user = $session->get('id_user');
        
        if (!$id_user) {
            return false;
        }

        // Get user level
        $user_level = $this->hak_akses_user->getUserLevel($id_user);
        if (!$user_level) {
            return false;
        }

        // Get form by route
        $form_model = new \App\Models\M_form();
        $form = $form_model->where('route', $route)->first();
        
        if (!$form) {
            return false;
        }

        // Check permission
        $permission = $this->group_form
            ->where('id_form', $form['id_form'])
            ->where('id_level', $user_level['id_level'])
            ->first();

        if (!$permission) {
            return false;
        }

        return $permission[$action] == 1;
    }

    /**
     * Get all accessible menus for current user
     */
    public function getUserMenus()
    {
        $session = session();
        $id_user = $session->get('id_user');
        
        if (!$id_user) {
            return [];
        }

        // Get user level
        $user_level = $this->hak_akses_user->getUserLevel($id_user);
        if (!$user_level) {
            return [];
        }

        // Get all forms with permissions for this level
        $form_model = new \App\Models\M_form();
        $menus = $this->group_form
            ->select('form.*')
            ->join('form', 'form.id_form = group_form.id_form')
            ->where('group_form.id_level', $user_level['id_level'])
            ->where('group_form.can_read', 1)
            ->findAll();

        return $menus;
    }
}
