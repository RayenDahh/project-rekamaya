<?php
// Data paket internet (data/paket.json).

require_once __DIR__ . '/storage.php';

// Paket awal, dipakai hanya saat paket.json belum ada.
function paketBawaan(): array
{
    return [
        ['id' => 1, 'nama' => 'Lite 10 Mbps', 'speed' => '10 Mbps', 'harga' => 'Rp 100.000', 'populer' => true,
         'deskripsi' => 'Untuk kebutuhan dasar',
         'fitur' => ['Cocok untuk 1–5 perangkat', 'Browsing & media sosial lancar', 'IP Dinamis']],
        ['id' => 2, 'nama' => 'Home 15 Mbps', 'speed' => '15 Mbps', 'harga' => 'Rp 150.000', 'populer' => false,
         'deskripsi' => 'Untuk keluarga kecil',
         'fitur' => ['Cocok untuk 1–10 perangkat', 'Streaming HD & video call lancar', 'IP Dinamis']],
        ['id' => 3, 'nama' => 'Stream 20 Mbps', 'speed' => '20 Mbps', 'harga' => 'Rp 200.000', 'populer' => false,
         'deskripsi' => 'Untuk kebutuhan premium',
         'fitur' => ['Streaming 4K & gaming lancar', 'Cocok untuk 10–15 perangkat, WFH & online meeting', 'IP Dinamis']],
        ['id' => 4, 'nama' => 'Max 30 Mbps', 'speed' => '30 Mbps', 'harga' => 'Rp 280.000', 'populer' => false,
         'deskripsi' => 'Untuk kebutuhan intensif',
         'fitur' => ['Streaming 4K, gaming & upload lebih maksimal', 'Cocok untuk 1–20 perangkat & aktivitas online tanpa hambatan', 'IP Dinamis']],
    ];
}

function bacaPaket(): array
{
    if (!is_file(DATA_DIR . '/paket.json')) {
        // buat file awal; kalau dua permintaan datang bersamaan, hanya satu yang mengisi
        ubahData('paket', fn(array $p) => $p ?: paketBawaan());
    }
    return array_values(bacaData('paket'));
}

function panjang(string $s): int
{
    // hitung karakter (bukan byte) tanpa butuh ekstensi mbstring
    return preg_match_all('/./us', $s) ?: 0;
}

// Validasi dan rapikan data paket dari klien. Lempar DomainException kalau tidak valid.
function bersihkanPaket(array $in): array
{
    $nama      = trim((string) ($in['nama'] ?? ''));
    $speed     = trim((string) ($in['speed'] ?? ''));
    $harga     = trim((string) ($in['harga'] ?? ''));
    $deskripsi = trim((string) ($in['deskripsi'] ?? ''));

    if ($nama === '' || $speed === '' || $harga === '') {
        throw new DomainException('Nama, kecepatan, dan harga wajib diisi.');
    }
    if (panjang($nama) > 60 || panjang($speed) > 30 || panjang($harga) > 30 || panjang($deskripsi) > 150) {
        throw new DomainException('Teks terlalu panjang.');
    }
    if (!preg_match('/\d/', $harga)) {
        throw new DomainException('Harga harus berisi angka, contoh: Rp 150.000');
    }

    $fitur = [];
    foreach ((array) ($in['fitur'] ?? []) as $f) {
        $f = trim((string) $f);
        if ($f === '') {
            continue;
        }
        if (panjang($f) > 120) {
            throw new DomainException('Satu fitur maksimal 120 karakter.');
        }
        $fitur[] = $f;
    }
    if (count($fitur) > 10) {
        throw new DomainException('Fitur maksimal 10 baris.');
    }

    return [
        'nama'      => $nama,
        'speed'     => $speed,
        'harga'     => $harga,
        'deskripsi' => $deskripsi,
        'fitur'     => $fitur,
        'populer'   => !empty($in['populer']),
    ];
}
