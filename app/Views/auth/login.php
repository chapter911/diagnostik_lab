<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="card shadow-lg border-0" style="max-width: 440px; width: 100%; border-radius: 1rem;">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <div class="login-brand-badge mx-auto mb-3">🔬</div>
            <h3 class="fw-bold mb-1" style="font-family: var(--font-heading);">Selamat Datang</h3>
            <p class="text-body-secondary small mb-0">Masuk menggunakan Username (Administrator) atau NIM (Mahasiswa)</p>
        </div>

        <form method="POST" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="identifier" class="form-label fw-semibold">Username / NIM</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" id="identifier" name="identifier" class="form-control" value="<?= esc(old('identifier')) ?>" placeholder="Contoh: admin atau 2024001" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="password" title="Lihat Password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Aplikasi
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
