<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Halaman::tampil/index');
foreach (['index', 'login', 'register'] as $hal) {
    $routes->get("{$hal}.html", "Halaman::tampil/{$hal}");
}

$routes->post('api/login', 'Auth::login');
$routes->post('api/register', 'Auth::register');
$routes->post('api/logout', 'Auth::logout');
$routes->get('api/me', 'Auth::me');
$routes->get('api/paket', 'Paket::index');
$routes->post('api/paket', 'Paket::ubah');

$routes->get('api/pembayaran', 'Pembayaran::index', ['filter' => 'role:admin,owner,user']);
$routes->post('api/pembayaran', 'Pembayaran::proses', ['filter' => 'role:admin,user']);
$routes->get('api/bukti', 'Pembayaran::bukti', ['filter' => 'role:admin,owner,user']);

// halaman terlindungi
foreach (['admin' => 'admin', 'owner' => 'owner', 'pembayaran' => 'user', 'daftar' => 'user'] as $hal => $role) {
    $routes->get("{$hal}.html", "Halaman::tampil/{$hal}", ['filter' => "role:{$role}"]);
}

$routes->get('api/pendaftaran', 'Pendaftaran::index', ['filter' => 'role:admin,owner,user']);
$routes->post('api/pendaftaran', 'Pendaftaran::proses', ['filter' => 'role:admin,user']);
$routes->get('api/pelanggan', 'Pelanggan::index', ['filter' => 'role:admin,owner']);
$routes->post('api/pelanggan', 'Pelanggan::proses', ['filter' => 'role:admin']);
$routes->get('api/users', 'Users::index', ['filter' => 'role:admin']);
$routes->post('api/users', 'Users::hapus', ['filter' => 'role:admin']);

$routes->get('password.html', 'Halaman::tampil/password', ['filter' => 'role:admin,owner,user']);
$routes->post('api/password', 'Users::password', ['filter' => 'role:admin,owner,user']);
