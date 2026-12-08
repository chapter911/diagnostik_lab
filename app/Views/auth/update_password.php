<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-key me-2"></i>Form Perubahan Kata Sandi</h5>
            </div>
            <form method="POST" action="<?= base_url('update-password') ?>">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Masukkan kata sandi lama Anda" required autofocus>
                            <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="current_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="new_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Kata sandi baru minimal harus terdiri dari 6 karakter.</div>
                    </div>

                    <div class="mb-2">
                        <label for="confirm_password" class="form-label fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Ulangi kata sandi baru" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="confirm_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
