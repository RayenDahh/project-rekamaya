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

foreach (['pendaftaran', 'pelanggan', 'users', 'pembayaran', 'bukti'] as $nama) {
    $routes->match(['GET', 'POST'], "api/{$nama}", "Api::{$nama}");
}

// halaman terlindungi
foreach (['admin' => 'admin', 'owner' => 'owner', 'pembayaran' => 'user', 'daftar' => 'user'] as $hal => $role) {
    $routes->get("{$hal}.html", "Halaman::tampil/{$hal}", ['filter' => "role:{$role}"]);
}
