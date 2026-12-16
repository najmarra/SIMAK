<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $edit = $dosen !== null; ?>
<form action="<?= $action ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Data Dosen</div>
                <div class="card-body">
                    <?= ui_field('nidn', 'NIDN', old('nidn', $dosen['nidn'] ?? ''), $errors, [
                        'required' => true,
                        'attrs'    => ['maxlength' => 20, 'inputmode' => 'numeric'],
                    ]) ?>
                    <?= ui_field('nama_dosen', 'Nama Dosen', old('nama_dosen', $dosen['nama_dosen'] ?? ''), $errors, [
                        'required' => true,
                        'attrs'    => ['maxlength' => 100],
                    ]) ?>
                    <?= ui_field('email', 'Email', old('email', $dosen['email'] ?? ''), $errors, [
                        'type'     => 'email',
                        'required' => true,
                        'attrs'    => ['maxlength' => 100],
                    ]) ?>
                    <?= ui_field('no_hp', 'No. HP', old('no_hp', $dosen['no_hp'] ?? ''), $errors, [
                        'hint'  => 'Opsional, hanya angka (8-15 digit).',
                        'attrs' => ['maxlength' => 15, 'inputmode' => 'numeric'],
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Akun Login</div>
                <div class="card-body">
                    <?= ui_field('username', 'Username', old('username', $dosen['username'] ?? ''), $errors, [
                        'required' => true,
                        'attrs'    => ['maxlength' => 50, 'autocomplete' => 'off'],
                        'hint'     => 'Huruf, angka, tanda hubung (-) atau garis bawah (_).',
                    ]) ?>
                    <?= ui_field('password', 'Password', '', $errors, [
                        'type'     => 'password',
                        'required' => ! $edit,
                        'attrs'    => ['autocomplete' => 'new-password'],
                        'hint'     => $edit ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 6 karakter.',
                    ]) ?>
                    <?= ui_field('password_confirm', 'Konfirmasi Password', '', $errors, [
                        'type'     => 'password',
                        'required' => ! $edit,
                        'attrs'    => ['autocomplete' => 'new-password'],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= site_url('admin/dosen') ?>" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>