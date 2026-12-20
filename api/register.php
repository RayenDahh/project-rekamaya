<?php
require_once __DIR__ . '/../src/auth.php';

$body     = terimaPostJson();
$username = trim((string) ($body['username'] ?? ''));
$password = trim((string) ($body['password'] ?? ''));
$konfirm  = trim((string) ($body['confirmPassword'] ?? ''));

if ($username === '' || $password === '' || $konfirm === '') {
    balasJson(['ok' => false, 'pesan' => 'Username, Password, dan Konfirmasi Password wajib diisi!'], 422);
}
if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
    balasJson(['ok' => false, 'pesan' => 'Username 3-30 karakter, hanya huruf, angka, titik, dan underscore.'], 422);
}
if (strlen($password) < 6) {
    balasJson(['ok' => false, 'pesan' => 'Password minimal 6 karakter!'], 422);
}
if ($password !== $konfirm) {
    balasJson(['ok' => false, 'pesan' => 'Konfirmasi password tidak sama!'], 422);
}
if (in_array(strtolower($username), ['admin', 'owner'], true)) {
    balasJson(['ok' => false, 'pesan' => 'Username tersebut tidak diperbolehkan!'], 422);
}

pastikanUsers();

try {
    // pengecekan username dan penulisan dilakukan dalam satu kunci file
    ubahData('users', function (array $users) use ($username, $password) {
        if (cariUser($users, $username) !== null) {
            throw new DomainException('Username sudah digunakan!');
        }
        $users[] = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'user', // role selalu 'user' untuk registrasi publik
        ];
        return $users;
    });
} catch (DomainException $e) {
    balasJson(['ok' => false, 'pesan' => $e->getMessage()], 409);
}

balasJson(['ok' => true, 'pesan' => 'Registrasi berhasil! Silakan login.']);
