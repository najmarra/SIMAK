<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $edit = $user !== null; ?>
<div class="row">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="<?= $action ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <?php if ($edit): ?>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <div><span class="badge text-bg-secondary fs-6"><?= esc(ucfirst($user['role'])) ?></span></div>
                            <div class="form-text">Role tidak dapat diubah setelah akun dibuat.</div>
                        </div>
                    <?php endif; ?>

                    <?= ui_field('username', 'Username', old('username', $user['username'] ?? ''), $errors, [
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

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                        <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>