<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$cards = [
    ['Mahasiswa',   $total_mahasiswa, 'bi-mortarboard',       'primary', 'admin/mahasiswa'],
    ['Dosen',       $total_dosen,     'bi-person-workspace',  'success', 'admin/dosen'],
    ['Mata Kuliah', $total_mk,        'bi-journal-bookmark',  'warning', 'admin/mata-kuliah'],
    ['Kelas',       $total_kelas,     'bi-calendar3',         'info',    'admin/kelas'],
];
$sumNilai = array_sum(array_column($distribusi, 'total'));
?>

<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $total, $icon, $color, $link]): ?>
        <div class="col-6 col-xl-3">
            <a href="<?= site_url($link) ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis me-3">
                            <i class="bi <?= $icon ?>"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total <?= esc($label) ?></div>
                            <div class="fs-3 fw-bold text-dark"><?= (int) $total ?></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Mahasiswa per Jurusan</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Jurusan</th><th class="text-end">Jumlah</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($per_jurusan)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: foreach ($per_jurusan as $row): ?>
                        <tr>
                            <td><?= esc($row['jurusan']) ?></td>
                            <td class="text-end"><span class="badge text-bg-primary"><?= (int) $row['total'] ?></span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Distribusi Nilai Huruf</div>
            <div class="card-body">
                <?php if ($sumNilai === 0): ?>
                    <p class="text-muted mb-0">Belum ada nilai yang diinput.</p>
                <?php else: foreach ($distribusi as $row):
                    $persen = round(((int) $row['total'] / $sumNilai) * 100); ?>
                    <div class="d-flex align-items-center mb-2">
                        <span class="fw-semibold me-3" style="width:2rem"><?= esc($row['nilai_huruf']) ?></span>
                        <div class="progress flex-grow-1" style="height: 1.25rem"
                             role="progressbar" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: <?= $persen ?>%"><?= (int) $row['total'] ?></div>
                        </div>
                        <span class="text-muted small ms-3" style="width:3rem"><?= $persen ?>%</span>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>