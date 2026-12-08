# diagnostik_lab

Aplikasi **Laboratorium Peralatan Diagnostik** berbasis **CodeIgniter 4.1.9** (kompatibel **PHP 7.3+**) dan **AdminLTE 4 (Bootstrap 5)** dengan tema default **Dark Mode + Toggle Light/Dark**, **MySQL**, serta manajemen hak akses dinamis berbasis tabel **`menu_akses`**.

## Fitur Utama
- **Autentikasi Terpadu**: Login menggunakan Username (Administrator) atau NIM (Mahasiswa) + Ubah Password.
- **Dashboard Ringkasan**: KPI inventaris, grafik distribusi kategori & kondisi alat (Chart.js), serta daftar item terbaru.
- **Katalog Peralatan**: Grid katalog, pencarian & filter (Kategori, Kondisi, Status Approval), CRUD multi-foto (1–5 foto + pilih thumbnail), galeri detail & **Lightbox Modal**, alur **Approval/Reject**, dan **Export Excel (`.xlsx`)**.
- **Master Kategori Alat**: CRUD kategori peralatan laboratorium.
- **Kelola Mahasiswa**: CRUD akun mahasiswa, pencarian & filter angkatan, **Import Excel/CSV** (beserta template `.xlsx`), dan **Export Excel (`.xlsx`)**.
- **Manajemen Pengguna, Role & Hak Akses (`menu_akses`)**: Kontrol penuh izin `view`, `add`, `edit`, `delete`, `approval`, `import`, dan `export` per role.

## Instalasi Singkat
```bash
composer install
cp env .env   # sesuaikan koneksi database MySQL (diagnostik_ci4)
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

## Dokumentasi
- Flowchart sistem: [`docs/FLOWCHART.md`](docs/FLOWCHART.md)
- Tutorial & panduan penggunaan: [`docs/TUTORIAL.md`](docs/TUTORIAL.md)
