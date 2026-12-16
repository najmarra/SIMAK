<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<style>
    /* Saat dicetak, hanya area KHS yang tampil */
    @media print {
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible; }
        #area-cetak { position: absolute; left: 0; top: 0; width: 100%; }
        @page { size: A4; margin: 15mm; }
    }
</style>

<div class="d-flex flex-wrap gap-2 justify-content-between mb-3 d-print-none">
    <form method="get" action="<?= site_url('mahasiswa/khs') ?>">
        <select name="semester" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Semester</option>
            <?php foreach ($daftarSemester as $s): ?>
                <option value="<?= esc($s) ?>" <?= $semester === (int) $s ? 'selected' : '' ?>>Semester <?= esc($s) ?></option>
            <?php endforeach ?>
        </select>
    </form>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak KHS</button>
</div>

<div id="area-cetak">
    <div class="text-center mb-3">
        <h4 class="mb-0">KARTU HASIL STUDI (KHS)</h4>
        <div><?= $semester ? 'Semester ' . esc($semester) : 'Semua Semester' ?></div>
    </div>

    <table class="table table-sm table-borderless w-auto">
        <tr><td>NIM</td><td>: <?= esc($mhs['nim']) ?></td></tr>
        <tr><td>Nama</td><td>: <?= esc($mhs['nama_mahasiswa']) ?></td></tr>
        <tr><td>Jurusan / Angkatan</td><td>: <?= esc($mhs['jurusan']) ?> / <?= esc($mhs['angkatan']) ?></td></tr>
        <tr><td>Dosen Wali</td><td>: <?= esc($mhs['nama_dosen'] ?? '-') ?></td></tr>
    </table>

    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Huruf</th><th>Bobot x SKS</th></tr>
            </thead>
            <tbody>
            <?php foreach ($nilai as $i => $n): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($n['kode_mk']) ?></td>
                    <td><?= esc($n['nama_mk']) ?></td>
                    <td><?= esc($n['sks']) ?></td>
                    <td><?= esc($n['nilai_angka']) ?></td>
                    <td><?= esc($n['nilai_huruf']) ?></td>
                    <td><?= number_format((\App\Models\NilaiModel::BOBOT[$n['nilai_huruf']] ?? 0) * $n['sks'], 2) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if ($nilai === []): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada nilai.</td></tr>
            <?php endif ?>
            </tbody>
            <tfoot>
                <tr><th colspan="3">Total</th><th><?= $rekap['sks'] ?></th><th colspan="2"></th><th><?= number_format($rekap['mutu'], 2) ?></th></tr>
            </tfoot>
        </table>
    </div>

    <?php if ($semester): ?><p class="mb-0"><strong>IP Semester:</strong> <?= number_format($rekap['ip'], 2) ?></p><?php endif ?>
    <p><strong>IPK:</strong> <?= number_format($kumulatif['ip'], 2) ?></p>

    <div class="d-flex justify-content-end mt-4">
        <div class="text-center">
            <div>Dicetak: <?= date('d-m-Y') ?></div>
            <div>Dosen Wali,</div>
            <br><br><br>
            <div class="text-decoration-underline"><?= esc($mhs['nama_dosen'] ?? '-') ?></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
