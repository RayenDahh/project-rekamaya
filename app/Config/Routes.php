<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static fn () => redirect()->to(base_url('index.html')));

$routes->post('api/login', 'Auth::login');
$routes->post('api/register', 'Auth::register');
$routes->post('api/logout', 'Auth::logout');
$routes->get('api/me', 'Auth::me');
$routes->get('api/paket', 'Paket::index');
$routes->post('api/paket', 'Paket::ubah');

foreach (['pembayaran', 'bukti'] as $nama) {
    $routes->match(['GET', 'POST'], "api/{$nama}", "Api::{$nama}");
}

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
