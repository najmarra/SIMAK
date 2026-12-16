<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('dosen/kelas') ?>" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>
<h3 class="mb-1">Nilai Kelas <?= esc($kelas['kode_kelas']) ?></h3>
<p class="text-muted"><?= esc($kelas['kode_mk']) ?> - <?= esc($kelas['nama_mk']) ?> (<?= esc($kelas['sks']) ?> SKS)</p>

<?php if (session('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach ?>
    </div>
<?php endif ?>

<div class="card mb-4">
    <div class="card-header">Input Nilai Baru</div>
    <div class="card-body">
        <form method="post" action="<?= site_url('dosen/nilai/simpan') ?>" class="row g-2">
            <?= csrf_field() ?>
            <input type="hidden" name="kelas_id" value="<?= esc($kelas['id']) ?>">
            <div class="col-md-7">
                <select name="mahasiswa_id" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($calon as $c): ?>
                        <option value="<?= esc($c['id']) ?>" <?= old('mahasiswa_id') == $c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['nim']) ?> - <?= esc($c['nama_mahasiswa']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="nilai_angka" class="form-control" min="0" max="100" step="0.01"
                       placeholder="Nilai 0-100" value="<?= esc(old('nilai_angka') ?? '') ?>" required>
            </div>
            <div class="col-md-2"><button class="btn btn-success w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr><th>NIM</th><th>Nama</th><th>Nilai Angka</th><th>Huruf</th></tr>
        </thead>
        <tbody>
        <?php foreach ($peserta as $p): ?>
            <tr>
                <td><?= esc($p['nim']) ?></td>
                <td><?= esc($p['nama_mahasiswa']) ?></td>
                <td>
                    <form method="post" action="<?= site_url('dosen/nilai/simpan') ?>" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kelas_id" value="<?= esc($kelas['id']) ?>">
                        <input type="hidden" name="mahasiswa_id" value="<?= esc($p['mahasiswa_id']) ?>">
                        <input type="number" name="nilai_angka" class="form-control form-control-sm" style="min-width:90px"
                               min="0" max="100" step="0.01" value="<?= esc($p['nilai_angka'] ?? '') ?>" required>
                        <button class="btn btn-sm btn-primary">Simpan</button>
                    </form>
                </td>
                <td><span class="badge bg-secondary"><?= esc($p['nilai_huruf'] ?? '-') ?></span></td>
            </tr>
        <?php endforeach ?>
        <?php if ($peserta === []): ?>
            <tr><td colspan="4" class="text-center text-muted">Belum ada nilai di kelas ini.</td></tr>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
