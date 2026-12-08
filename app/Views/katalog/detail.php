<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<div class="d-flex gap-2 justify-content-sm-end flex-wrap">
    <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
    <?php if (has_access('katalog', 'edit')): ?>
        <a href="<?= base_url('katalog/edit/' . $item['id']) ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    <?php endif; ?>
    <?php if (has_access('katalog', 'delete')): ?>
        <form method="POST" action="<?= base_url('katalog/delete/' . $item['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus permanen item <?= esc($item['judul']) ?>?">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Left Column: Gallery & Lightbox -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <?php if (!empty($item['photos'])): ?>
                    <div class="position-relative mb-3">
                        <img id="mainGalleryImg" src="<?= base_url($item['photos'][0]['file_path']) ?>" alt="<?= esc($item['judul']) ?>" class="detail-main-img shadow-sm" onclick="openLightbox(currentPhotoIdx)">
                        <button type="button" class="btn btn-dark btn-sm position-absolute bottom-0 end-0 m-2 opacity-75" onclick="openLightbox(currentPhotoIdx)">
                            <i class="bi bi-zoom-in me-1"></i> Perbesar
                        </button>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($item['photos'] as $idx => $photo): ?>
                            <button type="button" class="gallery-thumb-btn <?= $idx === 0 ? 'active' : '' ?>" onclick="selectPhoto(<?= $idx ?>)" id="thumbBtn<?= $idx ?>">
                                <img src="<?= base_url($photo['file_path']) ?>" alt="Foto <?= $idx + 1 ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-body-secondary">
                        <i class="bi bi-image display-3 d-block mb-2"></i>
                        Belum ada foto dokumentasi.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Metadata & Approval -->
    <div class="col-lg-6">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge text-bg-secondary"><?= esc($item['nama_kategori'] ?? 'Umum') ?></span>
                    <?= kondisi_badge($item['kondisi']) ?>
                    <?= approval_badge($item['status_approval']) ?>
                </div>
                <h4 class="fw-bold mb-2"><?= esc($item['judul']) ?></h4>
                <div class="small text-body-secondary mb-3">
                    Kode Aset: <code class="fs-6"><?= esc($item['kode_alat']) ?></code>
                </div>

                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <td class="text-body-secondary" style="width: 145px;"><i class="bi bi-geo-alt me-1"></i> Lokasi</td>
                        <td class="fw-semibold">: <?= esc($item['lokasi'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <td class="text-body-secondary"><i class="bi bi-person me-1"></i> Diinput Oleh</td>
                        <td>: <?= esc($item['creator_nama'] ?: '-') ?> (<?= esc($item['created_at'] ?: '-') ?>)</td>
                    </tr>
                    <?php if (!empty($item['approver_nama'])): ?>
                        <tr>
                            <td class="text-body-secondary"><i class="bi bi-patch-check me-1"></i> Reviewer</td>
                            <td>: <?= esc($item['approver_nama']) ?> (<?= esc($item['approved_at'] ?: '-') ?>)</td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($item['catatan_approval'])): ?>
                        <tr>
                            <td class="text-body-secondary"><i class="bi bi-chat-left-text me-1"></i> Catatan</td>
                            <td>: <?= esc($item['catatan_approval']) ?></td>
                        </tr>
                    <?php endif; ?>
                </table>

                <h6 class="fw-bold border-top pt-3 mb-2">Deskripsi &amp; Spesifikasi Lengkap</h6>
                <div class="bg-body-tertiary rounded p-3" style="white-space: pre-line;"><?= esc($item['deskripsi']) ?></div>
            </div>
        </div>

        <!-- Approval Panel (strictly governed by menu_akses.can_approval) -->
        <?php if (has_access('katalog', 'approval')): ?>
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary bg-opacity-10">
                    <h6 class="card-title mb-0 fw-bold"><i class="bi bi-check2-square me-2"></i>Panel Approval Katalog</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="catatanApprovalInput" class="form-label small fw-semibold">Catatan Approval (Opsional)</label>
                        <input type="text" id="catatanApprovalInput" class="form-control form-control-sm" placeholder="Contoh: Data spesifikasi dan foto sudah sesuai standar lab.">
                    </div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="<?= base_url('katalog/approve/' . $item['id']) ?>" class="flex-grow-1" onsubmit="this.querySelector('input[name=catatan_approval]').value = document.getElementById('catatanApprovalInput').value;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="catatan_approval" value="">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-circle me-1"></i> Setujui (Approve)
                            </button>
                        </form>
                        <form method="POST" action="<?= base_url('katalog/reject/' . $item['id']) ?>" class="flex-grow-1" onsubmit="this.querySelector('input[name=catatan_approval]').value = document.getElementById('catatanApprovalInput').value;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="catatan_approval" value="">
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-x-circle me-1"></i> Tolak (Reject)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-secondary py-2">
                <h6 class="modal-title" id="lightboxCaption"><?= esc($item['judul']) ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center position-relative p-2">
                <img id="lightboxImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 78vh;">
                <?php if (count($item['photos']) > 1): ?>
                    <button type="button" class="btn btn-dark position-absolute top-50 start-0 translate-middle-y ms-3 rounded-circle" onclick="stepLightbox(-1)">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="btn btn-dark position-absolute top-50 end-0 translate-middle-y me-3 rounded-circle" onclick="stepLightbox(1)">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const photos = <?= json_encode(array_map(static function ($p) { return base_url($p['file_path']); }, $item['photos'])) ?>;
    const itemTitle = <?= json_encode($item['judul']) ?>;
    let currentPhotoIdx = 0;

    function selectPhoto(idx) {
        if (!photos[idx]) return;
        currentPhotoIdx = idx;
        document.getElementById('mainGalleryImg').src = photos[idx];
        document.querySelectorAll('.gallery-thumb-btn').forEach((btn, i) => {
            btn.classList.toggle('active', i === idx);
        });
    }

    function openLightbox(idx) {
        if (!photos.length) return;
        currentPhotoIdx = idx;
        updateLightbox();
        new bootstrap.Modal(document.getElementById('lightboxModal')).show();
    }

    function stepLightbox(delta) {
        if (!photos.length) return;
        currentPhotoIdx = (currentPhotoIdx + delta + photos.length) % photos.length;
        selectPhoto(currentPhotoIdx);
        updateLightbox();
    }

    function updateLightbox() {
        document.getElementById('lightboxImg').src = photos[currentPhotoIdx];
        document.getElementById('lightboxCaption').textContent = itemTitle + ' — Foto ' + (currentPhotoIdx + 1) + ' / ' + photos.length;
    }

    document.addEventListener('keydown', function (e) {
        const modalEl = document.getElementById('lightboxModal');
        if (!modalEl.classList.contains('show')) return;
        if (e.key === 'ArrowLeft') stepLightbox(-1);
        if (e.key === 'ArrowRight') stepLightbox(1);
    });
</script>
<?= $this->endSection() ?>
