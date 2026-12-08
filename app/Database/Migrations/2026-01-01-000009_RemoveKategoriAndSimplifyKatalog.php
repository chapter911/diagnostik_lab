<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveKategoriAndSimplifyKatalog extends Migration
{
    public function up()
    {
        // 1. Hapus menu 'kategori' beserta hak aksesnya di menu_akses
        $katMenu = $this->db->table('menus')->where('slug', 'kategori')->get()->getRowArray();
        if ($katMenu) {
            $this->db->table('menu_akses')->where('menu_id', (int) $katMenu['id'])->delete();
            $this->db->table('menus')->where('id', (int) $katMenu['id'])->delete();
        }

        // 2. Lepas semua foreign key pada kolom kategori_id di tabel katalog
        if ($this->db->tableExists('katalog')) {
            $dbName = $this->db->database;
            $fks    = $this->db->query(
                "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'katalog' AND COLUMN_NAME = 'kategori_id' AND REFERENCED_TABLE_NAME IS NOT NULL",
                [$dbName]
            )->getResultArray();

            foreach ($fks as $fk) {
                $name = $fk['CONSTRAINT_NAME'];
                $this->db->query("ALTER TABLE `katalog` DROP FOREIGN KEY `{$name}`");
            }

            $colsToDrop = ['kode_alat', 'kategori_id', 'lokasi', 'kondisi'];
            foreach ($colsToDrop as $col) {
                if ($this->db->fieldExists($col, 'katalog')) {
                    $this->forge->dropColumn('katalog', $col);
                }
            }
        }

        // 3. Hapus tabel kategori_alat
        if ($this->db->tableExists('kategori_alat')) {
            $this->forge->dropTable('kategori_alat', true);
        }
    }

    public function down()
    {
        // Tidak mengembalikan tabel kategori_alat secara otomatis
    }
}
