<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;

class Profil extends BaseController
{
    use DataMahasiswa;

    public function index()
    {
        return view('studi/profil', ['title' => 'Profil Saya', 'mhs' => $this->mahasiswa()]);
    }
}
