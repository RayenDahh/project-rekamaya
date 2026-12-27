<?php
require_once __DIR__ . '/../src/auth.php';

$body     = terimaPostJson();
$username = trim((string) ($body['username'] ?? ''));
$password = trim((string) ($body['password'] ?? ''));
$next     = isset($body['next']) ? (string) $body['next'] : null;

if ($username === '' || $password === '') {
    balasJson(['ok' => false, 'pesan' => 'Username dan Password wajib diisi!'], 422);
}

// maksimal 5 percobaan per akun, lalu dikunci 5 menit
$kunci   = 'u:' . strtolower($username);
$dikunci = false;
ubahData('percobaan', function (array $data) use ($kunci, &$dikunci) {
    // catatan lebih tua dari 5 menit dibuang
    $data = array_filter($data, static fn ($c) => $c['waktu'] > time() - 300);
    $n    = $data[$kunci]['n'] ?? 0;
    if ($n >= 5) {
        $dikunci = true;
    } else {
        $data[$kunci] = ['n' => $n + 1, 'waktu' => time()];
    }

    return $data;
});
if ($dikunci) {
    balasJson(['ok' => false, 'pesan' => 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.'], 429);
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

ubahData('percobaan', static function (array $data) use ($kunci) {
    unset($data[$kunci]);

    return $data;
});

mulaiSession();
session_regenerate_id(true); // cegah session fixation
$_SESSION['user'] = ['username' => $user['username'], 'role' => $user['role']];

balasJson([
    'ok'       => true,
    'username' => $user['username'],
    'role'     => $user['role'],
    'redirect' => tujuanSetelahLogin($user['role'], $next),
]);
