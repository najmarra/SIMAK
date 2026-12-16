<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * GET /login
     */
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login');
    }

    /**
     * POST /login
     */
    public function attempt()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[6]|max_length[255]',
        ];

        $messages = [
            'username' => [
                'required'   => 'Username wajib diisi.',
                'min_length' => 'Username minimal 3 karakter.',
                'max_length' => 'Username maksimal 50 karakter.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // Query Builder via Model -> otomatis memakai prepared/escaped query
        $user = (new UserModel())->where('username', $username)->first();

        // Pesan sengaja sama agar tidak membocorkan apakah username terdaftar
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }

        // Ambil profil sesuai role (nama tampilan + id profil)
        $profilId = null;
        $nama     = $user['username'];
        $db       = db_connect();

        if ($user['role'] === 'dosen') {
            $row = $db->table('dosen')->select('id, nama_dosen')
                ->where('user_id', $user['id'])->get()->getRowArray();
            if ($row) {
                $profilId = (int) $row['id'];
                $nama     = $row['nama_dosen'];
            }
        } elseif ($user['role'] === 'mahasiswa') {
            $row = $db->table('mahasiswa')->select('id, nama_mahasiswa')
                ->where('user_id', $user['id'])->get()->getRowArray();
            if ($row) {
                $profilId = (int) $row['id'];
                $nama     = $row['nama_mahasiswa'];
            }
        } else {
            $nama = 'Administrator';
        }

        // Ganti session ID setelah login (mencegah session fixation)
        $session = session();
        $session->regenerate(true);
        $session->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'username'   => $user['username'],
            'role'       => $user['role'],
            'profil_id'  => $profilId,   // dosen.id / mahasiswa.id (null untuk admin)
            'nama'       => $nama,
        ]);

        return redirect()->to(site_url('dashboard'))
            ->with('success', 'Selamat datang, ' . $nama . '!');
    }

    /**
     * GET /logout
     */
    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))
            ->with('success', 'Anda telah berhasil logout.');
    }
}