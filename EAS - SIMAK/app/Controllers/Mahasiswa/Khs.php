<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\NilaiModel;

class Khs extends BaseController
{
    use DataMahasiswa;

    public function index()
    {
        $mhs      = $this->mahasiswa();
        $model    = new NilaiModel();
        $semua    = $model->studiMahasiswa((int) $mhs['id']);
        $daftar   = array_unique(array_column($semua, 'semester'));
        $semester = (int) $this->request->getGet('semester') ?: null;
        $baris    = $semester === null
            ? $semua
            : array_values(array_filter($semua, static fn ($b) => (int) $b['semester'] === $semester));

        return view('studi/khs', [
            'title'          => 'Kartu Hasil Studi',
            'mhs'            => $mhs,
            'nilai'          => $baris,
            'semester'       => $semester,
            'daftarSemester' => $daftar,
            'rekap'          => NilaiModel::rekap($baris),
            'kumulatif'      => NilaiModel::rekap($semua),
        ]);
    }
}
