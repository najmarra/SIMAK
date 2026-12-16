<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <form method="get" action="<?= site_url('admin/dosen') ?>" class="row g-2">
                    <div class="col-8 col-sm-6">
                        <input type="text" name="q" class="form-control" placeholder="Cari nama / NIDN / email..."
                               value="<?= esc($q, 'attr') ?>">
                    </div>
                    <div class="col-4 col-sm-3">
                        <button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Cari</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-auto">
                <a href="<?= site_url('admin/dosen/create') ?>" class="btn btn-primary w-100">
                    <i class="bi bi-plus-lg"></i> Tambah Dosen
                </a>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">No</th><th>NIDN</th><th>Nama Dosen</th><th>Email</th>
                    <th>No. HP</th><th>Username</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
            <?php else: foreach ($rows as $i => $d): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= esc($d['nidn']) ?></td>
                    <td><?= esc($d['nama_dosen']) ?></td>
                    <td><?= esc($d['email']) ?></td>
                    <td><?= esc($d['no_hp'] ?? '-') ?></td>
                    <td><?= esc($d['username'] ?? '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url('admin/dosen/edit/' . (int) $d['id']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="<?= site_url('admin/dosen/delete/' . (int) $d['id']) ?>" method="post" class="d-inline"
                              onsubmit="return confirm(<?= esc(json_encode('Hapus dosen ' . $d['nama_dosen'] . '? Akun loginnya juga akan dihapus.'), 'attr') ?>)">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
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