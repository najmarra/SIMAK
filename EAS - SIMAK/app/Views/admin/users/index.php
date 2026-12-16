<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <form method="get" action="<?= site_url('admin/users') ?>" class="row g-2">
                    <div class="col-12 col-sm-5">
                        <input type="text" name="q" class="form-control" placeholder="Cari username..."
                               value="<?= esc($q, 'attr') ?>">
                    </div>
                    <div class="col-8 col-sm-4">
                        <select name="role" class="form-select">
                            <option value="">Semua role</option>
                            <?php foreach (['admin', 'dosen', 'mahasiswa'] as $r): ?>
                                <option value="<?= $r ?>" <?= $role === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-4 col-sm-3">
                        <button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Cari</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-auto">
                <a href="<?= site_url('admin/users/create') ?>" class="btn btn-primary w-100">
                    <i class="bi bi-plus-lg"></i> Tambah Admin
                </a>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th style="width:60px">No</th><th>Username</th><th>Role</th><th>Dibuat</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
            <?php else: foreach ($users as $i => $u):
                $badge = ['admin' => 'danger', 'dosen' => 'success', 'mahasiswa' => 'info'][$u['role']] ?? 'secondary';
                $self  = (int) $u['id'] === (int) session('user_id');
                $bisaHapus = $u['role'] === 'admin' && ! $self; ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= esc($u['username']) ?> <?= $self ? '<span class="badge text-bg-light border">Anda</span>' : '' ?></td>
                    <td><span class="badge text-bg-<?= $badge ?>"><?= esc(ucfirst($u['role'])) ?></span></td>
                    <td class="text-muted small"><?= esc($u['created_at']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url('admin/users/edit/' . (int) $u['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <?php if ($bisaHapus): ?>
                            <form action="<?= site_url('admin/users/delete/' . (int) $u['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm(<?= esc(json_encode('Hapus akun ' . $u['username'] . '?'), 'attr') ?>)">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager->getPageCount() > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-end">
            <?= $pager->links('default', 'bootstrap5') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>