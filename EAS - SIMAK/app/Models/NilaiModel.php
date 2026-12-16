<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table         = 'nilai';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'kelas_id', 'nilai_angka', 'nilai_huruf'];
    protected $useTimestamps = false;

    public const BOBOT = [
        'A' => 4.0, 'AB' => 3.5, 'B' => 3.0, 'BC' => 2.5,
        'C' => 2.0, 'D' => 1.0, 'E' => 0.0,
    ];

    // Ubah batas nilai di sini jika aturan kampus berbeda
    public static function konversiHuruf(float $angka): string
    {
        return match (true) {
            $angka >= 85 => 'A',
            $angka >= 80 => 'AB',
            $angka >= 70 => 'B',
            $angka >= 65 => 'BC',
            $angka >= 60 => 'C',
            $angka >= 50 => 'D',
            default      => 'E',
        };
    }

    public function pesertaKelas(int $kelasId): array
    {
        return $this->select('nilai.*, mahasiswa.nim, mahasiswa.nama_mahasiswa')
            ->join('mahasiswa', 'mahasiswa.id = nilai.mahasiswa_id')
            ->where('nilai.kelas_id', $kelasId)
            ->orderBy('mahasiswa.nim', 'ASC')
            ->findAll();
    }

    public function studiMahasiswa(int $mahasiswaId, ?int $semester = null): array
    {
        $this->select('nilai.nilai_angka, nilai.nilai_huruf, mata_kuliah.kode_mk, mata_kuliah.nama_mk,
                mata_kuliah.sks, mata_kuliah.semester, kelas.kode_kelas, kelas.hari,
                kelas.jam_mulai, kelas.jam_selesai, kelas.ruangan, dosen.nama_dosen')
            ->join('kelas', 'kelas.id = nilai.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mata_kuliah_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->where('nilai.mahasiswa_id', $mahasiswaId);

        if ($semester !== null) {
            $this->where('mata_kuliah.semester', $semester);
        }

        return $this->orderBy('mata_kuliah.semester', 'ASC')
            ->orderBy('mata_kuliah.kode_mk', 'ASC')
            ->findAll();
    }

    /** Total SKS dan indeks prestasi (rata-rata berbobot SKS) */
    public static function rekap(array $baris): array
    {
        $sks = 0;
        $mutu = 0.0;
        foreach ($baris as $b) {
            $sks  += (int) $b['sks'];
            $mutu += (self::BOBOT[$b['nilai_huruf']] ?? 0) * (int) $b['sks'];
        }

        return ['sks' => $sks, 'mutu' => $mutu, 'ip' => $sks > 0 ? $mutu / $sks : 0.0];
    }
}
