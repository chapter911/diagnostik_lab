<?php

namespace App\Controllers;

use App\Models\KatalogFotoModel;
use App\Models\KatalogModel;
use App\Models\KategoriAlatModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KatalogController extends BaseController
{
    private const KONDISI_OPTIONS = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Perawatan'];

    public function index()
    {
        $katalogModel  = new KatalogModel();
        $kategoriModel = new KategoriAlatModel();

        $canManage = has_access('katalog', 'add') || has_access('katalog', 'edit') || has_access('katalog', 'approval');

        $filters = [
            'q'               => trim((string) $this->request->getGet('q')),
            'kategori_id'     => $this->request->getGet('kategori_id'),
            'kondisi'         => $this->request->getGet('kondisi'),
            'status_approval' => $this->request->getGet('status_approval'),
            'only_approved'   => !$canManage,
        ];

        $items = $katalogModel->getCatalogList($filters);

        return view('katalog/index', [
            'title'          => 'Daftar Katalog',
            'pageTitle'      => 'Daftar Item Katalog',
            'pageSubtitle'   => 'Jelajahi inventaris peralatan laboratorium diagnostik terkini.',
            'items'          => $items,
            'kategoris'      => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'kondisiOptions' => self::KONDISI_OPTIONS,
            'filters'        => $filters,
            'canManage'      => $canManage,
        ]);
    }

    public function detail(int $id)
    {
        $katalogModel = new KatalogModel();
        $item         = $katalogModel->getDetail($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        $canManage = has_access('katalog', 'add') || has_access('katalog', 'edit') || has_access('katalog', 'approval');
        if (!$canManage && $item['status_approval'] !== 'approved') {
            return redirect()->to('/katalog')->with('warning', 'Item katalog ini belum tersedia untuk umum.');
        }

        return view('katalog/detail', [
            'title'        => $item['judul'],
            'pageTitle'    => 'Detail Peralatan',
            'pageSubtitle' => 'Informasi lengkap, spesifikasi, dan galeri dokumentasi aset.',
            'item'         => $item,
        ]);
    }

    public function create()
    {
        $kategoriModel = new KategoriAlatModel();

        return view('katalog/form', [
            'title'          => 'Input Item Katalog Baru',
            'pageTitle'      => 'Input Item Katalog Baru',
            'pageSubtitle'   => 'Masukkan detail aset baru beserta foto dokumentasi (minimal 1, maksimal 5).',
            'mode'           => 'create',
            'item'           => null,
            'kategoris'      => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'kondisiOptions' => self::KONDISI_OPTIONS,
        ]);
    }

    public function store()
    {
        $rules = [
            'judul'     => 'required|min_length[3]|max_length[200]',
            'deskripsi' => 'required|min_length[5]',
            'kondisi'   => 'required|in_list[Baik,Rusak Ringan,Rusak Berat,Perawatan]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())->with('error', 'Periksa kembali input form Anda.');
        }

        $files         = $this->request->getFileMultiple('photos');
        $validFiles    = [];
        $allowedMimes  = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];

        if (is_array($files)) {
            foreach ($files as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    if (!in_array($file->getMimeType(), $allowedMimes, true)) {
                        return redirect()->back()->withInput()->with('error', 'Format foto harus PNG, JPG, JPEG, atau WEBP.');
                    }
                    if ($file->getSizeByUnit('mb') > 5) {
                        return redirect()->back()->withInput()->with('error', 'Ukuran setiap foto maksimal 5 MB.');
                    }
                    $validFiles[] = $file;
                }
            }
        }

        if (count($validFiles) < 1 || count($validFiles) > 5) {
            return redirect()->back()->withInput()->with('error', 'Upload minimal 1 foto dan maksimal 5 foto dokumentasi.');
        }

        $katalogModel = new KatalogModel();
        $fotoModel    = new KatalogFotoModel();

        $kodeAlat = trim((string) $this->request->getPost('kode_alat'));
        if ($kodeAlat === '') {
            $kodeAlat = 'LAB-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } else {
            if ($katalogModel->where('kode_alat', $kodeAlat)->first()) {
                return redirect()->back()->withInput()->with('error', 'Kode alat sudah terdaftar, gunakan kode lain.');
            }
        }

        $autoApprove = has_access('katalog', 'approval');
        $userId      = current_user()['id'];

        $katalogId = $katalogModel->insert([
            'kode_alat'       => $kodeAlat,
            'judul'           => trim((string) $this->request->getPost('judul')),
            'kategori_id'     => $this->request->getPost('kategori_id') ?: null,
            'lokasi'          => trim((string) $this->request->getPost('lokasi')) ?: null,
            'kondisi'         => $this->request->getPost('kondisi'),
            'deskripsi'       => trim((string) $this->request->getPost('deskripsi')),
            'status_approval' => $autoApprove ? 'approved' : 'pending',
            'approved_by'     => $autoApprove ? $userId : null,
            'approved_at'     => $autoApprove ? date('Y-m-d H:i:s') : null,
            'created_by'      => $userId,
        ]);

        $uploadDir = FCPATH . 'uploads/katalog';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $thumbIndex = (int) $this->request->getPost('thumbnail_index');
        if ($thumbIndex < 0 || $thumbIndex >= count($validFiles)) {
            $thumbIndex = 0;
        }

        foreach ($validFiles as $idx => $file) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $fotoModel->insert([
                'katalog_id'   => $katalogId,
                'file_path'    => 'uploads/katalog/' . $newName,
                'is_thumbnail' => $idx === $thumbIndex ? 1 : 0,
                'sort_order'   => $idx + 1,
            ]);
        }

        $msg = $autoApprove
            ? 'Item katalog berhasil ditambahkan dan langsung disetujui.'
            : 'Item katalog berhasil ditambahkan dan menunggu approval Admin.';

        return redirect()->to('/katalog/detail/' . $katalogId)->with('success', $msg);
    }

    public function edit(int $id)
    {
        $katalogModel  = new KatalogModel();
        $kategoriModel = new KategoriAlatModel();
        $item          = $katalogModel->getDetail($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        return view('katalog/form', [
            'title'          => 'Edit Item Katalog',
            'pageTitle'      => 'Edit Item Katalog',
            'pageSubtitle'   => 'Perbarui detail informasi serta foto dokumentasi aset.',
            'mode'           => 'edit',
            'item'           => $item,
            'kategoris'      => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'kondisiOptions' => self::KONDISI_OPTIONS,
        ]);
    }

    public function update(int $id)
    {
        $katalogModel = new KatalogModel();
        $fotoModel    = new KatalogFotoModel();
        $item         = $katalogModel->getDetail($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        $rules = [
            'judul'     => 'required|min_length[3]|max_length[200]',
            'deskripsi' => 'required|min_length[5]',
            'kondisi'   => 'required|in_list[Baik,Rusak Ringan,Rusak Berat,Perawatan]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())->with('error', 'Periksa kembali input form Anda.');
        }

        $kodeAlat = trim((string) $this->request->getPost('kode_alat')) ?: $item['kode_alat'];
        $dupKode  = $katalogModel->where('kode_alat', $kodeAlat)->where('id !=', $id)->first();
        if ($dupKode) {
            return redirect()->back()->withInput()->with('error', 'Kode alat sudah digunakan item lain.');
        }

        // Handle deleted existing photos
        $deletePhotoIds = $this->request->getPost('delete_photos') ?? [];
        if (!is_array($deletePhotoIds)) {
            $deletePhotoIds = [];
        }
        $deletePhotoIds = array_map('intval', $deletePhotoIds);

        // Handle new uploaded photos
        $files        = $this->request->getFileMultiple('photos');
        $validFiles   = [];
        $allowedMimes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];

        if (is_array($files)) {
            foreach ($files as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    if (!in_array($file->getMimeType(), $allowedMimes, true)) {
                        return redirect()->back()->withInput()->with('error', 'Format foto harus PNG, JPG, JPEG, atau WEBP.');
                    }
                    if ($file->getSizeByUnit('mb') > 5) {
                        return redirect()->back()->withInput()->with('error', 'Ukuran setiap foto maksimal 5 MB.');
                    }
                    $validFiles[] = $file;
                }
            }
        }

        $remainingExisting = array_filter($item['photos'], static function ($p) use ($deletePhotoIds) {
            return !in_array((int) $p['id'], $deletePhotoIds, true);
        });
        $totalAfter        = count($remainingExisting) + count($validFiles);

        if ($totalAfter < 1 || $totalAfter > 5) {
            return redirect()->back()->withInput()->with('error', 'Total foto dokumentasi harus antara 1 hingga 5 foto.');
        }

        // Delete marked photos from DB & disk
        foreach ($item['photos'] as $p) {
            if (in_array((int) $p['id'], $deletePhotoIds, true)) {
                $fullPath = FCPATH . $p['file_path'];
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
                $fotoModel->delete($p['id']);
            }
        }

        // Save new photos
        $uploadDir = FCPATH . 'uploads/katalog';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $maxSort = count($remainingExisting);
        foreach ($validFiles as $idx => $file) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $fotoModel->insert([
                'katalog_id'   => $id,
                'file_path'    => 'uploads/katalog/' . $newName,
                'is_thumbnail' => 0,
                'sort_order'   => $maxSort + $idx + 1,
            ]);
        }

        // Update thumbnail selection
        $selectedThumbId = (int) $this->request->getPost('existing_thumbnail_id');
        $allNow          = $fotoModel->where('katalog_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $hasThumb        = false;

        foreach ($allNow as $p) {
            $isThumb = ($selectedThumbId > 0 && (int) $p['id'] === $selectedThumbId);
            if ($isThumb) {
                $hasThumb = true;
            }
            $fotoModel->update($p['id'], ['is_thumbnail' => $isThumb ? 1 : 0]);
        }

        if (!$hasThumb && !empty($allNow)) {
            $fotoModel->update($allNow[0]['id'], ['is_thumbnail' => 1]);
        }

        $katalogModel->update($id, [
            'kode_alat'   => $kodeAlat,
            'judul'       => trim((string) $this->request->getPost('judul')),
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
            'lokasi'      => trim((string) $this->request->getPost('lokasi')) ?: null,
            'kondisi'     => $this->request->getPost('kondisi'),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
        ]);

        return redirect()->to('/katalog/detail/' . $id)->with('success', 'Perubahan item katalog berhasil disimpan.');
    }

    public function delete(int $id)
    {
        $katalogModel = new KatalogModel();
        $item         = $katalogModel->getDetail($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        foreach ($item['photos'] as $p) {
            $fullPath = FCPATH . $p['file_path'];
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $katalogModel->delete($id);

        return redirect()->to('/katalog')->with('success', 'Item katalog "' . $item['judul'] . '" berhasil dihapus.');
    }

    public function approve(int $id)
    {
        $katalogModel = new KatalogModel();
        $item         = $katalogModel->find($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        $katalogModel->update($id, [
            'status_approval'  => 'approved',
            'catatan_approval' => trim((string) $this->request->getPost('catatan_approval')) ?: 'Disetujui oleh ' . current_user()['nama'],
            'approved_by'      => current_user()['id'],
            'approved_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Item katalog berhasil disetujui.');
    }

    public function reject(int $id)
    {
        $katalogModel = new KatalogModel();
        $item         = $katalogModel->find($id);

        if (!$item) {
            return redirect()->to('/katalog')->with('error', 'Item katalog tidak ditemukan.');
        }

        $katalogModel->update($id, [
            'status_approval'  => 'rejected',
            'catatan_approval' => trim((string) $this->request->getPost('catatan_approval')) ?: 'Ditolak oleh ' . current_user()['nama'],
            'approved_by'      => current_user()['id'],
            'approved_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('warning', 'Item katalog ditolak.');
    }

    public function exportExcel()
    {
        $katalogModel = new KatalogModel();
        $items        = $katalogModel->getCatalogList([
            'q'               => trim((string) $this->request->getGet('q')),
            'kategori_id'     => $this->request->getGet('kategori_id'),
            'kondisi'         => $this->request->getGet('kondisi'),
            'status_approval' => $this->request->getGet('status_approval'),
        ]);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Katalog Peralatan');

        $headers = ['No', 'Kode Alat', 'Judul Item', 'Kategori', 'Lokasi', 'Kondisi', 'Status Approval', 'Jumlah Foto', 'Deskripsi'];
        foreach ($headers as $col => $text) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $sheet->setCellValue($cell, $text);
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        $rowNum = 2;
        foreach ($items as $idx => $item) {
            $sheet->setCellValue('A' . $rowNum, $idx + 1);
            $sheet->setCellValue('B' . $rowNum, $item['kode_alat']);
            $sheet->setCellValue('C' . $rowNum, $item['judul']);
            $sheet->setCellValue('D' . $rowNum, $item['nama_kategori'] ?? '-');
            $sheet->setCellValue('E' . $rowNum, $item['lokasi'] ?? '-');
            $sheet->setCellValue('F' . $rowNum, $item['kondisi']);
            $sheet->setCellValue('G' . $rowNum, strtoupper($item['status_approval']));
            $sheet->setCellValue('H' . $rowNum, $item['photo_count']);
            $sheet->setCellValue('I' . $rowNum, $item['deskripsi']);
            $rowNum++;
        }

        foreach (range('A', 'I') as $colLetter) {
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $filename = 'katalog_peralatan_' . date('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }
}
