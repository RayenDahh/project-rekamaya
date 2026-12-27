<?php
require_once __DIR__ . '/storage.php';

// Balasan JSON "dilempar" ke controller supaya dikirim lewat Response CI4
class Balasan extends Exception
{
    public function __construct(public array $data, public int $kode) { parent::__construct(); }
}
function balasJson(array $data, int $kode = 200): never { throw new Balasan($data, $kode); }
function userSekarang(): ?array { return session()->get('user'); }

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
