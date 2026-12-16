<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$cards = [
    ['Kelas Diampu',       $total_kelas,      'bi-journal-check',  'primary'],
    ['Mahasiswa Perwalian', $total_perwalian, 'bi-people',         'success'],
    ['Nilai Belum Diisi',  $belum_dinilai,    'bi-hourglass-split','warning'],
];
?>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $total, $icon, $color]): ?>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis me-3">
                        <i class="bi <?= $icon ?>"></i>
                    </div>
                    <div>
                        <div class="text-muted small"><?= esc($label) ?></div>
                        <div class="fs-3 fw-bold"><?= (int) $total ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Kelas yang Anda Ampu</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Jadwal</th><th>Ruangan</th>
                    <th class="text-center">Mhs</th><th class="text-center">Sudah Dinilai</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($kelas)): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">Anda belum mengampu kelas.</td></tr>
            <?php else: foreach ($kelas as $k): ?>
                <tr>
                    <td><?= esc($k['kode_kelas']) ?></td>
                    <td><?= esc($k['nama_mk']) ?></td>
                    <td><?= (int) $k['sks'] ?></td>
                    <td><?= esc($k['hari']) ?>, <?= esc(substr($k['jam_mulai'], 0, 5)) ?>&ndash;<?= esc(substr($k['jam_selesai'], 0, 5)) ?></td>
                    <td><?= esc($k['ruangan']) ?></td>
                    <td class="text-center"><?= (int) $k['jml_mhs'] ?></td>
                    <td class="text-center">
                        <span class="badge text-bg-<?= (int) $k['sudah_dinilai'] === (int) $k['jml_mhs'] ? 'success' : 'warning' ?>">
                            <?= (int) $k['sudah_dinilai'] ?>/<?= (int) $k['jml_mhs'] ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="<?= site_url('dosen/kelas/' . (int) $k['id']) ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil-square"></i> Nilai
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>