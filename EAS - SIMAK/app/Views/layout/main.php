<?php
/**
 * Layout utama SIMAK.
 * Pemakaian di view anak:
 *   <?= $this->extend('layout/main') ?>
 *   <?= $this->section('content') ?> ... <?= $this->endSection() ?>
 * Variabel opsional dari controller: $title
 */
$role = session('role');
$path = trim(uri_string(), '/');

$menus = [
    'admin' => [
        ['Dashboard',      'dashboard',         'bi-speedometer2'],
        ['Kelola User',    'admin/users',       'bi-person-gear'],
        ['Data Dosen',     'admin/dosen',       'bi-person-workspace'],
        ['Data Mahasiswa', 'admin/mahasiswa',   'bi-mortarboard'],
        ['Mata Kuliah',    'admin/mata-kuliah', 'bi-journal-bookmark'],
        ['Kelas',          'admin/kelas',       'bi-calendar3'],
    ],
    'dosen' => [
        ['Dashboard',        'dashboard',        'bi-speedometer2'],
        ['Kelas & Nilai',    'dosen/kelas',      'bi-journal-check'],
        ['Mahasiswa Wali',   'dosen/perwalian',  'bi-people'],
    ],
    'mahasiswa' => [
        ['Dashboard',      'dashboard',          'bi-speedometer2'],
        ['Profil',         'mahasiswa/profil',   'bi-person-vcard'],
        ['Jadwal Kelas',   'mahasiswa/jadwal',   'bi-calendar-week'],
        ['KHS',            'mahasiswa/khs',      'bi-file-earmark-text'],
    ],
];
$menu = $menus[$role] ?? [['Dashboard', 'dashboard', 'bi-speedometer2']];

$isActive = static function (string $uri) use ($path): bool {
    return $path === $uri || str_starts_with($path, $uri . '/');
};

$roleBadge = ['admin' => 'danger', 'dosen' => 'success', 'mahasiswa' => 'info'][$role] ?? 'secondary';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'SIMAK') ?> - SIMAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; }
        #sidebar { --bs-offcanvas-width: 260px; --bs-offcanvas-bg: #1e293b; --bs-offcanvas-color: #cbd5e1; }
        .sidebar { background: #1e293b; }
        @media (min-width: 992px) {
            .sidebar { width: 260px; flex: 0 0 260px; position: sticky; top: 0; height: 100vh; }
        }
        .sidebar .brand { color: #fff; font-weight: 700; letter-spacing: .5px; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; padding: .6rem .9rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
        .main-wrap { min-width: 0; }
        .stat-icon { width: 52px; height: 52px; display: flex; align-items: center; justify-content: center;
                     border-radius: .75rem; font-size: 1.5rem; }
        @media print {
            .sidebar, .topbar, .no-print, footer { display: none !important; }
            body { background: #fff; }
            .card { border: 0 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- ============ SIDEBAR ============ -->
    <aside class="sidebar">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header border-bottom border-secondary-subtle d-lg-flex">
                <a href="<?= site_url('dashboard') ?>" class="brand fs-4 text-decoration-none" id="sidebarLabel">
                    <i class="bi bi-mortarboard-fill text-primary"></i> SIMAK
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none"
                        data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                <small class="text-uppercase text-secondary fw-semibold mb-2">Menu <?= esc(ucfirst((string) $role)) ?></small>
                <ul class="nav nav-pills flex-column gap-1">
                    <?php foreach ($menu as [$label, $uri, $icon]): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $isActive($uri) ? 'active' : '' ?>" href="<?= site_url($uri) ?>">
                                <i class="bi <?= $icon ?> me-2"></i><?= esc($label) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="mt-auto pt-3 border-top border-secondary-subtle">
                    <a class="nav-link text-danger-emphasis" href="<?= site_url('logout') ?>"
                       onclick="return confirm('Yakin ingin logout?')">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- ============ KONTEN ============ -->
    <div class="flex-grow-1 main-wrap d-flex flex-column min-vh-100">

        <nav class="topbar navbar bg-white border-bottom px-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="d-none d-lg-block text-muted small">Sistem Informasi Manajemen Akademik</span>

            <div class="dropdown ms-auto">
                <a class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle"
                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="me-2 text-end lh-sm">
                        <span class="d-block fw-semibold small"><?= esc(session('nama')) ?></span>
                        <span class="badge text-bg-<?= $roleBadge ?>"><?= esc(ucfirst((string) $role)) ?></span>
                    </span>
                    <i class="bi bi-person-circle fs-3"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><span class="dropdown-item-text small text-muted">Login: <?= esc(session('username')) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </nav>

        <main class="p-3 p-md-4 flex-grow-1">

            <!-- Notifikasi flashdata -->
            <?php
            $flash = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
            foreach ($flash as $key => $class):
                if (session($key)): ?>
                    <div class="alert alert-<?= $class ?> alert-dismissible fade show no-print" role="alert">
                        <?= esc(session($key)) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif;
            endforeach; ?>

            <h1 class="h4 fw-bold mb-4"><?= esc($title ?? '') ?></h1>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="text-center text-muted small py-3 border-top bg-white">
            &copy; <?= date('Y') ?> SIMAK - Sistem Informasi Manajemen Akademik
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>