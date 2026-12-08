<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<?php if (has_access('roles', 'add')): ?>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRoleModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Role
    </button>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Nama Role</th>
                    <th>Slug</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Pengguna</th>
                    <th class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $i => $r): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="fw-semibold"><?= esc($r['nama_role']) ?></td>
                        <td><code><?= esc($r['slug']) ?></code></td>
                        <td class="small text-body-secondary"><?= esc($r['deskripsi'] ?: '-') ?></td>
                        <td class="text-center"><span class="badge text-bg-info"><?= (int) $r['jumlah_user'] ?></span></td>
                        <td class="text-end">
                            <?php if (has_access('menu_akses', 'view')): ?>
                                <a href="<?= base_url('menu-akses?role_id=' . $r['id']) ?>" class="btn btn-sm btn-outline-info" title="Atur Hak Akses">
                                    <i class="bi bi-key"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (has_access('roles', 'edit')): ?>
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick='openEditRole(<?= json_encode($r) ?>)'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                            <?php endif; ?>
                            <?php if (has_access('roles', 'delete') && !in_array($r['slug'], ['admin', 'mahasiswa'], true)): ?>
                                <form method="POST" action="<?= base_url('roles/delete/' . $r['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus role <?= esc($r['nama_role']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Role Modal -->
<?php if (has_access('roles', 'add')): ?>
<div class="modal fade" id="addRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= base_url('roles/store') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Role Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Role <span class="text-danger">*</span></label>
                    <input type="text" name="nama_role" class="form-control" placeholder="Contoh: Kepala Lab" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                    <input type="text" name="slug" class="form-control" placeholder="Contoh: kepala_lab" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control"></textarea>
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

<!-- Edit Role Modal -->
<?php if (has_access('roles', 'edit')): ?>
<div class="modal fade" id="editRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editRoleForm" method="POST" action="" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Edit Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Role <span class="text-danger">*</span></label>
                    <input type="text" id="edit_r_nama" name="nama_role" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                    <input type="text" id="edit_r_slug" name="slug" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea id="edit_r_desc" name="deskripsi" rows="3" class="form-control"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="edit_r_active" name="is_active" value="1">
                    <label class="form-check-label" for="edit_r_active">Role Aktif</label>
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
    function openEditRole(r) {
        document.getElementById('editRoleForm').action = '<?= base_url('roles/update') ?>/' + r.id;
        document.getElementById('edit_r_nama').value = r.nama_role;
        document.getElementById('edit_r_slug').value = r.slug;
        document.getElementById('edit_r_desc').value = r.deskripsi || '';
        document.getElementById('edit_r_active').checked = parseInt(r.is_active) === 1;
        new bootstrap.Modal(document.getElementById('editRoleModal')).show();
    }
</script>
<?= $this->endSection() ?>
