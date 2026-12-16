<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Mahasiswa Perwalian</h3>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th></tr>
        </thead>
        <tbody>
        <?php foreach ($mahasiswa as $m): ?>
            <tr>
                <td><?= esc($m['nim']) ?></td>
                <td><?= esc($m['nama_mahasiswa']) ?></td>
                <td><?= esc($m['jurusan']) ?></td>
                <td><?= esc($m['angkatan']) ?></td>
            </tr>
        <?php endforeach ?>
        <?php if ($mahasiswa === []): ?>
            <tr><td colspan="4" class="text-center text-muted">Belum ada mahasiswa perwalian.</td></tr>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
