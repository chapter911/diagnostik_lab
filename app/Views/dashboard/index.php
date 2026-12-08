<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<?php if (has_access('katalog', 'add')): ?>
    <a href="<?= base_url('katalog/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Input Item Katalog
    </a>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- KPI Info Boxes -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-grid-3x3-gap-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Item Katalog</span>
                <span class="info-box-number fs-4"><?= number_format($totalKatalog) ?></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-images"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Foto Dokumentasi</span>
                <span class="info-box-number fs-4"><?= number_format($totalFoto) ?></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-mortarboard-fill"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Mahasiswa</span>
                <span class="info-box-number fs-4"><?= number_format($totalMhs) ?></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-hourglass-split"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Menunggu Approval</span>
                <span class="info-box-number fs-4"><?= number_format($totalPending) ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-bar-chart-fill me-2"></i>Distribusi Peralatan per Kategori</h5>
            </div>
            <div class="card-body">
                <canvas id="kategoriChart" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Ringkasan Kondisi Peralatan</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="max-width: 280px; width: 100%;">
                    <canvas id="kondisiChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Catalog Items -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Item Katalog Terbaru</h5>
        <a href="<?= base_url('katalog') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="card-body">
        <?php if (empty($recentItems)): ?>
            <div class="text-center py-5 text-body-secondary">
                <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                Belum ada item katalog yang tersedia.
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($recentItems as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card katalog-card h-100 border">
                            <div class="katalog-thumb-wrap">
                                <?php if (!empty($item['thumbnail_url'])): ?>
                                    <img src="<?= base_url($item['thumbnail_url']) ?>" alt="<?= esc($item['judul']) ?>">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-body-secondary">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="katalog-photo-count"><i class="bi bi-camera me-1"></i><?= (int) $item['photo_count'] ?> Foto</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-1 flex-wrap">
                                    <span class="badge text-bg-secondary"><?= esc($item['nama_kategori'] ?? 'Umum') ?></span>
                                    <?= kondisi_badge($item['kondisi']) ?>
                                </div>
                                <h6 class="fw-bold mb-1"><?= esc($item['judul']) ?></h6>
                                <p class="small text-body-secondary katalog-desc-clamp mb-3"><?= esc($item['deskripsi']) ?></p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <small class="text-body-secondary"><code><?= esc($item['kode_alat']) ?></code></small>
                                    <a href="<?= base_url('katalog/detail/' . $item['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const kategoriLabels = <?= json_encode(array_column($kategoriStats, 'nama_kategori')) ?>;
    const kategoriTotals = <?= json_encode(array_map('intval', array_column($kategoriStats, 'total'))) ?>;

    new Chart(document.getElementById('kategoriChart'), {
        type: 'bar',
        data: {
            labels: kategoriLabels,
            datasets: [{
                label: 'Jumlah Peralatan',
                data: kategoriTotals,
                backgroundColor: ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ec4899'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    const kondisiLabels = <?= json_encode(array_column($kondisiStats, 'kondisi')) ?>;
    const kondisiTotals = <?= json_encode(array_map('intval', array_column($kondisiStats, 'total'))) ?>;

    new Chart(document.getElementById('kondisiChart'), {
        type: 'doughnut',
        data: {
            labels: kondisiLabels.length ? kondisiLabels : ['Belum ada data'],
            datasets: [{
                data: kondisiTotals.length ? kondisiTotals : [1],
                backgroundColor: ['#198754', '#ffc107', '#dc3545', '#0dcaf0']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
<?= $this->endSection() ?>
