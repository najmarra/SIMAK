<?php

namespace App\Controllers\Mahasiswa;

use CodeIgniter\Exceptions\PageNotFoundException;

/** Dipakai bersama oleh controller modul Mahasiswa */
trait DataMahasiswa
{
    private function mahasiswa(): array
    {
        $mhs = db_connect()->table('mahasiswa')
            ->select('mahasiswa.*, dosen.nama_dosen, dosen.nidn, dosen.email AS email_wali, dosen.no_hp AS hp_wali')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.user_id', session('user_id'))
            ->get()->getRowArray();

        if (! $mhs) {
            throw PageNotFoundException::forPageNotFound('Akun ini belum terhubung ke data mahasiswa.');
        }

        return $mhs;
    }
}
