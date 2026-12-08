<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MahasiswaController extends BaseController
{
    private function getMahasiswaRoleId(): int
    {
        $role = (new RoleModel())->where('slug', 'mahasiswa')->first();

        return (int) ($role['id'] ?? 0);
    }

    public function index()
    {
        $roleId    = $this->getMahasiswaRoleId();
        $userModel = new UserModel();
        $q         = trim((string) $this->request->getGet('q'));
        $angkatan  = trim((string) $this->request->getGet('angkatan'));

        $builder = $userModel->where('role_id', $roleId);

        if ($q !== '') {
            $builder->groupStart()
                ->like('nim', $q)
                ->orLike('nama', $q)
                ->orLike('jurusan', $q)
                ->orLike('email', $q)
            ->groupEnd();
        }

        if ($angkatan !== '') {
            $builder->where('angkatan', $angkatan);
        }

        $list = $builder->orderBy('id', 'DESC')->findAll();

        $db           = \Config\Database::connect();
        $angkatanList = $db->table('users')
            ->select('angkatan')
            ->distinct()
            ->where('role_id', $roleId)
            ->where('angkatan IS NOT NULL', null, false)
            ->where('angkatan !=', '')
            ->orderBy('angkatan', 'DESC')
            ->get()
            ->getResultArray();

        return view('mahasiswa/index', [
            'title'        => 'Kelola Mahasiswa',
            'pageTitle'    => 'Daftar Mahasiswa',
            'pageSubtitle' => 'Kelola akun dan identitas mahasiswa yang memiliki akses melihat katalog.',
            'mahasiswa'    => $list,
            'angkatanList' => array_column($angkatanList, 'angkatan'),
            'q'            => $q,
            'angkatan'     => $angkatan,
        ]);
    }

    public function create()
    {
        return view('mahasiswa/form', [
            'title'        => 'Tambah Mahasiswa Baru',
            'pageTitle'    => 'Tambah Mahasiswa Baru',
            'pageSubtitle' => 'Daftarkan akun mahasiswa baru menggunakan NIM sebagai identitas login.',
            'mode'         => 'create',
            'mhs'          => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'      => 'required|max_length[50]|is_unique[users.nim]',
            'nama'     => 'required|max_length[150]',
            'jurusan'  => 'required|max_length[150]',
            'angkatan' => 'required|max_length[20]',
            'email'    => 'permit_empty|valid_email|max_length[150]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roleId = $this->getMahasiswaRoleId();
        $model  = new UserModel();

        $model->insert([
            'role_id'       => $roleId,
            'nim'           => trim((string) $this->request->getPost('nim')),
            'nama'          => trim((string) $this->request->getPost('nama')),
            'jurusan'       => trim((string) $this->request->getPost('jurusan')),
            'angkatan'      => trim((string) $this->request->getPost('angkatan')),
            'email'         => trim((string) $this->request->getPost('email')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Akun mahasiswa berhasil didaftarkan.');
    }

    public function edit(int $id)
    {
        $roleId = $this->getMahasiswaRoleId();
        $mhs    = (new UserModel())->where('role_id', $roleId)->find($id);

        if (!$mhs) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/form', [
            'title'        => 'Edit Mahasiswa',
            'pageTitle'    => 'Edit Data Mahasiswa',
            'pageSubtitle' => 'Perbarui informasi profil dan kata sandi login mahasiswa.',
            'mode'         => 'edit',
            'mhs'          => $mhs,
        ]);
    }

    public function update(int $id)
    {
        $roleId = $this->getMahasiswaRoleId();
        $model  = new UserModel();
        $mhs    = $model->where('role_id', $roleId)->find($id);

        if (!$mhs) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $rules = [
            'nim'      => "required|max_length[50]|is_unique[users.nim,id,{$id}]",
            'nama'     => 'required|max_length[150]',
            'jurusan'  => 'required|max_length[150]',
            'angkatan' => 'required|max_length[20]',
            'email'    => 'permit_empty|valid_email|max_length[150]',
            'password' => 'permit_empty|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'nim'       => trim((string) $this->request->getPost('nim')),
            'nama'      => trim((string) $this->request->getPost('nama')),
            'jurusan'   => trim((string) $this->request->getPost('jurusan')),
            'angkatan'  => trim((string) $this->request->getPost('angkatan')),
            'email'     => trim((string) $this->request->getPost('email')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $newPwd = (string) $this->request->getPost('password');
        if ($newPwd !== '') {
            $data['password_hash'] = password_hash($newPwd, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $roleId = $this->getMahasiswaRoleId();
        $model  = new UserModel();
        $mhs    = $model->where('role_id', $roleId)->find($id);

        if (!$mhs) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to('/mahasiswa')->with('success', 'Akun mahasiswa ' . $mhs['nama'] . ' (' . $mhs['nim'] . ') berhasil dihapus.');
    }

    public function exportExcel()
    {
        $roleId = $this->getMahasiswaRoleId();
        $rows   = (new UserModel())->where('role_id', $roleId)->orderBy('nim', 'ASC')->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Mahasiswa');

        $headers = ['No', 'NIM', 'Nama Mahasiswa', 'Jurusan', 'Angkatan', 'Email', 'Status'];
        foreach ($headers as $col => $text) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $sheet->setCellValue($cell, $text);
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        $r = 2;
        foreach ($rows as $i => $row) {
            $sheet->setCellValue('A' . $r, $i + 1);
            $sheet->setCellValue('B' . $r, $row['nim']);
            $sheet->setCellValue('C' . $r, $row['nama']);
            $sheet->setCellValue('D' . $r, $row['jurusan'] ?? '-');
            $sheet->setCellValue('E' . $r, $row['angkatan'] ?? '-');
            $sheet->setCellValue('F' . $r, $row['email'] ?? '-');
            $sheet->setCellValue('G' . $r, !empty($row['is_active']) ? 'Aktif' : 'Nonaktif');
            $r++;
        }

        foreach (range('A', 'G') as $colLetter) {
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $filename = 'data_mahasiswa_' . date('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Mahasiswa');

        $headers = ['NIM', 'Nama', 'Jurusan', 'Angkatan', 'Email', 'Password'];
        foreach ($headers as $col => $text) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $sheet->setCellValue($cell, $text);
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        $sheet->setCellValue('A2', '2025001');
        $sheet->setCellValue('B2', 'Contoh Nama Mahasiswa');
        $sheet->setCellValue('C2', 'Teknik Elektromedik');
        $sheet->setCellValue('D2', '2025');
        $sheet->setCellValue('E2', 'mahasiswa@kampus.ac.id');
        $sheet->setCellValue('F2', 'mhs123');

        foreach (range('A', 'F') as $colLetter) {
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="template_import_mahasiswa.xlsx"')
            ->setBody($content);
    }

    public function importExcel()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file || !$file->isValid()) {
            return redirect()->to('/mahasiswa')->with('error', 'File Excel/CSV tidak valid.');
        }

        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            return redirect()->to('/mahasiswa')->with('error', 'Format file harus .xlsx, .xls, atau .csv.');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $rows        = $spreadsheet->getActiveSheet()->toArray();
        } catch (\Throwable $e) {
            return redirect()->to('/mahasiswa')->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        }

        $roleId    = $this->getMahasiswaRoleId();
        $userModel = new UserModel();
        $inserted  = 0;
        $skipped   = 0;

        foreach ($rows as $idx => $row) {
            if ($idx === 0) {
                continue; // skip header
            }

            $nim      = trim((string) ($row[0] ?? ''));
            $nama     = trim((string) ($row[1] ?? ''));
            $jurusan  = trim((string) ($row[2] ?? ''));
            $angkatan = trim((string) ($row[3] ?? ''));
            $email    = trim((string) ($row[4] ?? ''));
            $password = trim((string) ($row[5] ?? ''));

            if ($nim === '' || $nama === '') {
                continue;
            }

            if ($userModel->where('nim', $nim)->first()) {
                $skipped++;
                continue;
            }

            $userModel->insert([
                'role_id'       => $roleId,
                'nim'           => $nim,
                'nama'          => $nama,
                'jurusan'       => $jurusan ?: '-',
                'angkatan'      => $angkatan ?: date('Y'),
                'email'         => $email ?: null,
                'password_hash' => password_hash($password !== '' ? $password : 'mhs123', PASSWORD_DEFAULT),
                'is_active'     => 1,
            ]);
            $inserted++;
        }

        return redirect()->to('/mahasiswa')->with('success', "Import selesai: {$inserted} mahasiswa ditambahkan, {$skipped} dilewati (NIM sudah ada).");
    }
}
