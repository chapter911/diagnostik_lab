<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Mahasiswa
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isEdit    = ($mode === 'edit');
$actionUrl = $isEdit ? base_url('mahasiswa/update/' . $mhs['id']) : base_url('mahasiswa/store');
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <form method="POST" action="<?= $actionUrl ?>">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nim" class="form-label fw-semibold">Nomor Induk Mahasiswa (NIM) <span class="text-danger">*</span></label>
                            <input type="text" id="nim" name="nim" class="form-control" value="<?= esc(old('nim', $mhs['nim'] ?? '')) ?>" placeholder="Contoh: 2024001" required autofocus>
                            <div class="form-text">NIM digunakan oleh mahasiswa untuk login ke aplikasi.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control" value="<?= esc(old('nama', $mhs['nama'] ?? '')) ?>" placeholder="Contoh: Ahmad Fauzi" required>
                        </div>

                        <div class="col-md-6">
                            <label for="jurusan" class="form-label fw-semibold">Jurusan / Program Studi <span class="text-danger">*</span></label>
                            <input type="text" id="jurusan" name="jurusan" class="form-control" value="<?= esc(old('jurusan', $mhs['jurusan'] ?? '')) ?>" placeholder="Contoh: Teknik Informatika" required>
                        </div>

                        <div class="col-md-6">
                            <label for="angkatan" class="form-label fw-semibold">Tahun Angkatan <span class="text-danger">*</span></label>
                            <input type="text" id="angkatan" name="angkatan" class="form-control" value="<?= esc(old('angkatan', $mhs['angkatan'] ?? '')) ?>" placeholder="Contoh: 2024" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email (Opsional)</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email', $mhs['email'] ?? '')) ?>" placeholder="Contoh: ahmad@kampus.ac.id">
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">
                                Kata Sandi (Password)
                                <?php if (!$isEdit): ?><span class="text-danger">*</span><?php endif; ?>
                            </label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control" placeholder="<?= $isEdit ? 'Biarkan kosong jika tidak ingin mengubah' : 'Minimal 6 karakter' ?>" <?= $isEdit ? '' : 'required minlength="6"' ?>>
                                <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <?php if ($isEdit): ?>
                                <div class="form-text">Isi bidang ini hanya jika ingin mereset password mahasiswa.</div>
                            <?php endif; ?>
                        </div>

                        <?php if ($isEdit): ?>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= !empty($mhs['is_active']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">Akun Aktif (dapat login ke aplikasi)</label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Daftarkan Mahasiswa' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
