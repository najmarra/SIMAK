<?php

/**
 * Helper akademik SIMAK.
 * Pemakaian: helper('akademik');
 */

if (! function_exists('konversi_huruf')) {
    /**
     * Konversi nilai angka (0-100) ke nilai huruf.
     * A >= 85, AB >= 80, B >= 75, BC >= 70, C >= 60, D >= 50, E < 50
     */
    function konversi_huruf($angka): ?string
    {
        if ($angka === null || $angka === '' || ! is_numeric($angka)) {
            return null;
        }

        $angka = (float) $angka;

        if ($angka >= 85) return 'A';
        if ($angka >= 80) return 'AB';
        if ($angka >= 75) return 'B';
        if ($angka >= 70) return 'BC';
        if ($angka >= 60) return 'C';
        if ($angka >= 50) return 'D';

        return 'E';
    }
}

if (! function_exists('bobot_huruf')) {
    /**
     * Bobot (angka mutu) per nilai huruf.
     */
    function bobot_huruf(?string $huruf): float
    {
        return match ($huruf) {
            'A'  => 4.0,
            'AB' => 3.5,
            'B'  => 3.0,
            'BC' => 2.5,
            'C'  => 2.0,
            'D'  => 1.0,
            default => 0.0,
        };
    }
}

if (! function_exists('hitung_ipk')) {
    /**
     * Hitung IP/IPK dari daftar baris yang memiliki kunci 'sks' dan 'nilai_huruf'.
     * Baris tanpa nilai_huruf diabaikan.
     *
     * @return array{ip: float, total_sks: int, total_mutu: float}
     */
    function hitung_ipk(array $rows): array
    {
        $totalSks  = 0;
        $totalMutu = 0.0;

        foreach ($rows as $r) {
            if (empty($r['nilai_huruf'])) {
                continue;
            }
            $sks        = (int) $r['sks'];
            $totalSks  += $sks;
            $totalMutu += $sks * bobot_huruf($r['nilai_huruf']);
        }

        return [
            'ip'         => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.0,
            'total_sks'  => $totalSks,
            'total_mutu' => $totalMutu,
        ];
    }
}