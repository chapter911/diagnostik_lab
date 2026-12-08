<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $roleModel = new RoleModel();
        $userModel = new UserModel();

        $mhsRole   = $roleModel->where('slug', 'mahasiswa')->first();
        $mhsRoleId = (int) ($mhsRole['id'] ?? 0);

        $users = $userModel->select('users.*, roles.nama_role, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.role_id !=', $mhsRoleId)
            ->orderBy('users.id', 'DESC')
            ->findAll();

        $roles = $roleModel->where('slug !=', 'mahasiswa')->orderBy('nama_role', 'ASC')->findAll();

        return view('users/index', [
            'title'        => 'Kelola Pengguna',
            'pageTitle'    => 'Kelola Pengguna (Admin & Staf)',
            'pageSubtitle' => 'Manajemen akun administrator, laboran, dan staf non-mahasiswa.',
            'users'        => $users,
            'roles'        => $roles,
        ]);
    }

    public function store()
    {
        $rules = [
            'role_id'  => 'required|integer',
            'username' => 'required|alpha_dash|max_length[100]|is_unique[users.username]',
            'nama'     => 'required|max_length[150]',
            'email'    => 'permit_empty|valid_email|max_length[150]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new UserModel())->insert([
            'role_id'       => (int) $this->request->getPost('role_id'),
            'username'      => trim((string) $this->request->getPost('username')),
            'nama'          => trim((string) $this->request->getPost('nama')),
            'email'         => trim((string) $this->request->getPost('email')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'role_id'  => 'required|integer',
            'username' => "required|alpha_dash|max_length[100]|is_unique[users.username,id,{$id}]",
            'nama'     => 'required|max_length[150]',
            'email'    => 'permit_empty|valid_email|max_length[150]',
            'password' => 'permit_empty|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'role_id'   => (int) $this->request->getPost('role_id'),
            'username'  => trim((string) $this->request->getPost('username')),
            'nama'      => trim((string) $this->request->getPost('nama')),
            'email'     => trim((string) $this->request->getPost('email')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $pwd = (string) $this->request->getPost('password');
        if ($pwd !== '') {
            $data['password_hash'] = password_hash($pwd, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        return redirect()->to('/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) current_user()['id']) {
            return redirect()->to('/users')->with('warning', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna "' . $user['nama'] . '" berhasil dihapus.');
    }
}
