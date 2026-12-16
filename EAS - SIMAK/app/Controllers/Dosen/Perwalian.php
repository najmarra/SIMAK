<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;

class Perwalian extends BaseController
{
    use DataDosen;

    public function index()
    {
        $mahasiswa = db_connect()->table('mahasiswa')
            ->where('dosen_wali_id', $this->dosen()['id'])
            ->orderBy('nim', 'ASC')
            ->get()->getResultArray();

        return view('perkuliahan/perwalian', ['title' => 'Mahasiswa Perwalian', 'mahasiswa' => $mahasiswa]);
    }
}
