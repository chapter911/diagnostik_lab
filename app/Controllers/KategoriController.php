<?php

namespace App\Controllers;

use App\Models\KategoriAlatModel;

class KategoriController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $kategoris = $db->table('kategori_alat')
            ->select('kategori_alat.*, COUNT(katalog.id) as jumlah_alat')
            ->join('katalog', 'katalog.kategori_id = kategori_alat.id', 'left')
            ->groupBy('kategori_alat.id')
            ->orderBy('kategori_alat.nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('kategori/index', [
            'title'        => 'Kategori Alat',
            'pageTitle'    => 'Master Kategori Alat',
            'pageSubtitle' => 'Kelola pengelompokan peralatan laboratorium diagnostik.',
            'kategoris'    => $kategoris,
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_kategori' => 'required|max_length[30]|is_unique[kategori_alat.kode_kategori]',
            'nama_kategori' => 'required|max_length[120]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new KategoriAlatModel();
        $model->insert([
            'kode_kategori' => strtoupper(trim((string) $this->request->getPost('kode_kategori'))),
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori alat berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new KategoriAlatModel();
        if (!$model->find($id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'kode_kategori' => "required|max_length[30]|is_unique[kategori_alat.kode_kategori,id,{$id}]",
            'nama_kategori' => 'required|max_length[120]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model->update($id, [
            'kode_kategori' => strtoupper(trim((string) $this->request->getPost('kode_kategori'))),
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori alat berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new KategoriAlatModel();
        $kat   = $model->find($id);
        if (!$kat) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to('/kategori')->with('success', 'Kategori "' . $kat['nama_kategori'] . '" berhasil dihapus.');
    }
}
