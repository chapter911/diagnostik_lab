<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<div class="d-flex gap-2 justify-content-sm-end flex-wrap">
    <?php if (has_access('mahasiswa', 'import')): ?>
        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#importMhsModal">
            <i class="bi bi-upload me-1"></i> Import Excel
        </button>
    <?php endif; ?>
    <?php if (has_access('mahasiswa', 'export')): ?>
        <a href="<?= base_url('mahasiswa/export') ?>" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    <?php endif; ?>
    <?php if (has_access('mahasiswa', 'add')): ?>
        <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Search & Filter -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="<?= base_url('mahasiswa') ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-semibold mb-1">Cari Mahasiswa</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($q) ?>" placeholder="Cari NIM, Nama, Jurusan, atau Email...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Angkatan</label>
                <select name="angkatan" class="form-select form-select-sm">
                    <option value="">Semua Angkatan</option>
                    <?php foreach ($angkatanList as $ang): ?>
                        <option value="<?= esc($ang) ?>" <?= ($angkatan === (string) $ang) ? 'selected' : '' ?>><?= esc($ang) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-body-secondary">
                            <i class="bi bi-mortarboard display-5 d-block mb-2"></i>
                            Tidak ada data mahasiswa ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $i => $m): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code class="fw-semibold text-info"><?= esc($m['nim']) ?></code></td>
                            <td class="fw-semibold"><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['jurusan'] ?: '-') ?></td>
                            <td><span class="badge text-bg-info"><?= esc($m['angkatan'] ?: '-') ?></span></td>
                            <td class="small"><?= esc($m['email'] ?: '-') ?></td>
                            <td>
                                <?= !empty($m['is_active'])
                                    ? '<span class="badge text-bg-success">Aktif</span>'
                                    : '<span class="badge text-bg-secondary">Nonaktif</span>' ?>
                            </td>
                            <td class="text-end">
                                <?php if (has_access('mahasiswa', 'edit')): ?>
                                    <a href="<?= base_url('mahasiswa/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_access('mahasiswa', 'delete')): ?>
                                    <form method="POST" action="<?= base_url('mahasiswa/delete/' . $m['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus akun mahasiswa <?= esc($m['nama']) ?> (NIM: <?= esc($m['nim']) ?>)?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Import Modal -->
<?php if (has_access('mahasiswa', 'import')): ?>
<div class="modal fade" id="importMhsModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= base_url('mahasiswa/import') ?>" enctype="multipart/form-data" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-body-secondary">
                    Unggah file Excel (<code>.xlsx</code>, <code>.xls</code>) atau <code>.csv</code> dengan kolom berurutan:
                    <strong>NIM, Nama, Jurusan, Angkatan, Email, Password</strong>.
                    Jika kolom Password dikosongkan, sandi default adalah <code>mhs123</code>.
                </p>
                <div class="mb-3">
                    <a href="<?= base_url('mahasiswa/template') ?>" class="btn btn-sm btn-outline-info">
                        <i class="bi bi-download me-1"></i> Unduh Template Excel (.xlsx)
                    </a>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Pilih File <span class="text-danger">*</span></label>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i> Mulai Import</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
