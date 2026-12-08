<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (is_logged_in()) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Masuk',
        ]);
    }

    public function attemptLogin()
    {
        $identifier = trim((string) $this->request->getPost('identifier'));
        $password   = (string) $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/NIM dan kata sandi wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByIdentifier($identifier);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/NIM atau kata sandi salah.');
        }

        if (empty($user['is_active'])) {
            return redirect()->back()->withInput()->with('warning', 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.');
        }

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->set([
            'is_logged_in' => true,
            'user_id'      => (int) $user['id'],
            'role_id'      => (int) $user['role_id'],
            'role_slug'    => $user['role_slug'],
            'role_name'    => $user['nama_role'],
            'identifier'   => $user['username'] ?: $user['nim'],
            'nama'         => $user['nama'],
            'email'        => $user['email'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('info', 'Anda telah keluar dari aplikasi.');
    }

    public function updatePassword()
    {
        return view('auth/update_password', [
            'title'        => 'Ubah Password',
            'pageTitle'    => 'Ubah Password',
            'pageSubtitle' => 'Perbarui kata sandi akun ' . (current_user()['nama'] ?? '') . ' (' . (current_user()['identifier'] ?? '') . ').',
        ]);
    }

    public function processUpdatePassword()
    {
        $currentPassword = (string) $this->request->getPost('current_password');
        $newPassword     = (string) $this->request->getPost('new_password');
        $confirmPassword = (string) $this->request->getPost('confirm_password');

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Kata sandi baru minimal terdiri dari 6 karakter.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find(current_user()['id']);

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $userModel->update($user['id'], [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/update-password')->with('success', 'Password berhasil diperbarui.');
    }
}
