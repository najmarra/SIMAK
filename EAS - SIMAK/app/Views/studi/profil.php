<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Profil Saya</h3>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Data Mahasiswa</div>
            <div class="card-body">
                <p><strong>NIM:</strong> <?= esc($mhs['nim']) ?></p>
                <p><strong>Nama:</strong> <?= esc($mhs['nama_mahasiswa']) ?></p>
                <p><strong>Jurusan:</strong> <?= esc($mhs['jurusan']) ?></p>
                <p class="mb-0"><strong>Angkatan:</strong> <?= esc($mhs['angkatan']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Dosen Wali</div>
            <div class="card-body">
                <p><strong>Nama:</strong> <?= esc($mhs['nama_dosen'] ?? '-') ?></p>
                <p><strong>NIDN:</strong> <?= esc($mhs['nidn'] ?? '-') ?></p>
                <p><strong>Email:</strong> <?= esc($mhs['email_wali'] ?? '-') ?></p>
                <p class="mb-0"><strong>No. HP:</strong> <?= esc($mhs['hp_wali'] ?? '-') ?></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
