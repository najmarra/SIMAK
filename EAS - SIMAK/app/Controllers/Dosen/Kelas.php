<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\NilaiModel;

class Kelas extends BaseController
{
    use DataDosen;

    public function index()
    {
        $dosen = $this->dosen();
        $kelas = db_connect()->table('kelas')
            ->select('kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, COUNT(nilai.id) AS jumlah_mhs')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('nilai', 'nilai.kelas_id = kelas.id', 'left')
            ->where('kelas.dosen_id', $dosen['id'])
            ->groupBy('kelas.id, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->orderBy('kelas.kode_kelas', 'ASC')
            ->get()->getResultArray();

        return view('perkuliahan/kelas', ['title' => 'Kelas Diampu', 'dosen' => $dosen, 'kelas' => $kelas]);
    }

    public function detail(int $kelasId)
    {
        $kelas = $this->kelasSaya($kelasId);
        $model = new NilaiModel();

        // Mahasiswa yang belum punya nilai di kelas ini
        $sudah   = array_column($model->pesertaKelas($kelasId), 'mahasiswa_id');
        $builder = db_connect()->table('mahasiswa')->orderBy('nim', 'ASC');
        if ($sudah !== []) {
            $builder->whereNotIn('id', $sudah);
        }

        return view('perkuliahan/nilai', [
            'title'   => 'Input Nilai',
            'kelas'   => $kelas,
            'peserta' => $model->pesertaKelas($kelasId),
            'calon'   => $builder->get()->getResultArray(),
        ]);
    }
}
