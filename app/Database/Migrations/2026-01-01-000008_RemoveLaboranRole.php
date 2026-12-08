<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveLaboranRole extends Migration
{
    public function up()
    {
        $laboranRole = $this->db->table('roles')->where('slug', 'laboran')->get()->getRowArray();
        if (!$laboranRole) {
            return;
        }

        $laboranRoleId = (int) $laboranRole['id'];

        $adminRole = $this->db->table('roles')->where('slug', 'admin')->get()->getRowArray();
        $adminUser = $adminRole
            ? $this->db->table('users')->where('role_id', (int) $adminRole['id'])->orderBy('id', 'ASC')->get()->getRowArray()
            : null;
        $fallbackUserId = $adminUser ? (int) $adminUser['id'] : null;

        $laboranUsers = $this->db->table('users')->where('role_id', $laboranRoleId)->get()->getResultArray();
        $laboranIds   = array_column($laboranUsers, 'id');

        if (!empty($laboranIds)) {
            $this->db->table('katalog')
                ->whereIn('created_by', $laboranIds)
                ->update(['created_by' => $fallbackUserId]);

            $this->db->table('katalog')
                ->whereIn('approved_by', $laboranIds)
                ->update(['approved_by' => $fallbackUserId]);

            $this->db->table('users')
                ->where('role_id', $laboranRoleId)
                ->delete();
        }

        $this->db->table('menu_akses')->where('role_id', $laboranRoleId)->delete();
        $this->db->table('roles')->where('id', $laboranRoleId)->delete();
    }

    public function down()
    {
        // Tidak mengembalikan role laboran secara otomatis
    }
}
