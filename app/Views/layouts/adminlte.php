<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard') ?> • Laboratorium Peralatan Diagnostik</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔬</text></svg>">
    <script>
        (function() {
            var saved = localStorage.getItem('diagnostik_theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
    <!-- AdminLTE 4 (Bootstrap 5) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css?v=1.1') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <!-- Top Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" title="Toggle Sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </a>
                </li>
                <li class="nav-item navbar-brand-fallback align-items-center ms-1 me-2">
                    <a href="<?= base_url('dashboard') ?>" class="nav-brand-auth text-decoration-none text-reset d-flex align-items-center gap-2 fw-bold">
                        <span class="nav-brand-badge nav-brand-badge-sm">🔬</span>
                        <span class="d-none d-sm-inline" style="font-size: 0.98rem;">Laboratorium Peralatan Diagnostik</span>
                    </a>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <a href="<?= base_url('katalog') ?>" class="nav-link">Katalog</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <!-- Light / Dark Mode Toggle -->
                <li class="nav-item">
                    <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" title="Ubah Tema Light / Dark">
                        <i id="themeToggleIcon" class="bi bi-sun-fill text-warning"></i>
                        <span id="themeToggleLabel" class="d-none d-sm-inline">Light</span>
                    </button>
                </li>

                <!-- Fullscreen Toggle -->
                <li class="nav-item d-none d-md-block">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen" title="Layar Penuh">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none;"></i>
                    </a>
                </li>

                <!-- User Dropdown -->
                <?php $user = current_user(); ?>
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <span class="badge <?= ($user['role_slug'] === 'admin') ? 'text-bg-danger' : (($user['role_slug'] === 'laboran') ? 'text-bg-warning' : 'text-bg-info') ?>">
                            <?= esc($user['role_name'] ?? 'User') ?>
                        </span>
                        <span class="d-none d-md-inline fw-semibold"><?= esc($user['nama'] ?? '-') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold"><?= esc($user['nama'] ?? '-') ?></div>
                            <small class="text-body-secondary"><?= esc($user['role_name'] ?? '-') ?> • <?= esc($user['identifier'] ?? '-') ?></small>
                        </li>
                        <li>
                            <a href="<?= base_url('update-password') ?>" class="dropdown-item py-2">
                                <i class="bi bi-key me-2"></i> Ubah Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a href="<?= base_url('logout') ?>" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout Keluar
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow">
        <div class="sidebar-brand">
            <a href="<?= base_url('dashboard') ?>" class="brand-link nav-brand-sidebar text-decoration-none d-flex align-items-center gap-2">
                <span class="nav-brand-badge">🔬</span>
                <span class="brand-text fw-bold lh-sm">
                    <span class="d-block" style="font-size: 0.92rem;">Laboratorium</span>
                    <span class="d-block opacity-75" style="font-size: 0.72rem; font-weight: 500;">Peralatan Diagnostik</span>
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    <li class="nav-header text-uppercase small opacity-75">Menu Utama</li>
                    <?php
                    $sidebarMenus = get_sidebar_menus();
                    $currentUri   = trim(uri_string(), '/');
                    foreach ($sidebarMenus as $menu):
                        $menuUrl  = trim($menu['url'], '/');
                        $isActive = ($currentUri === $menuUrl || str_starts_with($currentUri, $menuUrl . '/'));
                    ?>
                        <li class="nav-item">
                            <a href="<?= base_url($menuUrl) ?>" class="nav-link <?= $isActive ? 'active' : '' ?>">
                                <i class="nav-icon <?= esc($menu['icon']) ?>"></i>
                                <p><?= esc($menu['nama_menu']) ?></p>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <li class="nav-header text-uppercase small opacity-75 mt-3">Akun</li>
                    <li class="nav-item">
                        <a href="<?= base_url('update-password') ?>" class="nav-link <?= $currentUri === 'update-password' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-shield-lock"></i>
                            <p>Ubah Password</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="mb-0 fw-bold"><?= esc($pageTitle ?? $title ?? 'Dashboard') ?></h3>
                        <?php if (!empty($pageSubtitle)): ?>
                            <p class="text-body-secondary small mb-0 mt-1"><?= esc($pageSubtitle) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                        <?= $this->renderSection('header_actions') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="app-footer small">
        <div class="float-end d-none d-sm-inline">CodeIgniter 4 • AdminLTE 4</div>
        <strong>&copy; <?= date('Y') ?> Laboratorium Peralatan Diagnostik.</strong> Hak cipta dilindungi.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>

<?php
// Single unified flash notification (never double)
$toastIcon = null;
$toastMsg  = null;
if ($msg = session()->getFlashdata('success')) {
    $toastIcon = 'success';
    $toastMsg  = $msg;
} elseif ($msg = session()->getFlashdata('error')) {
    $toastIcon = 'error';
    $toastMsg  = $msg;
} elseif ($msg = session()->getFlashdata('warning')) {
    $toastIcon = 'warning';
    $toastMsg  = $msg;
} elseif ($msg = session()->getFlashdata('info')) {
    $toastIcon = 'info';
    $toastMsg  = $msg;
}
?>
<?php if ($toastIcon && $toastMsg): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.showAppToast(<?= json_encode($toastIcon) ?>, <?= json_encode($toastMsg) ?>);
    });
</script>
<?php endif; ?>

<?= $this->renderSection('scripts') ?>
</body>
</html>
