<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD Dosen. Satu dosen = satu baris `dosen` + satu akun `users` (role dosen),
 * keduanya disimpan dalam satu transaksi database.
 */
class Dosen extends BaseController
{
    private DosenModel $dosen;

    private array $labels = [
        'username'         => 'Username',
        'password'         => 'Password',
        'password_confirm' => 'Konfirmasi password',
        'nidn'             => 'NIDN',
        'nama_dosen'       => 'Nama dosen',
        'email'            => 'Email',
        'no_hp'            => 'No. HP',
    ];

    public function __construct()
    {
        $this->dosen = new DosenModel();
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));

        $this->dosen->select('dosen.*, users.username')
            ->join('users', 'users.id = dosen.user_id', 'left');

        if ($q !== '') {
            $this->dosen->groupStart()
                ->like('dosen.nama_dosen', $q)
                ->orLike('dosen.nidn', $q)
                ->orLike('dosen.email', $q)
                ->groupEnd();
        }

        $rows = $this->dosen->orderBy('dosen.nama_dosen', 'ASC')->paginate(10);

        return view('admin/dosen/index', [
            'title'  => 'Data Dosen',
            'rows'   => $rows,
            'pager'  => $this->dosen->pager,
            'offset' => ($this->dosen->pager->getCurrentPage() - 1) * 10,
            'q'      => $q,
        ]);
    }

    public function create()
    {
        return view('admin/dosen/form', [
            'title'  => 'Tambah Dosen',
            'dosen'  => null,
            'action' => site_url('admin/dosen/store'),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = $this->rules();

        if (! $this->validate($rules, build_messages($rules, $this->labels))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $userId = (new UserModel())->insert([
                'username' => trim((string) $this->request->getPost('username')),
                'password' => (string) $this->request->getPost('password'),
                'role'     => 'dosen',
            ]);
            if ($userId === false) {
                throw new \RuntimeException('Gagal menyimpan akun user.');
            }

            $ok = $this->dosen->insert($this->dosenData() + ['user_id' => $userId]);
            if ($ok === false) {
                throw new \RuntimeException('Gagal menyimpan data dosen.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Dosen::store - ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Data dosen gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/dosen'))->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dosen = $this->findOrFail($id);

        return view('admin/dosen/form', [
            'title'  => 'Edit Dosen',
            'dosen'  => $dosen,
            'action' => site_url('admin/dosen/update/' . $id),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $dosen = $this->findOrFail($id);
        $rules = $this->rules($dosen);

        if (! $this->validate($rules, build_messages($rules, $this->labels))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userData = ['username' => trim((string) $this->request->getPost('username'))];
        $pass     = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $userData['password'] = $pass; // di-hash oleh UserModel
        }

        $db = db_connect();
        $db->transBegin();

        try {
            if ((new UserModel())->update($dosen['user_id'], $userData) === false) {
                throw new \RuntimeException('Gagal memperbarui akun user.');
            }
            if ($this->dosen->update($id, $this->dosenData()) === false) {
                throw new \RuntimeException('Gagal memperbarui data dosen.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Dosen::update - ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Data dosen gagal diperbarui. Silakan coba lagi.');
        }

        // Sinkronkan session bila dosen ini sedang login (jarang, tetapi aman)
        if ((int) $dosen['user_id'] === (int) session('user_id')) {
            session()->set(['username' => $userData['username'], 'nama' => $this->dosenData()['nama_dosen']]);
        }

        return redirect()->to(site_url('admin/dosen'))->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $dosen = $this->findOrFail($id);
        $db    = db_connect();

        // FK kelas.dosen_id = RESTRICT -> cek dulu agar pesan error jelas
        $jmlKelas = $db->table('kelas')->where('dosen_id', $id)->countAllResults();
        if ($jmlKelas > 0) {
            return redirect()->to(site_url('admin/dosen'))->with(
                'error',
                "Dosen {$dosen['nama_dosen']} masih mengampu {$jmlKelas} kelas. Pindahkan atau hapus kelas tersebut terlebih dahulu."
            );
        }

        $jmlWali = $db->table('mahasiswa')->where('dosen_wali_id', $id)->countAllResults();

        // Menghapus akun user otomatis menghapus baris dosen (ON DELETE CASCADE);
        // mahasiswa perwalian otomatis dikosongkan dosen walinya (ON DELETE SET NULL).
        (new UserModel())->delete($dosen['user_id']);

        $pesan = 'Data dosen berhasil dihapus.';
        if ($jmlWali > 0) {
            $pesan .= " {$jmlWali} mahasiswa perwalian kini belum memiliki dosen wali.";
        }

        return redirect()->to(site_url('admin/dosen'))->with('success', $pesan);
    }

    // ------------------------------------------------------------------

    private function rules(?array $dosen = null): array
    {
        $id     = $dosen ? (int) $dosen['id'] : null;
        $userId = $dosen ? (int) $dosen['user_id'] : null;

        $uniqNidn  = $id ? "is_unique[dosen.nidn,id,{$id}]" : 'is_unique[dosen.nidn]';
        $uniqEmail = $id ? "is_unique[dosen.email,id,{$id}]" : 'is_unique[dosen.email]';
        $uniqUser  = $userId ? "is_unique[users.username,id,{$userId}]" : 'is_unique[users.username]';

        return [
            'username'         => "required|min_length[3]|max_length[50]|alpha_dash|{$uniqUser}",
            'password'         => $dosen ? 'permit_empty|min_length[6]|max_length[72]' : 'required|min_length[6]|max_length[72]',
            'password_confirm' => $dosen ? 'matches[password]' : 'required|matches[password]',
            'nidn'             => "required|numeric|min_length[8]|max_length[20]|{$uniqNidn}",
            'nama_dosen'       => 'required|min_length[3]|max_length[100]',
            'email'            => "required|valid_email|max_length[100]|{$uniqEmail}",
            'no_hp'            => 'permit_empty|numeric|min_length[8]|max_length[15]',
        ];
    }

    private function dosenData(): array
    {
        $noHp = trim((string) $this->request->getPost('no_hp'));

        return [
            'nidn'       => trim((string) $this->request->getPost('nidn')),
            'nama_dosen' => trim((string) $this->request->getPost('nama_dosen')),
            'email'      => trim((string) $this->request->getPost('email')),
            'no_hp'      => $noHp !== '' ? $noHp : null,
        ];
    }

    private function findOrFail(int $id): array
    {
        $row = $this->dosen->select('dosen.*, users.username')
            ->join('users', 'users.id = dosen.user_id', 'left')
            ->where('dosen.id', $id)
            ->first();

        if (! $row) {
            throw PageNotFoundException::forPageNotFound('Data dosen tidak ditemukan.');
        }

        return $row;
    }
}