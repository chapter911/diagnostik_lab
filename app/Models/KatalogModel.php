<?php

namespace App\Models;

use CodeIgniter\Model;

class KatalogModel extends Model
{
    protected $table            = 'katalog';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'judul',
        'deskripsi',
        'status_approval',
        'catatan_approval',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    public function getCatalogList(array $filters = []): array
    {
        $builder = $this->select('katalog.*, u_creator.nama as creator_nama, u_approver.nama as approver_nama')
            ->join('users u_creator', 'u_creator.id = katalog.created_by', 'left')
            ->join('users u_approver', 'u_approver.id = katalog.approved_by', 'left');

        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $builder->groupStart()
                ->like('katalog.judul', $q)
                ->orLike('katalog.deskripsi', $q)
            ->groupEnd();
        }

        if (!empty($filters['status_approval'])) {
            $builder->where('katalog.status_approval', $filters['status_approval']);
        }

        if (!empty($filters['only_approved'])) {
            $builder->where('katalog.status_approval', 'approved');
        }

        $items = $builder->orderBy('katalog.created_at', 'DESC')->findAll();

        if (empty($items)) {
            return [];
        }

        $fotoModel = new KatalogFotoModel();
        $ids       = array_column($items, 'id');
        $allPhotos = $fotoModel->whereIn('katalog_id', $ids)
            ->orderBy('is_thumbnail', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $photosByKatalog = [];
        foreach ($allPhotos as $p) {
            $photosByKatalog[$p['katalog_id']][] = $p;
        }

        foreach ($items as &$item) {
            $photos                = $photosByKatalog[$item['id']] ?? [];
            $item['photos']        = $photos;
            $item['photo_count']   = count($photos);
            $item['thumbnail_url'] = !empty($photos) ? $photos[0]['file_path'] : null;
        }

        return $items;
    }

    public function getDetail(int $id): ?array
    {
        $item = $this->select('katalog.*, u_creator.nama as creator_nama, u_approver.nama as approver_nama')
            ->join('users u_creator', 'u_creator.id = katalog.created_by', 'left')
            ->join('users u_approver', 'u_approver.id = katalog.approved_by', 'left')
            ->where('katalog.id', $id)
            ->first();

        if (!$item) {
            return null;
        }

        $fotoModel      = new KatalogFotoModel();
        $item['photos'] = $fotoModel->where('katalog_id', $id)
            ->orderBy('is_thumbnail', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $item;
    }
}
