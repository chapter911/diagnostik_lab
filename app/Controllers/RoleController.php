<?php

namespace App\Controllers;

use App\Models\MenuAksesModel;
use App\Models\MenuModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class RoleController extends BaseController
{
    public function index()
    {
        $db    = \Config\Database::connect();
        $roles = $db->table('roles')
            ->select('roles.*, COUNT(users.id) as jumlah_user')
            ->join('users', 'users.role_id = roles.id', 'left')
            ->groupBy('roles.id')
            ->orderBy('roles.id', 'ASC')
            ->get()
            ->getResultArray();

        return view('roles/index', [
            'title'        => 'Kelola Role',
            'pageTitle'    => 'Manajemen Role Pengguna',
            'pageSubtitle' => 'Atur peran pengguna yang terhubung ke tabel hak akses menu_akses.',
            'roles'        => $roles,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_role' => 'required|max_length[100]',
            'slug'      => 'required|alpha_dash|max_length[50]|is_unique[roles.slug]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roleModel = new RoleModel();
        $roleId    = $roleModel->insert([
            'nama_role' => trim((string) $this->request->getPost('nama_role')),
            'slug'      => strtolower(trim((string) $this->request->getPost('slug'))),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'is_active' => 1,
        ]);

        // Inisialisasi baris default di menu_akses untuk role baru
        $menus      = (new MenuModel())->findAll();
        $aksesModel = new MenuAksesModel();
        foreach ($menus as $menu) {
            $aksesModel->insert([
                'role_id'      => $roleId,
                'menu_id'      => $menu['id'],
                'can_view'     => $menu['slug'] === 'dashboard' ? 1 : 0,
                'can_add'      => 0,
                'can_edit'     => 0,
                'can_delete'   => 0,
                'can_approval' => 0,
                'can_import'   => 0,
                'can_export'   => 0,
            ]);
        }

        return redirect()->to('/roles')->with('success', 'Role baru berhasil dibuat. Silakan atur hak aksesnya di menu Hak Akses Menu.');
    }

    public function update(int $id)
    {
        $roleModel = new RoleModel();
        $role      = $roleModel->find($id);
        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role tidak ditemukan.');
        }

        $rules = [
            'nama_role' => 'required|max_length[100]',
            'slug'      => "required|alpha_dash|max_length[50]|is_unique[roles.slug,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roleModel->update($id, [
            'nama_role' => trim((string) $this->request->getPost('nama_role')),
            'slug'      => strtolower(trim((string) $this->request->getPost('slug'))),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/roles')->with('success', 'Role berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $roleModel = new RoleModel();
        $role      = $roleModel->find($id);
        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role tidak ditemukan.');
        }

        if (in_array($role['slug'], ['admin', 'mahasiswa'], true)) {
            return redirect()->to('/roles')->with('warning', 'Role sistem (' . $role['nama_role'] . ') tidak dapat dihapus.');
        }

        $usedCount = (new UserModel())->where('role_id', $id)->countAllResults();
        if ($usedCount > 0) {
            return redirect()->to('/roles')->with('warning', 'Role masih digunakan oleh ' . $usedCount . ' pengguna.');
        }

        $roleModel->delete($id);

        return redirect()->to('/roles')->with('success', 'Role "' . $role['nama_role'] . '" berhasil dihapus.');
    }
}
