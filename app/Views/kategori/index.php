<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<?php if (has_access('kategori', 'add')): ?>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addKategoriModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Alat</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kategoris)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-body-secondary">Belum ada data kategori.</td></tr>
                <?php else: ?>
                    <?php foreach ($kategoris as $i => $kat): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code><?= esc($kat['kode_kategori']) ?></code></td>
                            <td class="fw-semibold"><?= esc($kat['nama_kategori']) ?></td>
                            <td class="text-body-secondary small"><?= esc($kat['deskripsi'] ?: '-') ?></td>
                            <td class="text-center"><span class="badge text-bg-primary"><?= (int) $kat['jumlah_alat'] ?></span></td>
                            <td class="text-end">
                                <?php if (has_access('kategori', 'edit')): ?>
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick='openEditKat(<?= json_encode($kat) ?>)'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if (has_access('kategori', 'delete')): ?>
                                    <form method="POST" action="<?= base_url('kategori/delete/' . $kat['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus kategori <?= esc($kat['nama_kategori']) ?>?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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

<!-- Add Modal -->
<?php if (has_access('kategori', 'add')): ?>
<div class="modal fade" id="addKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= base_url('kategori/store') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori Alat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="kode_kategori" class="form-control" placeholder="Contoh: DIAG" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Diagnostik Medis" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control" placeholder="Keterangan singkat kategori..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Edit Modal -->
<?php if (has_access('kategori', 'edit')): ?>
<div class="modal fade" id="editKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editKatForm" method="POST" action="" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori Alat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="edit_kode_kategori" name="kode_kategori" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="edit_nama_kategori" name="nama_kategori" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openEditKat(kat) {
        document.getElementById('editKatForm').action = '<?= base_url('kategori/update') ?>/' + kat.id;
        document.getElementById('edit_kode_kategori').value = kat.kode_kategori;
        document.getElementById('edit_nama_kategori').value = kat.nama_kategori;
        document.getElementById('edit_deskripsi').value = kat.deskripsi || '';
        new bootstrap.Modal(document.getElementById('editKategoriModal')).show();
    }
</script>
<?= $this->endSection() ?>
