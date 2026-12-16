<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('login');
$routes->setAutoRoute(false); // semua rute wajib didaftarkan eksplisit (lebih aman)

// ---------------------------------------------------------
// Publik (tanpa filter)
// ---------------------------------------------------------
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout');

// ---------------------------------------------------------
// Semua user yang sudah login
// ---------------------------------------------------------
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// ---------------------------------------------------------
// ADMIN  -> filter "auth:admin"
// Pola CRUD sama untuk tiap modul:
//   GET  admin/{modul}               -> index
//   GET  admin/{modul}/create        -> create
//   POST admin/{modul}/store         -> store
//   GET  admin/{modul}/edit/(:num)   -> edit
//   POST admin/{modul}/update/(:num) -> update
//   POST admin/{modul}/delete/(:num) -> delete
// Controller dibuat bertahap (Tahap 4); sebelum dibuat, URL-nya menghasilkan 404.
// ---------------------------------------------------------
$routes->group('admin', [
    'namespace' => 'App\Controllers\Admin',
    'filter'    => 'auth:admin',
], static function ($routes) {
    $modul = [
        'users'       => 'Users',
        'dosen'       => 'Dosen',
        'mahasiswa'   => 'Mahasiswa',
        'mata-kuliah' => 'MataKuliah',
        'kelas'       => 'Kelas',
    ];

    foreach ($modul as $uri => $controller) {
        $routes->get($uri, $controller . '::index');
        $routes->get($uri . '/create', $controller . '::create');
        $routes->post($uri . '/store', $controller . '::store');
        $routes->get($uri . '/edit/(:num)', $controller . '::edit/$1');
        $routes->post($uri . '/update/(:num)', $controller . '::update/$1');
        $routes->post($uri . '/delete/(:num)', $controller . '::delete/$1');
    }
});

// ---------------------------------------------------------
// DOSEN -> filter "auth:dosen"  (dikerjakan di Tahap 5)
// ---------------------------------------------------------
$routes->group('dosen', [
   'namespace' => 'App\Controllers\Dosen',
    'filter'    => 'auth:dosen',
], static function ($routes) {
    $routes->get('kelas', 'Kelas::index');
    $routes->get('kelas/(:num)', 'Kelas::detail/$1');
    $routes->post('nilai/simpan', 'Nilai::simpan');
    $routes->get('perwalian', 'Perwalian::index');
});



// ---------------------------------------------------------
// MAHASISWA -> filter "auth:mahasiswa"  (dikerjakan di Tahap 5)
// ---------------------------------------------------------
$routes->group('mahasiswa', [
    'namespace' => 'App\Controllers\Mahasiswa',
    'filter'    => 'auth:mahasiswa',
], static function ($routes) {
    $routes->get('profil', 'Profil::index');
   $routes->get('jadwal', 'Jadwal::index');
    $routes->get('khs', 'Khs::index');
});

