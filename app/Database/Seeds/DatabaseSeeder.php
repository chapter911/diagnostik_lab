<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Roles
        $rolesData = [
            [
                'nama_role'  => 'Administrator',
                'slug'       => 'admin',
                'deskripsi'  => 'Akses penuh ke seluruh modul, manajemen pengguna, approval, dan konfigurasi menu_akses.',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_role'  => 'Mahasiswa',
                'slug'       => 'mahasiswa',
                'deskripsi'  => 'Akses melihat dashboard ringkasan dan katalog peralatan diagnostik yang sudah disetujui.',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $roleIds = [];
        foreach ($rolesData as $role) {
            $existing = $this->db->table('roles')->where('slug', $role['slug'])->get()->getRowArray();
            if (!$existing) {
                $this->db->table('roles')->insert($role);
                $roleIds[$role['slug']] = (int) $this->db->insertID();
            } else {
                $roleIds[$role['slug']] = (int) $existing['id'];
            }
        }

        // 2. Seed Menus
        $menusData = [
            ['nama_menu' => 'Dashboard', 'slug' => 'dashboard', 'url' => 'dashboard', 'icon' => 'bi bi-speedometer2', 'urutan' => 1],
            ['nama_menu' => 'Katalog Peralatan', 'slug' => 'katalog', 'url' => 'katalog', 'icon' => 'bi bi-grid-3x3-gap-fill', 'urutan' => 2],
            ['nama_menu' => 'Kelola Mahasiswa', 'slug' => 'mahasiswa', 'url' => 'mahasiswa', 'icon' => 'bi bi-mortarboard-fill', 'urutan' => 3],
            ['nama_menu' => 'Kelola Pengguna', 'slug' => 'users', 'url' => 'users', 'icon' => 'bi bi-people-fill', 'urutan' => 4],
            ['nama_menu' => 'Kelola Role', 'slug' => 'roles', 'url' => 'roles', 'icon' => 'bi bi-shield-lock-fill', 'urutan' => 5],
            ['nama_menu' => 'Hak Akses Menu', 'slug' => 'menu_akses', 'url' => 'menu-akses', 'icon' => 'bi bi-key-fill', 'urutan' => 6],
        ];

        $menuIds = [];
        foreach ($menusData as $menu) {
            $existing = $this->db->table('menus')->where('slug', $menu['slug'])->get()->getRowArray();
            if (!$existing) {
                $menu['is_active']  = 1;
                $menu['created_at'] = $now;
                $menu['updated_at'] = $now;
                $this->db->table('menus')->insert($menu);
                $menuIds[$menu['slug']] = (int) $this->db->insertID();
            } else {
                $menuIds[$menu['slug']] = (int) $existing['id'];
            }
        }

        // 3. Seed Menu Akses Matrix
        // [view, add, edit, delete, approval, import, export]
        $accessMatrix = [
            'admin' => [
                'dashboard'  => [1, 0, 0, 0, 0, 0, 0],
                'katalog'    => [1, 1, 1, 1, 1, 1, 1],
                'mahasiswa'  => [1, 1, 1, 1, 0, 1, 1],
                'users'      => [1, 1, 1, 1, 0, 0, 0],
                'roles'      => [1, 1, 1, 1, 0, 0, 0],
                'menu_akses' => [1, 1, 1, 1, 0, 0, 0],
            ],
            'mahasiswa' => [
                'dashboard'  => [1, 0, 0, 0, 0, 0, 0],
                'katalog'    => [1, 0, 0, 0, 0, 0, 0],
                'mahasiswa'  => [0, 0, 0, 0, 0, 0, 0],
                'users'      => [0, 0, 0, 0, 0, 0, 0],
                'roles'      => [0, 0, 0, 0, 0, 0, 0],
                'menu_akses' => [0, 0, 0, 0, 0, 0, 0],
            ],
        ];

        foreach ($accessMatrix as $roleSlug => $menus) {
            $roleId = $roleIds[$roleSlug];
            foreach ($menus as $menuSlug => $perms) {
                $menuId   = $menuIds[$menuSlug];
                $existing = $this->db->table('menu_akses')
                    ->where('role_id', $roleId)
                    ->where('menu_id', $menuId)
                    ->get()->getRowArray();

                $payload = [
                    'role_id'      => $roleId,
                    'menu_id'      => $menuId,
                    'can_view'     => $perms[0],
                    'can_add'      => $perms[1],
                    'can_edit'     => $perms[2],
                    'can_delete'   => $perms[3],
                    'can_approval' => $perms[4],
                    'can_import'   => $perms[5],
                    'can_export'   => $perms[6],
                    'updated_at'   => $now,
                ];

                if (!$existing) {
                    $payload['created_at'] = $now;
                    $this->db->table('menu_akses')->insert($payload);
                }
            }
        }

        // 4. Seed Users (Administrator & Mahasiswa)
        $usersData = [
            [
                'role_id'       => $roleIds['admin'],
                'username'      => 'admin',
                'nim'           => null,
                'nama'          => 'Administrator Sistem',
                'email'         => 'admin@diagnostik.lab',
                'jurusan'       => null,
                'angkatan'      => null,
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'role_id'       => $roleIds['mahasiswa'],
                'username'      => null,
                'nim'           => '2024001',
                'nama'          => 'Ahmad Fauzi',
                'email'         => 'ahmad.fauzi@kampus.ac.id',
                'jurusan'       => 'Teknik Informatika',
                'angkatan'      => '2024',
                'password_hash' => password_hash('mhs123', PASSWORD_DEFAULT),
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'role_id'       => $roleIds['mahasiswa'],
                'username'      => null,
                'nim'           => '2024002',
                'nama'          => 'Siti Rahmawati',
                'email'         => 'siti.rahma@kampus.ac.id',
                'jurusan'       => 'Teknik Elektromedik',
                'angkatan'      => '2024',
                'password_hash' => password_hash('mhs123', PASSWORD_DEFAULT),
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $adminUserId = null;
        foreach ($usersData as $u) {
            $builder = $this->db->table('users');
            if ($u['username'] !== null) {
                $existing = $builder->where('username', $u['username'])->get()->getRowArray();
            } else {
                $existing = $builder->where('nim', $u['nim'])->get()->getRowArray();
            }

            if (!$existing) {
                $this->db->table('users')->insert($u);
                $id = (int) $this->db->insertID();
            } else {
                $id = (int) $existing['id'];
            }

            if ($u['username'] === 'admin') {
                $adminUserId = $id;
            }
        }

        // 5. Seed Sample Katalog & Placeholder Photos
        $sampleKatalog = [
            [
                'judul'           => 'Elektrokardiograf (EKG) 12-Lead Digital',
                'deskripsi'       => "Alat perekam aktivitas listrik jantung 12-lead dengan layar warna 7 inci dan thermal printer terintegrasi.\n\nSpesifikasi:\n- 12-lead simultaneous acquisition\n- Layar LCD 7\" TFT resolusi tinggi\n- Baterai lithium tahan hingga 4 jam operasional\n- Lokasi: Ruang Lab Diagnostik A-101",
                'status_approval' => 'approved',
                'approved_by'     => $adminUserId,
                'approved_at'     => $now,
                'created_by'      => $adminUserId,
                'photos'          => [
                    ['file' => 'sample_ekg_1.png', 'label' => 'EKG 12-Lead - Tampak Depan', 'bg' => [30, 58, 138]],
                    ['file' => 'sample_ekg_2.png', 'label' => 'EKG 12-Lead - Panel & Kabel Lead', 'bg' => [15, 118, 110]],
                ],
            ],
            [
                'judul'           => 'Mikroskop Binokuler LED Olympus CX23',
                'deskripsi'       => "Mikroskop binokuler ergonomis untuk praktikum hematologi dan mikrobiologi diagnostik.\n\nSpesifikasi:\n- Lensa objektif 4x, 10x, 40x, 100x (oil immersion)\n- Pencahayaan LED hemat daya dengan pengaturan intensitas\n- Lokasi: Ruang Lab Optik B-204",
                'status_approval' => 'approved',
                'approved_by'     => $adminUserId,
                'approved_at'     => $now,
                'created_by'      => $adminUserId,
                'photos'          => [
                    ['file' => 'sample_mikroskop_1.png', 'label' => 'Mikroskop CX23 - Unit Utama', 'bg' => [67, 56, 202]],
                    ['file' => 'sample_mikroskop_2.png', 'label' => 'Mikroskop CX23 - Lensa Objektif', 'bg' => [88, 28, 135]],
                ],
            ],
            [
                'judul'           => 'Digital Storage Oscilloscope 100MHz 4-Channel',
                'deskripsi'       => "Osiloskop digital 4 kanal untuk analisis sinyal biomedis dan kalibrasi sensor diagnostik.\n\nSpesifikasi:\n- Bandwidth 100MHz, Sample Rate 1 GSa/s\n- Memory depth 24 Mpts\n- Lokasi: Ruang Kalibrasi C-102",
                'status_approval' => 'pending',
                'approved_by'     => null,
                'approved_at'     => null,
                'created_by'      => $adminUserId,
                'photos'          => [
                    ['file' => 'sample_osc_1.png', 'label' => 'Oscilloscope 100MHz - Panel Kontrol', 'bg' => [180, 83, 9]],
                ],
            ],
        ];

        $uploadDir = FCPATH . 'uploads/katalog';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        foreach ($sampleKatalog as $item) {
            $existing = $this->db->table('katalog')->where('judul', $item['judul'])->get()->getRowArray();
            if ($existing) {
                continue;
            }

            $photos = $item['photos'];
            unset($item['photos']);
            $item['created_at'] = $now;
            $item['updated_at'] = $now;

            $this->db->table('katalog')->insert($item);
            $katalogId = (int) $this->db->insertID();

            foreach ($photos as $idx => $p) {
                $fullPath = $uploadDir . '/' . $p['file'];
                $this->generatePlaceholderImage($fullPath, $p['label'], $item['judul'], $p['bg']);

                $this->db->table('katalog_foto')->insert([
                    'katalog_id'   => $katalogId,
                    'file_path'    => 'uploads/katalog/' . $p['file'],
                    'is_thumbnail' => $idx === 0 ? 1 : 0,
                    'sort_order'   => $idx + 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
    }

    private function generatePlaceholderImage(string $path, string $title, string $code, array $rgb): void
    {
        if (file_exists($path) || !function_exists('imagecreatetruecolor')) {
            return;
        }

        $w   = 800;
        $h   = 520;
        $img = imagecreatetruecolor($w, $h);

        $bg     = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $accent = imagecolorallocate($img, min(255, $rgb[0] + 35), min(255, $rgb[1] + 35), min(255, $rgb[2] + 45));
        $white  = imagecolorallocate($img, 248, 250, 252);
        $muted  = imagecolorallocate($img, 203, 213, 225);

        imagefilledrectangle($img, 0, 0, $w, $h, $bg);
        imagefilledrectangle($img, 36, 36, $w - 36, $h - 36, $accent);
        imagerectangle($img, 36, 36, $w - 36, $h - 36, $muted);

        imagestring($img, 5, 64, 190, 'LABORATORIUM PERALATAN DIAGNOSTIK', $muted);
        imagestring($img, 5, 64, 230, $title, $white);
        imagestring($img, 4, 64, 270, 'Kode Aset: ' . $code, $muted);

        imagepng($img, $path);
        imagedestroy($img);
    }
}
