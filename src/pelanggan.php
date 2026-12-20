<?php
// Data pelanggan (data/pelanggan.json). Pelanggan muncul otomatis saat pendaftaran disetujui,
// dan admin juga bisa menambah/mengubah/menghapusnya manual.

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/util.php';
require_once __DIR__ . '/paket.php';

function bacaPelanggan(): array
{
    return array_values(bacaData('pelanggan'));
}

function namaPaketAda(string $nama): bool
{
    foreach (bacaPaket() as $p) {
        if ($p['nama'] === $nama) {
            return true;
        }
    }
    return false;
}

// Validasi data pelanggan dari form admin. Lempar DomainException kalau tidak valid.
function bersihkanPelanggan(array $in): array
{
    $nama   = trim((string) ($in['nama'] ?? ''));
    $alamat = trim((string) ($in['alamat'] ?? ''));
    $paket  = (string) ($in['paket'] ?? '');
    $status = (string) ($in['status'] ?? 'Aktif');
    $wa     = normalisasiNomor((string) ($in['wa'] ?? ''));

    if ($nama === '' || $alamat === '' || $paket === '') {
        throw new DomainException('Nama, Alamat, dan Paket wajib diisi.');
    }
    if (panjang($nama) > 80 || panjang($alamat) > 200) {
        throw new DomainException('Teks terlalu panjang.');
    }
    if ($wa === null) {
        throw new DomainException('Nomor WhatsApp tidak valid.');
    }
    if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
        throw new DomainException('Status tidak valid.');
    }
    if (!namaPaketAda($paket)) {
        throw new DomainException('Paket tidak ditemukan.');
    }
    return ['nama' => $nama, 'alamat' => $alamat, 'wa' => $wa, 'paket' => $paket, 'status' => $status];
}

// Dipanggil saat pendaftaran disetujui: perbarui pelanggan milik username itu, atau buat baru.
function upsertPelangganDariPendaftaran(array $r): void
{
    ubahData('pelanggan', function (array $list) use ($r) {
        $list = array_values($list);
        $data = [
            'nama'   => $r['nama'],
            'alamat' => $r['alamat'],
            'wa'     => $r['telepon'],
            'paket'  => $r['paket'],
            'status' => 'Aktif',
        ];
        foreach ($list as &$p) {
            if (isset($p['username']) && $p['username'] === $r['username']) {
                $p = array_merge($p, $data);
                return $list;
            }
        }
        unset($p);
        $list[] = ['id' => idBaru($list), 'username' => $r['username']] + $data;
        return $list;
    });
}
