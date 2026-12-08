<?php

use App\Models\MenuAksesModel;

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return (bool) session()->get('is_logged_in');
    }
}

if (!function_exists('current_user')) {
    function current_user(): array
    {
        return [
            'id'         => session()->get('user_id'),
            'role_id'    => session()->get('role_id'),
            'role_slug'  => session()->get('role_slug'),
            'role_name'  => session()->get('role_name'),
            'identifier' => session()->get('identifier'),
            'nama'       => session()->get('nama'),
            'email'      => session()->get('email'),
        ];
    }
}

if (!function_exists('get_user_permissions')) {
    function get_user_permissions(bool $refresh = false): array
    {
        static $cachedPerms = null;

        if ($cachedPerms !== null && !$refresh) {
            return $cachedPerms;
        }

        $roleId = (int) session()->get('role_id');
        if ($roleId <= 0) {
            return [];
        }

        $model       = new MenuAksesModel();
        $cachedPerms = $model->getPermissionsByRole($roleId);

        return $cachedPerms;
    }
}

if (!function_exists('has_access')) {
    /**
     * Cek hak akses berdasarkan tabel menu_akses.
     *
     * @param string $menuSlug Slug menu di tabel menus (contoh: 'katalog', 'mahasiswa')
     * @param string $action   Salah satu: 'view', 'add', 'edit', 'delete', 'approval', 'import', 'export'
     */
    function has_access(string $menuSlug, string $action = 'view'): bool
    {
        if (!is_logged_in()) {
            return false;
        }

        $allowedActions = ['view', 'add', 'edit', 'delete', 'approval', 'import', 'export'];
        if (!in_array($action, $allowedActions, true)) {
            return false;
        }

        $perms = get_user_permissions();

        return !empty($perms[$menuSlug][$action]);
    }
}

if (!function_exists('get_sidebar_menus')) {
    function get_sidebar_menus(): array
    {
        $perms = get_user_permissions();
        $menus = [];

        foreach ($perms as $menu) {
            if (!empty($menu['view'])) {
                $menus[] = $menu;
            }
        }

        usort($menus, static function ($a, $b) {
            return $a['urutan'] <=> $b['urutan'];
        });

        return $menus;
    }
}

if (!function_exists('kondisi_badge')) {
    function kondisi_badge(string $kondisi): string
    {
        switch ($kondisi) {
            case 'Baik':
                return '<span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Baik</span>';
            case 'Rusak Ringan':
                return '<span class="badge text-bg-warning"><i class="bi bi-exclamation-triangle me-1"></i>Rusak Ringan</span>';
            case 'Rusak Berat':
                return '<span class="badge text-bg-danger"><i class="bi bi-x-octagon me-1"></i>Rusak Berat</span>';
            case 'Perawatan':
                return '<span class="badge text-bg-info"><i class="bi bi-tools me-1"></i>Perawatan</span>';
            default:
                return '<span class="badge text-bg-secondary">' . esc($kondisi) . '</span>';
        }
    }
}

if (!function_exists('approval_badge')) {
    function approval_badge(string $status): string
    {
        switch ($status) {
            case 'approved':
                return '<span class="badge text-bg-success"><i class="bi bi-patch-check-fill me-1"></i>Disetujui</span>';
            case 'pending':
                return '<span class="badge text-bg-warning"><i class="bi bi-hourglass-split me-1"></i>Menunggu Approval</span>';
            case 'rejected':
                return '<span class="badge text-bg-danger"><i class="bi bi-slash-circle me-1"></i>Ditolak</span>';
            default:
                return '<span class="badge text-bg-secondary">' . esc($status) . '</span>';
        }
    }
}
