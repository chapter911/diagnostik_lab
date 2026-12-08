<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<div class="d-flex gap-2 justify-content-sm-end flex-wrap">
    <?php if (has_access('katalog', 'export')): ?>
        <?php
        $qs = http_build_query(array_filter($filters, static function ($v) {
            return $v !== '' && $v !== null && $v !== false;
        }));
        ?>
        <a href="<?= base_url('katalog/export') . ($qs ? '?' . $qs : '') ?>" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    <?php endif; ?>
    <?php if (has_access('katalog', 'add')): ?>
        <a href="<?= base_url('katalog/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Input Item Baru
        </a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Filter & Search Card -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('katalog') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Kata Kunci</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari judul, kode alat, lokasi, atau deskripsi...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoris as $kat): ?>
                        <option value="<?= $kat['id'] ?>" <?= ((string) ($filters['kategori_id'] ?? '') === (string) $kat['id']) ? 'selected' : '' ?>>
                            <?= esc($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Kondisi</label>
                <select name="kondisi" class="form-select form-select-sm">
                    <option value="">Semua Kondisi</option>
                    <?php foreach ($kondisiOptions as $k): ?>
                        <option value="<?= esc($k) ?>" <?= (($filters['kondisi'] ?? '') === $k) ? 'selected' : '' ?>><?= esc($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($canManage): ?>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Status Approval</label>
                    <select name="status_approval" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="approved" <?= (($filters['status_approval'] ?? '') === 'approved') ? 'selected' : '' ?>>Disetujui</option>
                        <option value="pending" <?= (($filters['status_approval'] ?? '') === 'pending') ? 'selected' : '' ?>>Menunggu Approval</option>
                        <option value="rejected" <?= (($filters['status_approval'] ?? '') === 'rejected') ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search me-1"></i> Cari</button>
                <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Catalog Grid -->
<?php if (empty($items)): ?>
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-box-seam display-4 text-body-secondary d-block mb-3"></i>
            <h5 class="fw-bold">Item Katalog Tidak Ditemukan</h5>
            <p class="text-body-secondary mb-3">
                <?php if (!empty($filters['q']) || !empty($filters['kategori_id']) || !empty($filters['kondisi']) || !empty($filters['status_approval'])): ?>
                    Tidak ada item katalog yang sesuai dengan filter pencarian Anda.
                <?php else: ?>
                    Belum ada data peralatan diagnostik pada katalog.
                <?php endif; ?>
            </p>
            <div class="d-flex justify-content-center gap-2">
                <?php if (!empty($filters['q']) || !empty($filters['kategori_id']) || !empty($filters['kondisi']) || !empty($filters['status_approval'])): ?>
                    <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm">Tampilkan Semua Item</a>
                <?php endif; ?>
                <?php if (has_access('katalog', 'add')): ?>
                    <a href="<?= base_url('katalog/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Item Pertama</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($items as $item): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card katalog-card h-100 shadow-sm border">
                    <a href="<?= base_url('katalog/detail/' . $item['id']) ?>" class="katalog-thumb-wrap d-block text-decoration-none">
                        <?php if (!empty($item['thumbnail_url'])): ?>
                            <img src="<?= base_url($item['thumbnail_url']) ?>" alt="<?= esc($item['judul']) ?>">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-body-secondary">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        <?php endif; ?>
                        <span class="katalog-photo-count"><i class="bi bi-camera me-1"></i><?= (int) $item['photo_count'] ?> Foto</span>
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge text-bg-secondary"><?= esc($item['nama_kategori'] ?? 'Umum') ?></span>
                            <?= kondisi_badge($item['kondisi']) ?>
                            <?php if ($canManage): ?>
                                <?= approval_badge($item['status_approval']) ?>
                            <?php endif; ?>
                        </div>
                        <h6 class="fw-bold mb-1">
                            <a href="<?= base_url('katalog/detail/' . $item['id']) ?>" class="text-decoration-none text-reset">
                                <?= esc($item['judul']) ?>
                            </a>
                        </h6>
                        <div class="small text-body-secondary mb-2">
                            <code><?= esc($item['kode_alat']) ?></code>
                            <?php if (!empty($item['lokasi'])): ?>
                                <span class="ms-1">• <i class="bi bi-geo-alt"></i> <?= esc($item['lokasi']) ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="small text-body-secondary katalog-desc-clamp mb-3"><?= esc($item['deskripsi']) ?></p>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-1">
                            <a href="<?= base_url('katalog/detail/' . $item['id']) ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                            <div class="d-flex gap-1">
                                <?php if (has_access('katalog', 'edit')): ?>
                                    <a href="<?= base_url('katalog/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (has_access('katalog', 'delete')): ?>
                                    <form method="POST" action="<?= base_url('katalog/delete/' . $item['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus item katalog <?= esc($item['judul']) ?> beserta seluruh fotonya?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
