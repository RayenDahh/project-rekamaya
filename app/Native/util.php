<?php
// Fungsi kecil yang dipakai banyak file.

date_default_timezone_set('Asia/Jakarta');

// Hitung karakter (bukan byte) tanpa butuh ekstensi mbstring.
function panjang(string $s): int
{
    return preg_match_all('/./us', $s) ?: 0;
}

// Rapikan nomor telepon/WhatsApp: hanya angka, awalan 0 diganti 62.
// Hasil kosong ('') kalau input kosong; null kalau bukan nomor yang masuk akal.
function normalisasiNomor(string $in): ?string
{
    $n = preg_replace('/\D+/', '', $in);
    if ($n === '') {
        return '';
    }
    $n = preg_replace('/^0/', '62', $n);
    return preg_match('/^\d{9,15}$/', $n) ? $n : null;
}

// ID baru yang unik di dalam $list. Berbasis waktu (milidetik) karena laporan owner
// memakai id pendaftaran sebagai tanggal daftar.
function idBaru(array $list): int
{
    $maks = $list ? max(array_map(fn($r) => (int) ($r['id'] ?? 0), $list)) : 0;
    return max((int) round(microtime(true) * 1000), $maks + 1);
}

function tanggalSekarang(): string
{
    return date('j/n/Y H.i.s');
}
