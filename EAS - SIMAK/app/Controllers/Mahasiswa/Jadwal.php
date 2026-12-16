<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\NilaiModel;

class Jadwal extends BaseController
{
    use DataMahasiswa;

    public function index()
    {
        $mhs = $this->mahasiswa();

        return view('studi/jadwal', [
            'title'  => 'Jadwal Kuliah',
            'jadwal' => (new NilaiModel())->studiMahasiswa((int) $mhs['id']),
        ]);
    }
}
