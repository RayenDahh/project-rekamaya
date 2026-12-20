<?php
require_once __DIR__ . '/../src/auth.php';

$body     = terimaPostJson();
$username = trim((string) ($body['username'] ?? ''));
$password = trim((string) ($body['password'] ?? ''));
$next     = isset($body['next']) ? (string) $body['next'] : null;

if ($username === '' || $password === '') {
    balasJson(['ok' => false, 'pesan' => 'Username dan Password wajib diisi!'], 422);
}

pastikanUsers();
$user = cariUser(bacaData('users'), $username);

// password_verify tetap dijalankan walau user tidak ada, supaya waktu responsnya sama
$hash  = $user['password'] ?? '$2y$10$GACUa51ac0gRFIor.lrMKuI8wdKAEHLpkOTAFcxFQcQWrbPps9RpK';
$cocok = password_verify($password, $hash) && $user !== null;

if (!$cocok) {
    usleep(300000); // perlambat tebak-tebakan password
    balasJson(['ok' => false, 'pesan' => 'Username atau password salah!'], 401);
}

mulaiSession();
session_regenerate_id(true); // cegah session fixation
$_SESSION['user'] = ['username' => $user['username'], 'role' => $user['role']];

balasJson([
    'ok'       => true,
    'username' => $user['username'],
    'role'     => $user['role'],
    'redirect' => tujuanSetelahLogin($user['role'], $next),
]);
