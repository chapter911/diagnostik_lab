<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Masuk') ?> • Laboratorium Peralatan Diagnostik</title>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css?v=1.1') ?>">
</head>
<body class="bg-body-tertiary auth-page-bg d-flex flex-column">
    <header class="navbar navbar-expand bg-body border-bottom px-3 py-2">
        <div class="container">
            <a href="<?= base_url('login') ?>" class="navbar-brand nav-brand-auth d-flex align-items-center gap-2 fw-bold">
                <span class="nav-brand-badge">🔬</span>
                <span>Laboratorium Peralatan Diagnostik</span>
            </a>
            <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                <i id="themeToggleIcon" class="bi bi-sun-fill text-warning"></i>
                <span id="themeToggleLabel">Light</span>
            </button>
        </div>
    </header>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center p-3">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="text-center py-3 small text-body-secondary border-top bg-body">
        &copy; <?= date('Y') ?> Laboratorium Peralatan Diagnostik • CodeIgniter 4 &amp; AdminLTE 4
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <?php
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
