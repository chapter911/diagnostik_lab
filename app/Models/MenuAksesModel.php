<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuAksesModel extends Model
{
    protected $table            = 'menu_akses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'role_id',
        'menu_id',
        'can_view',
        'can_add',
        'can_edit',
        'can_delete',
        'can_approval',
        'can_import',
        'can_export',
    ];

    public function getPermissionsByRole(int $roleId): array
    {
        $rows = $this->select('menu_akses.*, menus.slug as menu_slug, menus.nama_menu, menus.url, menus.icon, menus.urutan')
            ->join('menus', 'menus.id = menu_akses.menu_id')
            ->where('menu_akses.role_id', $roleId)
            ->where('menus.is_active', 1)
            ->orderBy('menus.urutan', 'ASC')
            ->findAll();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['menu_slug']] = [
                'menu_id'   => (int) $row['menu_id'],
                'nama_menu' => $row['nama_menu'],
                'slug'      => $row['menu_slug'],
                'url'       => $row['url'],
                'icon'      => $row['icon'],
                'urutan'    => (int) $row['urutan'],
                'view'      => (bool) $row['can_view'],
                'add'       => (bool) $row['can_add'],
                'edit'      => (bool) $row['can_edit'],
                'delete'    => (bool) $row['can_delete'],
                'approval'  => (bool) $row['can_approval'],
                'import'    => (bool) $row['can_import'],
                'export'    => (bool) $row['can_export'],
            ];
        }

        return $result;
    }
}
