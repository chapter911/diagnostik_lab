<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$isEdit         = ($mode === 'edit');
$actionUrl      = $isEdit ? base_url('katalog/update/' . $item['id']) : base_url('katalog/store');
$existingPhotos = $isEdit ? ($item['photos'] ?? []) : [];
?>
<div class="card shadow-sm">
    <form id="katalogForm" method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_alat" class="form-label fw-semibold">Kode Alat</label>
                    <input type="text" id="kode_alat" name="kode_alat" class="form-control" value="<?= esc(old('kode_alat', $item['kode_alat'] ?? '')) ?>" placeholder="Otomatis jika dikosongkan">
                    <div class="form-text">Contoh: LAB-DIAG-002 (opsional, otomatis dibuat jika kosong).</div>
                </div>

                <div class="col-md-8">
                    <label for="judul" class="form-label fw-semibold">Judul Item Katalog <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" class="form-control" value="<?= esc(old('judul', $item['judul'] ?? '')) ?>" placeholder="Contoh: Elektrokardiograf 12-Lead Digital" required>
                </div>

                <div class="col-md-4">
                    <label for="kategori_id" class="form-label fw-semibold">Kategori Alat</label>
                    <select id="kategori_id" name="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoris as $kat): ?>
                            <option value="<?= $kat['id'] ?>" <?= ((string) old('kategori_id', $item['kategori_id'] ?? '') === (string) $kat['id']) ? 'selected' : '' ?>>
                                <?= esc($kat['kode_kategori']) ?> — <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="lokasi" class="form-label fw-semibold">Lokasi Penempatan</label>
                    <input type="text" id="lokasi" name="lokasi" class="form-control" value="<?= esc(old('lokasi', $item['lokasi'] ?? '')) ?>" placeholder="Contoh: Ruang Lab Diagnostik A-101">
                </div>

                <div class="col-md-4">
                    <label for="kondisi" class="form-label fw-semibold">Kondisi Alat <span class="text-danger">*</span></label>
                    <select id="kondisi" name="kondisi" class="form-select" required>
                        <?php foreach ($kondisiOptions as $k): ?>
                            <option value="<?= esc($k) ?>" <?= (old('kondisi', $item['kondisi'] ?? 'Baik') === $k) ? 'selected' : '' ?>><?= esc($k) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Lengkap <span class="text-danger">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control" placeholder="Tuliskan spesifikasi detail, kondisi, dan catatan teknis peralatan..." required><?= esc(old('deskripsi', $item['deskripsi'] ?? '')) ?></textarea>
                </div>

                <!-- Existing Photos (Edit Mode) -->
                <?php if ($isEdit && !empty($existingPhotos)): ?>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Saat Ini</label>
                        <div class="row g-2">
                            <?php foreach ($existingPhotos as $p): ?>
                                <div class="col-6 col-md-3 col-lg-2">
                                    <div class="card preview-card <?= !empty($p['is_thumbnail']) ? 'is-thumbnail' : '' ?>">
                                        <img src="<?= base_url($p['file_path']) ?>" alt="Foto">
                                        <div class="card-body p-2">
                                            <div class="form-check small mb-1">
                                                <input class="form-check-input" type="radio" name="existing_thumbnail_id" value="<?= $p['id'] ?>" id="thumb_<?= $p['id'] ?>" <?= !empty($p['is_thumbnail']) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="thumb_<?= $p['id'] ?>">Thumbnail</label>
                                            </div>
                                            <div class="form-check small text-danger">
                                                <input class="form-check-input" type="checkbox" name="delete_photos[]" value="<?= $p['id'] ?>" id="del_<?= $p['id'] ?>">
                                                <label class="form-check-label" for="del_<?= $p['id'] ?>">Hapus foto</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Multi Photo Upload Dropzone -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                        <label class="form-label fw-semibold mb-0">
                            <?= $isEdit ? 'Tambah Foto Baru (Opsional)' : 'Foto Dokumentasi (Minimal 1, Maksimal 5)' ?>
                            <?php if (!$isEdit): ?><span class="text-danger">*</span><?php endif; ?>
                        </label>
                        <span id="imageCountIndicator" class="badge text-bg-info">
                            Foto Baru Dipilih: 0 / 5 (Min 1, Maks 5 total)
                        </span>
                    </div>
                    <p class="form-text mt-0 mb-2">Format: PNG, JPG, JPEG, WEBP (maks 5 MB/foto). Klik "Jadikan Thumbnail" untuk menentukan foto sampul utama.</p>

                    <div id="uploadDropzone" class="upload-dropzone mb-3">
                        <i class="bi bi-cloud-arrow-up fs-1 text-primary d-block mb-1"></i>
                        <div class="fw-semibold">Klik atau tarik foto ke sini</div>
                        <small class="text-body-secondary">Mendukung pemilihan multi-file sekaligus</small>
                        <input type="file" id="photoInput" name="photos[]" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp" multiple class="d-none">
                    </div>

                    <input type="hidden" id="chosenThumbnailInput" name="thumbnail_index" value="0">
                    <div id="imagePreviews" class="row g-2"></div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah ke Katalog' ?>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const dropzone = document.getElementById('uploadDropzone');
    const fileInput = document.getElementById('photoInput');
    const previewsEl = document.getElementById('imagePreviews');
    const indicator = document.getElementById('imageCountIndicator');
    const thumbInput = document.getElementById('chosenThumbnailInput');
    const isEdit = <?= json_encode($isEdit) ?>;
    const existingCount = <?= count($existingPhotos) ?>;

    let selectedFiles = [];
    let thumbIndex = 0;

    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        addFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', (e) => addFiles(e.target.files));

    function addFiles(fileList) {
        const maxAllowed = 5;
        for (const f of fileList) {
            if (selectedFiles.length >= maxAllowed) break;
            if (!['image/png', 'image/jpeg', 'image/webp'].includes(f.type)) continue;
            selectedFiles.push(f);
        }
        syncInputAndRender();
    }

    function syncInputAndRender() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;

        if (thumbIndex >= selectedFiles.length) thumbIndex = 0;
        thumbInput.value = thumbIndex;
        indicator.textContent = 'Foto Baru Dipilih: ' + selectedFiles.length + ' / 5 (Min 1, Maks 5 total)';

        previewsEl.innerHTML = '';
        selectedFiles.forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = function (ev) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3 col-lg-2';
                const isThumb = (!isEdit && idx === thumbIndex);
                col.innerHTML = `
                    <div class="card preview-card ${isThumb ? 'is-thumbnail' : ''}">
                        <img src="${ev.target.result}" alt="Preview">
                        <div class="card-body p-2 d-grid gap-1">
                            ${!isEdit ? `<button type="button" class="btn btn-xs btn-sm ${isThumb ? 'btn-info' : 'btn-outline-info'} py-0" onclick="window.__setThumb(${idx})">${isThumb ? '★ Thumbnail' : 'Jadikan Thumbnail'}</button>` : ''}
                            <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="window.__removePreview(${idx})"><i class="bi bi-trash"></i> Hapus</button>
                        </div>
                    </div>
                `;
                previewsEl.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    window.__setThumb = function (idx) {
        thumbIndex = idx;
        syncInputAndRender();
    };

    window.__removePreview = function (idx) {
        selectedFiles.splice(idx, 1);
        syncInputAndRender();
    };

    document.getElementById('katalogForm').addEventListener('submit', function (e) {
        if (!isEdit && selectedFiles.length < 1) {
            e.preventDefault();
            window.__diagnostikToastShown = false;
            window.showAppToast('warning', 'Upload minimal 1 foto dokumentasi terlebih dahulu.');
        }
    });
})();
</script>
<?= $this->endSection() ?>
