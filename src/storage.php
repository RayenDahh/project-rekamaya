<?php
// Penyimpanan data berbasis file JSON (tanpa database).
// Semua data ada di folder data/, satu file per jenis data (users.json, paket.json, dst).

const DATA_DIR = __DIR__ . '/../data';

function pathData(string $nama): string
{
    // hanya huruf kecil dan underscore, supaya tidak bisa keluar dari folder data/
    if (!preg_match('/^[a-z_]+$/', $nama)) {
        throw new InvalidArgumentException('Nama data tidak valid');
    }
    return DATA_DIR . '/' . $nama . '.json';
}

// Baca data. Kalau file belum ada atau rusak, kembalikan $default.
function bacaData(string $nama, array $default = []): array
{
    $file = pathData($nama);
    if (!is_file($file)) {
        return $default;
    }
    $fp = fopen($file, 'r');
    if (!$fp) {
        return $default;
    }
    flock($fp, LOCK_SH);
    $isi = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    $data = json_decode((string) $isi, true);
    return is_array($data) ? $data : $default;
}

// Baca, ubah, lalu tulis dalam SATU kunci (flock).
// Dipakai untuk operasi yang membaca lalu menulis (misalnya register), supaya dua
// permintaan bersamaan tidak saling menimpa. $callback menerima data lama dan harus
// mengembalikan data baru. Lempar Exception di dalam callback untuk membatalkan.
function ubahData(string $nama, callable $callback, array $default = []): array
{
    if (!is_dir(DATA_DIR) && !mkdir(DATA_DIR, 0775, true) && !is_dir(DATA_DIR)) {
        throw new RuntimeException('Folder data tidak bisa dibuat');
    }
    $fp = fopen(pathData($nama), 'c+');
    if (!$fp) {
        throw new RuntimeException('File data tidak bisa dibuka');
    }
    try {
        flock($fp, LOCK_EX);
        $data = json_decode((string) stream_get_contents($fp), true);
        if (!is_array($data)) {
            $data = $default;
        }

        $baru = $callback($data);

        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($baru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        fflush($fp);
        return $baru;
    } finally {
        flock($fp, LOCK_UN);
        fclose($fp);
    }
}

// Tulis data (menimpa seluruh isi file).
function simpanData(string $nama, array $data): void
{
    ubahData($nama, fn() => $data);
}
