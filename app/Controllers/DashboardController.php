<?php

namespace App\Controllers;

use App\Models\KatalogFotoModel;
use App\Models\KatalogModel;
use App\Models\KategoriAlatModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $katalogModel  = new KatalogModel();
        $fotoModel     = new KatalogFotoModel();
        $kategoriModel = new KategoriAlatModel();
        $userModel     = new UserModel();
        $roleModel     = new RoleModel();

        $mhsRole    = $roleModel->where('slug', 'mahasiswa')->first();
        $mhsRoleId  = $mhsRole['id'] ?? 0;
        $canApprove = has_access('katalog', 'approval');
        $canManage  = has_access('katalog', 'add') || has_access('katalog', 'edit') || $canApprove;

        $totalKatalog = $canManage
            ? $katalogModel->countAllResults()
            : $katalogModel->where('status_approval', 'approved')->countAllResults();

        $totalPending = $katalogModel->where('status_approval', 'pending')->countAllResults();
        $totalFoto    = $fotoModel->countAllResults();
        $totalMhs     = $mhsRoleId ? $userModel->where('role_id', $mhsRoleId)->countAllResults() : 0;

        // Distribution by Category
        $db         = \Config\Database::connect();
        $catBuilder = $db->table('kategori_alat')
            ->select('kategori_alat.nama_kategori, COUNT(katalog.id) as total')
            ->join('katalog', 'katalog.kategori_id = kategori_alat.id' . (!$canManage ? " AND katalog.status_approval = 'approved'" : ''), 'left')
            ->groupBy('kategori_alat.id')
            ->orderBy('total', 'DESC');
        $kategoriStats = $catBuilder->get()->getResultArray();

        // Distribution by Kondisi
        $kondisiBuilder = $db->table('katalog')
            ->select('kondisi, COUNT(id) as total');
        if (!$canManage) {
            $kondisiBuilder->where('status_approval', 'approved');
        }
        $kondisiStats = $kondisiBuilder->groupBy('kondisi')->get()->getResultArray();

        // Recent Katalog
        $recentItems = $katalogModel->getCatalogList([
            'only_approved' => !$canManage,
        ]);
        $recentItems = array_slice($recentItems, 0, 6);

        return view('dashboard/index', [
            'title'         => 'Dashboard',
            'pageTitle'     => 'Dashboard Laboratorium',
            'pageSubtitle'  => 'Ringkasan inventaris peralatan diagnostik, foto dokumentasi, dan pengguna.',
            'totalKatalog'  => $totalKatalog,
            'totalPending'  => $totalPending,
            'totalFoto'     => $totalFoto,
            'totalMhs'      => $totalMhs,
            'totalKategori' => $kategoriModel->countAllResults(),
            'kategoriStats' => $kategoriStats,
            'kondisiStats'  => $kondisiStats,
            'recentItems'   => $recentItems,
            'canManage'     => $canManage,
        ]);
    }
}
