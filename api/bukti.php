<?php
// Menampilkan gambar bukti pembayaran:  api/bukti.php?id=PAY-0001
// Boleh dibuka oleh admin, owner (hanya melihat), dan pelanggan pemilik tagihan itu.
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/pembayaran.php';

$user = wajibRole('admin', 'owner', 'user');
$id   = (string) ($_GET['id'] ?? '');

$tagihan = null;
foreach (bacaData('pembayaran') as $p) {
    if ($p['id'] === $id) {
        $tagihan = $p;
        break;
    }
}
// tagihan orang lain diperlakukan seperti tidak ada
if (!$tagihan || ($user['role'] === 'user' && ($tagihan['username'] ?? '') !== $user['username'])) {
    http_response_code(404);
    exit('Bukti tidak ditemukan.');
}

$nama = (string) ($tagihan['bukti'] ?? '');
$file = dirBukti() . '/' . $nama;
if (!preg_match(BUKTI_POLA, $nama) || !is_file($file)) {
    http_response_code(404);
    exit('Bukti tidak ditemukan.');
}

$tipe = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][pathinfo($nama, PATHINFO_EXTENSION)];
header('Content-Type: ' . $tipe);
header('Content-Length: ' . filesize($file));
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Cache-Control: private, no-cache');
readfile($file);
