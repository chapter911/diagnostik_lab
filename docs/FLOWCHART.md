# Flowchart Aplikasi Laboratorium Peralatan Diagnostik (CodeIgniter 4 + AdminLTE 4)

Dokumen ini menggambarkan alur kerja utama aplikasi dan selalu diperbarui setiap kali terjadi perubahan fitur.

## 1. Alur Autentikasi & RBAC (`menu_akses`)

```mermaid
flowchart TD
    A["Pengguna Mengakses Aplikasi (/)"] --> B{"Sudah Login?"}
    B -- Tidak --> C["Redirect ke /login"]
    C --> D["Input Identifier (Username/NIM) & Password"]
    D --> E{"Validasi di Tabel users & is_active=1?"}
    E -- Tidak --> F["Tampilkan Toast Error (Tunggal)"]
    F --> C
    E -- Ya --> G["Simpan Session User & Role"]
    B -- Ya --> H["Akses Route Tujuan"]
    G --> H
    H --> I["PermissionFilter: Cek Tabel menu_akses"]
    I --> J{"Punya Izin (view/add/edit/delete/approval/import/export)?"}
    J -- Tidak --> K["Redirect /dashboard + Toast Error"]
    J -- Ya --> L["Render Halaman AdminLTE 4 & Sidebar Dinamis"]
```

## 2. Alur Input, Edit & Approval Katalog Peralatan

```mermaid
flowchart TD
    A["Buka Menu Katalog (/katalog)"] --> B{"Cek menu_akses.can_add"}
    B -- Ya --> C["Buka Form Input Item (/katalog/create)"]
    C --> D["Isi Kode, Judul, Kategori, Lokasi, Kondisi, Deskripsi"]
    D --> E["Upload 1-5 Foto (PNG/JPG/WEBP) & Pilih Thumbnail"]
    E --> F{"Validasi Input & Jumlah Foto 1..5?"}
    F -- Gagal --> G["Kembali ke Form + Toast Error"]
    F -- Berhasil --> H{"Punya menu_akses.can_approval?"}
    H -- Ya --> I["Simpan Status: approved (Otomatis)"]
    H -- Tidak --> J["Simpan Status: pending (Menunggu Approval)"]
    J --> K["Admin/Reviewer Buka Detail Item"]
    K --> L{"Keputusan Approval"}
    L -- Approve --> M["Status: approved (Tampil untuk Mahasiswa)"]
    L -- Reject --> N["Status: rejected (Hanya Tampil untuk Pengelola)"]
    I --> M
```

## 3. Alur Kelola & Import/Export Mahasiswa

```mermaid
flowchart TD
    A["Buka Menu Mahasiswa (/mahasiswa)"] --> B["Pilih Aksi"]
    B --> C["Tambah/Edit/Hapus (cek can_add/can_edit/can_delete)"]
    B --> D["Export Excel .xlsx (cek can_export)"]
    B --> E["Import Excel/CSV (cek can_import)"]
    E --> F["Unduh Template .xlsx (/mahasiswa/template)"]
    F --> G["Upload File Excel/CSV (/mahasiswa/import)"]
    G --> H["Loop Baris: Cek Duplikasi NIM"]
    H --> I{"NIM Sudah Ada?"}
    I -- Ya --> J["Lewati Baris (Skip)"]
    I -- Tidak --> K["Insert ke Tabel users (role: mahasiswa)"]
    J --> L["Tampilkan Ringkasan Import via Toast"]
    K --> L
```
