<?php
// Login, session, dan akun bawaan.

require_once __DIR__ . '/storage.php';

function mulaiSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,          // hilang saat browser ditutup
            'path'     => '/',
            'httponly' => true,       // tidak bisa dibaca JavaScript
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// Kirim balasan JSON lalu hentikan skrip.
function balasJson(array $data, int $kode = 200): never
{
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Hanya terima POST dengan body JSON. Ini sekaligus perlindungan dasar CSRF,
// karena form dari situs lain tidak bisa mengirim Content-Type: application/json.
function terimaPostJson(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        balasJson(['ok' => false, 'pesan' => 'Metode harus POST'], 405);
    }
    $tipe = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($tipe, 'application/json') !== 0) {
        balasJson(['ok' => false, 'pesan' => 'Permintaan tidak valid'], 415);
    }
    $body = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($body)) {
        balasJson(['ok' => false, 'pesan' => 'Data tidak valid'], 400);
    }
    return $body;
}

// Buat users.json berisi akun admin dan owner kalau filenya belum ada.
// Password akun bawaan ini hanya untuk demo/pembelajaran; ganti sebelum dipakai sungguhan.
function pastikanUsers(): void
{
    if (is_file(DATA_DIR . '/users.json')) {
        return;
    }
    ubahData('users', function (array $users) {
        if ($users) {
            return $users;
        }
        return [
            ['username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin'],
            ['username' => 'owner', 'password' => password_hash('owner123', PASSWORD_DEFAULT), 'role' => 'owner'],
        ];
    });
}

function cariUser(array $users, string $username): ?array
{
    foreach ($users as $u) {
        if (strtolower($u['username']) === strtolower($username)) {
            return $u;
        }
    }
    return null;
}

// Pengguna yang sedang login (dari session), atau null.
function userSekarang(): ?array
{
    mulaiSession();
    return $_SESSION['user'] ?? null;
}

// Halaman tujuan setelah login. Parameter ?next= hanya boleh ke file .html di folder ini.
function tujuanSetelahLogin(string $role, ?string $next): string
{
    if ($role === 'admin') {
        return 'admin.html';
    }
    if ($role === 'owner') {
        return 'owner.html';
    }
    if ($next && preg_match('/^[a-z0-9_-]+\.html(\?[a-z0-9_%.=&+-]*)?$/i', $next)) {
        return $next;
    }
    return 'index.html';
}

// Pastikan yang mengakses sudah login dan punya salah satu role yang diizinkan.
// Kalau tidak, kirim 401/403 dan hentikan skrip. Mengembalikan data user dari session.
function wajibRole(string ...$role): array
{
    $user = userSekarang();
    if (!$user) {
        balasJson(['ok' => false, 'pesan' => 'Silakan login terlebih dahulu.'], 401);
    }
    if (!in_array($user['role'], $role, true)) {
        balasJson(['ok' => false, 'pesan' => 'Akses ditolak.'], 403);
    }
    return $user;
}
