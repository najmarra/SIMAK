<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD akun user.
 * - Tambah akun: khusus role admin (akun dosen/mahasiswa dibuat lewat menu masing-masing
 *   karena harus punya data profil).
 * - Edit: username & password semua role. Role tidak dapat diubah.
 * - Hapus: hanya akun admin lain (bukan akun sendiri).
 */
class Users extends BaseController
{
    private UserModel $users;

    private array $labels = [
        'username'         => 'Username',
        'password'         => 'Password',
        'password_confirm' => 'Konfirmasi password',
    ];

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        $q    = trim((string) $this->request->getGet('q'));
        $role = (string) $this->request->getGet('role');

        $this->users->select('id, username, role, created_at');
        if ($q !== '') {
            $this->users->like('username', $q);
        }
        if (in_array($role, ['admin', 'dosen', 'mahasiswa'], true)) {
            $this->users->where('role', $role);
        }

        $rows = $this->users->orderBy('role', 'ASC')->orderBy('username', 'ASC')->paginate(10);

        return view('admin/users/index', [
            'title'  => 'Kelola User',
            'users'  => $rows,
            'pager'  => $this->users->pager,
            'offset' => ($this->users->pager->getCurrentPage() - 1) * 10,
            'q'      => $q,
            'role'   => $role,
        ]);
    }

    public function create()
    {
        return view('admin/users/form', [
            'title'  => 'Tambah Akun Admin',
            'user'   => null,
            'action' => site_url('admin/users/store'),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'username'         => 'required|min_length[3]|max_length[50]|alpha_dash|is_unique[users.username]',
            'password'         => 'required|min_length[6]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules, build_messages($rules, $this->labels))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->users->insert([
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
            'role'     => 'admin',
        ]);

        return redirect()->to(site_url('admin/users'))->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = $this->findOrFail($id);

        return view('admin/users/form', [
            'title'  => 'Edit User',
            'user'   => $user,
            'action' => site_url('admin/users/update/' . $id),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $user = $this->findOrFail($id);

        $rules = [
            'username'         => "required|min_length[3]|max_length[50]|alpha_dash|is_unique[users.username,id,{$id}]",
            'password'         => 'permit_empty|min_length[6]|max_length[72]',
            'password_confirm' => 'matches[password]',
        ];

        if (! $this->validate($rules, build_messages($rules, $this->labels))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = ['username' => trim((string) $this->request->getPost('username'))];
        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = $pass; // di-hash oleh UserModel
        }

        $this->users->update($id, $data);

        // Jika yang diedit adalah akun yang sedang login, sinkronkan session
        if ($id === (int) session('user_id')) {
            session()->set('username', $data['username']);
        }

        return redirect()->to(site_url('admin/users'))->with('success', 'Data user berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $user = $this->findOrFail($id);

        if ($id === (int) session('user_id')) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user['role'] !== 'admin') {
            return redirect()->to(site_url('admin/users'))
                ->with('error', 'Akun dosen/mahasiswa harus dihapus lewat menu Data Dosen / Data Mahasiswa.');
        }

        $this->users->delete($id);

        return redirect()->to(site_url('admin/users'))->with('success', 'Akun admin berhasil dihapus.');
    }

    private function findOrFail(int $id): array
    {
        $user = $this->users->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Data user tidak ditemukan.');
        }
        unset($user['password']); // hash tidak perlu dikirim ke view

        return $user;
    }
}