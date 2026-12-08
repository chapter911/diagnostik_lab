# Tutorial & Panduan Penggunaan — Laboratorium Peralatan Diagnostik

Aplikasi ini dibangun ulang menggunakan **CodeIgniter 4**, **AdminLTE 4 (Bootstrap 5)** dengan default **Dark Mode + Toggle Light/Dark**, **MySQL**, dan kontrol hak akses dinamis berbasis tabel **`menu_akses`**.

---

## 1. Instalasi & Menjalankan Lokal / Server

1. Pastikan **PHP 7.3+** (termasuk **PHP 7.3.33**, dengan ekstensi `intl`, `mbstring`, `mysqli`, `gd`, `zip`) dan **MySQL** sudah aktif.
2. Instal dependensi: `composer install --no-dev --optimize-autoloader` (sudah terkunci untuk `codeigniter4/framework 4.1.9` & `phpoffice/phpspreadsheet 1.25.2`).
3. Buat database MySQL bernama `diagnostik_ci4` dan sesuaikan konfigurasi di file `.env`.
3. Jalankan migration dan seeder:
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
4. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Buka browser ke `http://localhost:8080`.

---

## 2. Akun Demo Default (Hasil Seeder)

| Role | Identifier (Username / NIM) | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Akses penuh seluruh modul, approval katalog, kelola user, role, & `menu_akses`. |
| **Laboran** | `laboran` | `laboran123` | Lihat dashboard, input & edit katalog (status awal `pending`), kelola kategori, export data. |
| **Mahasiswa** | `2024001` | `mhs123` | Lihat dashboard ringkasan, lihat katalog peralatan yang sudah `approved`, & ubah password. |

---

## 3. Panduan Fitur Utama

### A. Tema Dark / Light Mode & Identitas Logo
- Secara default aplikasi tampil dalam **Dark Mode** dengan logo, favicon SVG (`🔬`), gradasi ikon, dan tipografi (`Outfit` + `Plus Jakarta Sans`) yang disamakan dengan aplikasi sebelumnya.
- Logo tampil di sidebar saat layar lebar (desktop) dan otomatis muncul di top navbar saat sidebar ditutup atau pada layar `< 992px`.
- Klik tombol **Light / Dark** di kanan atas navbar untuk mengganti tema kapan saja. Pilihan tema otomatis tersimpan di browser (`localStorage`).

### B. Dashboard Ringkasan (`/dashboard`)
- Menampilkan kartu statistik: **Total Item Katalog**, **Total Foto Dokumentasi**, **Total Mahasiswa**, dan **Menunggu Approval**.
- Grafik batang distribusi peralatan per **Kategori** dan grafik donat berdasarkan **Kondisi** (`Baik`, `Rusak Ringan`, `Rusak Berat`, `Perawatan`).

### C. Katalog Peralatan (`/katalog`)
1. **Pencarian & Filter**: Cari berdasarkan judul/kode/lokasi/deskripsi serta filter Kategori, Kondisi, dan Status Approval.
2. **Input Item Baru (`/katalog/create`)**:
   - Isi informasi alat dan tarik/pilih **1 hingga 5 foto** (PNG, JPG, JPEG, WEBP, maks 5 MB/foto).
   - Klik **Jadikan Thumbnail** pada salah satu foto untuk menjadikannya gambar sampul utama.
   - Jika akun memiliki izin `approval`, item langsung berstatus **Disetujui**. Jika tidak (misal Laboran), item masuk status **Menunggu Approval**.
3. **Detail & Lightbox (`/katalog/detail/{id}`)**:
   - Klik thumbnail kecil untuk mengganti foto utama, atau klik foto utama / tombol **Perbesar** untuk membuka **Lightbox Modal** (mendukung tombol panah keyboard `←` / `→`).
   - Pengelola dengan izin `approval` dapat menyetujui (**Approve**) atau menolak (**Reject**) item beserta catatan.
4. **Export Excel**: Klik **Export Excel** untuk mengunduh daftar katalog sesuai filter aktif dalam format `.xlsx`.

### D. Master Kategori Alat (`/kategori`)
- Kelola kode, nama, dan deskripsi kategori peralatan melalui modal Tambah/Edit.

### E. Kelola Mahasiswa & Import/Export Excel (`/mahasiswa`)
- **Tambah/Edit/Hapus**: Kelola data mahasiswa (`NIM`, `Nama`, `Jurusan`, `Angkatan`, `Email`, `Password`). Saat edit, kosongkan password jika tidak ingin mereset kata sandi.
- **Import Excel**: Klik **Import Excel** → unduh template `.xlsx` → isi data → unggah kembali. NIM yang sudah terdaftar otomatis dilewati.
- **Export Excel**: Unduh seluruh data mahasiswa ke file `.xlsx`.

### F. Manajemen Pengguna, Role & Hak Akses Menu (`/users`, `/roles`, `/menu-akses`)
- **Kelola Pengguna**: Tambah/edit akun non-mahasiswa (Admin, Laboran, atau role kustom lainnya).
- **Kelola Role**: Tambah role baru (otomatis menginisialisasi baris default pada tabel `menu_akses`).
- **Hak Akses Menu (`/menu-akses`)**: Pilih role, lalu centang izin `View`, `Add`, `Edit`, `Delete`, `Approval`, `Import`, dan `Export` per menu. Perubahan langsung berlaku pada sidebar, tombol aksi, maupun proteksi route backend.
