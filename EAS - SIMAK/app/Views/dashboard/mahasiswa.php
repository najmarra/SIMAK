<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php if (! $profil): ?>
    <div class="alert alert-warning">Data profil mahasiswa untuk akun ini belum dibuat. Hubungi administrator.</div>
<?php else: ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Profil Singkat</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8"><?= esc($profil['nama_mahasiswa']) ?></dd>
                    <dt class="col-sm-4">NIM</dt><dd class="col-sm-8"><?= esc($profil['nim']) ?></dd>
                    <dt class="col-sm-4">Jurusan</dt><dd class="col-sm-8"><?= esc($profil['jurusan']) ?></dd>
                    <dt class="col-sm-4">Angkatan</dt><dd class="col-sm-8"><?= esc($profil['angkatan']) ?></dd>
                    <dt class="col-sm-4">Dosen Wali</dt>
                    <dd class="col-sm-8 mb-0"><?= esc($profil['dosen_wali'] ?? 'Belum ditentukan') ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="row g-3 h-100">
            <?php
            $cards = [
                ['IPK',             number_format((float) $ipk, 2), 'bi-award',        'primary'],
                ['SKS Ditempuh',    $total_sks,                     'bi-layers',       'success'],
                ['Kelas Diambil',   $total_kelas,                   'bi-journal-text', 'info'],
            ];
            foreach ($cards as [$label, $val, $icon, $color]): ?>
                <div class="col-12 col-sm-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis mx-auto mb-2">
                                <i class="bi <?= $icon ?>"></i>
                            </div>
                            <div class="fs-3 fw-bold"><?= esc($val) ?></div>
                            <div class="text-muted small"><?= esc($label) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Jadwal Kelas Saya</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Hari</th><th>Jam</th><th>Mata Kuliah</th><th>SKS</th><th>Ruangan</th><th>Dosen</th></tr>
            </thead>
            <tbody>
            <?php if (empty($jadwal)): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">Anda belum terdaftar di kelas manapun.</td></tr>
            <?php else: foreach ($jadwal as $j): ?>
                <tr>
                    <td><?= esc($j['hari']) ?></td>
                    <td><?= esc(substr($j['jam_mulai'], 0, 5)) ?>&ndash;<?= esc(substr($j['jam_selesai'], 0, 5)) ?></td>
                    <td><?= esc($j['nama_mk']) ?> <small class="text-muted">(<?= esc($j['kode_kelas']) ?>)</small></td>
                    <td><?= (int) $j['sks'] ?></td>
                    <td><?= esc($j['ruangan']) ?></td>
                    <td><?= esc($j['nama_dosen']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection() ?>