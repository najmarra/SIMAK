<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Jadwal Kuliah</h3>
<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr><th>Hari</th><th>Jam</th><th>Kelas</th><th>Mata Kuliah</th><th>Dosen</th><th>Ruangan</th></tr>
        </thead>
        <tbody>
        <?php foreach ($jadwal as $j): ?>
            <tr>
                <td><?= esc($j['hari']) ?></td>
                <td><?= esc(substr($j['jam_mulai'], 0, 5)) ?>-<?= esc(substr($j['jam_selesai'], 0, 5)) ?></td>
                <td><?= esc($j['kode_kelas']) ?></td>
                <td><?= esc($j['nama_mk']) ?></td>
                <td><?= esc($j['nama_dosen']) ?></td>
                <td><?= esc($j['ruangan']) ?></td>
            </tr>
        <?php endforeach ?>
        <?php if ($jadwal === []): ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada kelas yang diambil.</td></tr>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
