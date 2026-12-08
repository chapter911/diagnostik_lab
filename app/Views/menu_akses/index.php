<?= $this->extend('layouts/adminlte') ?>

<?= $this->section('content') ?>
<!-- Role Selector -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="<?= base_url('menu-akses') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Pilih Role yang Akan Diatur</label>
                <select name="role_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= ((int) $selectedRoleId === (int) $r['id']) ? 'selected' : '' ?>>
                            <?= esc($r['nama_role']) ?> (<?= esc($r['slug']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-8 text-md-end small text-body-secondary">
                Semua tombol &amp; route di aplikasi ini mengikuti matriks tabel <code>menu_akses</code> di bawah ini.
            </div>
        </form>
    </div>
</div>

<!-- Matrix Form -->
<div class="card shadow-sm">
    <form method="POST" action="<?= base_url('menu-akses/save') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="role_id" value="<?= (int) $selectedRoleId ?>">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th class="text-center">View</th>
                        <th class="text-center">Add</th>
                        <th class="text-center">Edit</th>
                        <th class="text-center">Delete</th>
                        <th class="text-center">Approval</th>
                        <th class="text-center">Import</th>
                        <th class="text-center">Export</th>
                        <th class="text-center">Semua</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $cols = [
                        'view'     => 'can_view',
                        'add'      => 'can_add',
                        'edit'     => 'can_edit',
                        'delete'   => 'can_delete',
                        'approval' => 'can_approval',
                        'import'   => 'can_import',
                        'export'   => 'can_export',
                    ];
                    foreach ($menus as $menu):
                        $mid = (int) $menu['id'];
                        $row = $aksesMap[$mid] ?? [];
                    ?>
                        <tr data-menu-row="<?= $mid ?>">
                            <td>
                                <i class="<?= esc($menu['icon']) ?> me-2 text-primary"></i>
                                <span class="fw-semibold"><?= esc($menu['nama_menu']) ?></span>
                                <small class="text-body-secondary d-block ms-4"><code><?= esc($menu['slug']) ?></code></small>
                            </td>
                            <?php foreach ($cols as $key => $dbCol): ?>
                                <td class="text-center">
                                    <input class="form-check-input perm-cb" type="checkbox"
                                           name="perms[<?= $mid ?>][<?= $key ?>]" value="1"
                                           <?= !empty($row[$dbCol]) ? 'checked' : '' ?>
                                           <?= !has_access('menu_akses', 'edit') ? 'disabled' : '' ?>>
                                </td>
                            <?php endforeach; ?>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2"
                                        onclick="toggleRow(<?= $mid ?>)"
                                        <?= !has_access('menu_akses', 'edit') ? 'disabled' : '' ?>>
                                    Toggle
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (has_access('menu_akses', 'edit')): ?>
            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Konfigurasi Hak Akses
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleRow(menuId) {
        const row = document.querySelector(`tr[data-menu-row="${menuId}"]`);
        if (!row) return;
        const cbs = Array.from(row.querySelectorAll('.perm-cb'));
        const allChecked = cbs.every(cb => cb.checked);
        cbs.forEach(cb => cb.checked = !allChecked);
    }
</script>
<?= $this->endSection() ?>
