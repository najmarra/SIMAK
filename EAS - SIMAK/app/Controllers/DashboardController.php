<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;

class DashboardController extends BaseController
{
    public function index()
    {
        helper('akademik');

        $role = session('role');
        $db   = db_connect();

        $data = match ($role) {
            'admin'     => $this->dataAdmin($db),
            'dosen'     => $this->dataDosen($db, (int) session('profil_id')),
            'mahasiswa' => $this->dataMahasiswa($db, (int) session('profil_id')),
            default     => null,
        };

        if ($data === null) {
            session()->destroy();
            return redirect()->to(site_url('login'))->with('error', 'Role tidak dikenali.');
        }

        $data['title'] = 'Dashboard';

        return view('dashboard/' . $role, $data);
    }

    // ------------------------------------------------------------------
    // ADMIN
    // ------------------------------------------------------------------
    private function dataAdmin(BaseConnection $db): array
    {
        $perJurusan = $db->table('mahasiswa')
            ->select('jurusan, COUNT(*) AS total')
            ->groupBy('jurusan')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();

        $distribusiNilai = $db->table('nilai')
            ->select('nilai_huruf, COUNT(*) AS total')
            ->where('nilai_huruf IS NOT NULL')
            ->groupBy('nilai_huruf')
            ->orderBy('nilai_huruf', 'ASC')
            ->get()->getResultArray();

        return [
            'total_mahasiswa' => $db->table('mahasiswa')->countAllResults(),
            'total_dosen'     => $db->table('dosen')->countAllResults(),
            'total_mk'        => $db->table('mata_kuliah')->countAllResults(),
            'total_kelas'     => $db->table('kelas')->countAllResults(),
            'per_jurusan'     => $perJurusan,
            'distribusi'      => $distribusiNilai,
        ];
    }

    // ------------------------------------------------------------------
    // DOSEN
    // ------------------------------------------------------------------
    private function dataDosen(BaseConnection $db, int $dosenId): array
    {
        $kelas = $db->table('kelas k')
            ->select('k.id, k.kode_kelas, k.hari, k.jam_mulai, k.jam_selesai, k.ruangan, mk.nama_mk, mk.sks, '
                . 'COUNT(n.id) AS jml_mhs, COUNT(n.nilai_angka) AS sudah_dinilai', false)
            ->join('mata_kuliah mk', 'mk.id = k.mata_kuliah_id')
            ->join('nilai n', 'n.kelas_id = k.id', 'left')
            ->where('k.dosen_id', $dosenId)
            ->groupBy('k.id, mk.id')
            ->orderBy("FIELD(k.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')", '', false)
            ->orderBy('k.jam_mulai', 'ASC')
            ->get()->getResultArray();

        $belumDinilai = 0;
        foreach ($kelas as $k) {
            $belumDinilai += ((int) $k['jml_mhs'] - (int) $k['sudah_dinilai']);
        }

        return [
            'kelas'          => $kelas,
            'total_kelas'    => count($kelas),
            'total_perwalian'=> $db->table('mahasiswa')->where('dosen_wali_id', $dosenId)->countAllResults(),
            'belum_dinilai'  => $belumDinilai,
        ];
    }

    // ------------------------------------------------------------------
    // MAHASISWA
    // ------------------------------------------------------------------
    private function dataMahasiswa(BaseConnection $db, int $mhsId): array
    {
        $profil = $db->table('mahasiswa m')
            ->select('m.nim, m.nama_mahasiswa, m.jurusan, m.angkatan, d.nama_dosen AS dosen_wali')
            ->join('dosen d', 'd.id = m.dosen_wali_id', 'left')
            ->where('m.id', $mhsId)
            ->get()->getRowArray();

        $jadwal = $db->table('nilai n')
            ->select('k.kode_kelas, k.hari, k.jam_mulai, k.jam_selesai, k.ruangan, '
                . 'mk.nama_mk, mk.sks, d.nama_dosen, n.nilai_huruf', false)
            ->join('kelas k', 'k.id = n.kelas_id')
            ->join('mata_kuliah mk', 'mk.id = k.mata_kuliah_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->where('n.mahasiswa_id', $mhsId)
            ->orderBy("FIELD(k.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')", '', false)
            ->orderBy('k.jam_mulai', 'ASC')
            ->get()->getResultArray();

        $ipk = hitung_ipk($jadwal);

        return [
            'profil'      => $profil,
            'jadwal'      => $jadwal,
            'total_kelas' => count($jadwal),
            'ipk'         => $ipk['ip'],
            'total_sks'   => $ipk['total_sks'],
        ];
    }
}