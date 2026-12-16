<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Proteksi login + Role-Based Access Control.
 *
 * Pemakaian di Routes.php:
 *   ['filter' => 'auth']              -> cukup sudah login
 *   ['filter' => 'auth:admin']        -> hanya admin
 *   ['filter' => 'auth:admin,dosen']  -> admin ATAU dosen
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Belum login -> ke halaman login
        if (! $session->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Sudah login, tetapi role tidak diizinkan -> kembali ke dashboard
        if (! empty($arguments) && ! in_array($session->get('role'), $arguments, true)) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        return null; // lolos
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak dipakai
    }
}