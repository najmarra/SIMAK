<?php

namespace App\Controllers\Dosen;

use CodeIgniter\Exceptions\PageNotFoundException;

/** Dipakai bersama oleh controller modul Dosen */
trait DataDosen
{
    private function dosen(): array
    {
        $dosen = db_connect()->table('dosen')->where('user_id', session('user_id'))->get()->getRowArray();

        if (! $dosen) {
            throw PageNotFoundException::forPageNotFound('Akun ini belum terhubung ke data dosen.');
        }

        return $dosen;
    }

    /** Hanya mengembalikan kelas milik dosen yang sedang login */
    private function kelasSaya(int $kelasId): array
    {
        $kelas = db_connect()->table('kelas')
            ->select('kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->where('kelas.id', $kelasId)
            ->where('kelas.dosen_id', $this->dosen()['id'])
            ->get()->getRowArray();

        if (! $kelas) {
            throw PageNotFoundException::forPageNotFound('Kelas tidak ditemukan.');
        }

        return $kelas;
    }
}
