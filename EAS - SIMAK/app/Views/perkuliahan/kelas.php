<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-1">Kelas Diampu</h3>
<p class="text-muted"><?= esc($dosen['nama_dosen']) ?> (NIDN <?= esc($dosen['nidn']) ?>)</p>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr><th>Kelas</th><th>Mata Kuliah</th><th>SKS</th><th>Jadwal</th><th>Ruangan</th><th>Mahasiswa</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($kelas as $k): ?>
            <tr>
                <td><?= esc($k['kode_kelas']) ?></td>
                <td><?= esc($k['kode_mk']) ?> - <?= esc($k['nama_mk']) ?></td>
                <td><?= esc($k['sks']) ?></td>
                <td><?= esc($k['hari']) ?>, <?= esc(substr($k['jam_mulai'], 0, 5)) ?>-<?= esc(substr($k['jam_selesai'], 0, 5)) ?></td>
                <td><?= esc($k['ruangan']) ?></td>
                <td><?= esc($k['jumlah_mhs']) ?></td>
                <td><a class="btn btn-sm btn-primary" href="<?= site_url('dosen/kelas/' . $k['id']) ?>">Kelola Nilai</a></td>
            </tr>
        <?php endforeach ?>
        <?php if ($kelas === []): ?>
            <tr><td colspan="7" class="text-center text-muted">Belum ada kelas yang diampu.</td></tr>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
