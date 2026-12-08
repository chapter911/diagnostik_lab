<?php

namespace App\Controllers;

use App\Models\MenuAksesModel;
use App\Models\MenuModel;
use App\Models\RoleModel;

class MenuAksesController extends BaseController
{
    public function index()
    {
        $roleModel  = new RoleModel();
        $menuModel  = new MenuModel();
        $aksesModel = new MenuAksesModel();

        $roles          = $roleModel->orderBy('id', 'ASC')->findAll();
        $selectedRoleId = (int) ($this->request->getGet('role_id') ?: ($roles[0]['id'] ?? 0));
        $menus          = $menuModel->orderBy('urutan', 'ASC')->findAll();

        $existing = $aksesModel->where('role_id', $selectedRoleId)->findAll();
        $map      = [];
        foreach ($existing as $row) {
            $map[(int) $row['menu_id']] = $row;
        }

        return view('menu_akses/index', [
            'title'          => 'Hak Akses Menu',
            'pageTitle'      => 'Matriks Hak Akses (menu_akses)',
            'pageSubtitle'   => 'Atur izin view, add, edit, delete, approval, import, dan export per role.',
            'roles'          => $roles,
            'selectedRoleId' => $selectedRoleId,
            'menus'          => $menus,
            'aksesMap'       => $map,
        ]);
    }

    public function save()
    {
        $roleId = (int) $this->request->getPost('role_id');
        if ($roleId <= 0) {
            return redirect()->to('/menu-akses')->with('error', 'Role tidak valid.');
        }

        $menus      = (new MenuModel())->findAll();
        $aksesModel = new MenuAksesModel();
        $permsInput = $this->request->getPost('perms') ?? [];

        foreach ($menus as $menu) {
            $menuId = (int) $menu['id'];
            $p      = $permsInput[$menuId] ?? [];

            $payload = [
                'role_id'      => $roleId,
                'menu_id'      => $menuId,
                'can_view'     => !empty($p['view']) ? 1 : 0,
                'can_add'      => !empty($p['add']) ? 1 : 0,
                'can_edit'     => !empty($p['edit']) ? 1 : 0,
                'can_delete'   => !empty($p['delete']) ? 1 : 0,
                'can_approval' => !empty($p['approval']) ? 1 : 0,
                'can_import'   => !empty($p['import']) ? 1 : 0,
                'can_export'   => !empty($p['export']) ? 1 : 0,
            ];

            $existing = $aksesModel->where('role_id', $roleId)->where('menu_id', $menuId)->first();
            if ($existing) {
                $aksesModel->update($existing['id'], $payload);
            } else {
                $aksesModel->insert($payload);
            }
        }

        return redirect()->to('/menu-akses?role_id=' . $roleId)->with('success', 'Konfigurasi hak akses menu_akses berhasil disimpan.');
    }
}
