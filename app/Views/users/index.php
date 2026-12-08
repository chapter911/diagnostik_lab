<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('header_actions') ?>
<?php if (has_access('users', 'add')): ?>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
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
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><code><?= esc($u['username']) ?></code></td>
                        <td class="fw-semibold"><?= esc($u['nama']) ?></td>
                        <td><span class="badge text-bg-primary"><?= esc($u['nama_role'] ?? '-') ?></span></td>
                        <td class="small"><?= esc($u['email'] ?: '-') ?></td>
                        <td>
                            <?= !empty($u['is_active'])
                                ? '<span class="badge text-bg-success">Aktif</span>'
                                : '<span class="badge text-bg-secondary">Nonaktif</span>' ?>
                        </td>
                        <td class="small text-body-secondary"><?= esc($u['last_login_at'] ?: '-') ?></td>
                        <td class="text-end">
                            <?php if (has_access('users', 'edit')): ?>
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick='openEditUser(<?= json_encode($u) ?>)'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                            <?php endif; ?>
                            <?php if (has_access('users', 'delete') && (int) $u['id'] !== (int) current_user()['id']): ?>
                                <form method="POST" action="<?= base_url('users/delete/' . $u['id']) ?>" class="d-inline js-confirm-delete" data-message="Hapus pengguna <?= esc($u['nama']) ?>?">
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

<!-- Add User Modal -->
<?php if (has_access('users', 'add')): ?>
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= base_url('users/store') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role_id" class="form-select" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= esc($r['nama_role']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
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

<!-- Edit User Modal -->
<?php if (has_access('users', 'edit')): ?>
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editUserForm" method="POST" action="" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select id="edit_u_role_id" name="role_id" class="form-select" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= esc($r['nama_role']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" id="edit_u_username" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="edit_u_nama" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" id="edit_u_email" name="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Reset Password (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah" minlength="6">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="edit_u_active" name="is_active" value="1">
                    <label class="form-check-label" for="edit_u_active">Akun Aktif</label>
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
    function openEditUser(u) {
        document.getElementById('editUserForm').action = '<?= base_url('users/update') ?>/' + u.id;
        document.getElementById('edit_u_role_id').value = u.role_id;
        document.getElementById('edit_u_username').value = u.username || '';
        document.getElementById('edit_u_nama').value = u.nama || '';
        document.getElementById('edit_u_email').value = u.email || '';
        document.getElementById('edit_u_active').checked = parseInt(u.is_active) === 1;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    }
</script>
<?= $this->endSection() ?>
