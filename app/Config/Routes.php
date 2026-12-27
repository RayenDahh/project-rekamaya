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

$routes->get('daftar.html', 'Halaman::daftar', ['filter' => 'role:user']);
$routes->get('api/pendaftaran', 'Pendaftaran::index', ['filter' => 'role:admin,owner,user']);
$routes->post('api/pendaftaran', 'Pendaftaran::kirim', ['filter' => 'role:user']);

$routes->get('admin.html', 'Halaman::admin', ['filter' => 'role:admin']);
$routes->post('api/pendaftaran/proses', 'Pendaftaran::proses', ['filter' => 'role:admin']);
