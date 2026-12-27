<?php
// Data pendaftaran layanan (data/pendaftaran.json).

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/util.php';
require_once __DIR__ . '/paket.php';
require_once __DIR__ . '/pelanggan.php';

const STATUS_MENUNGGU  = 'Menunggu Approval';
const STATUS_DISETUJUI = 'Disetujui';
const STATUS_DITOLAK   = 'Ditolak';

function bacaPendaftaran(): array
{
    return array_values(bacaData('pendaftaran'));
}

// Validasi isi form pendaftaran. Lempar DomainException kalau tidak valid.
function bersihkanPendaftaran(array $in): array
{
    $nama    = trim((string) ($in['nama'] ?? ''));
    $alamat  = trim((string) ($in['alamat'] ?? ''));
    $paket   = (string) ($in['paket'] ?? '');
    $telepon = normalisasiNomor((string) ($in['telepon'] ?? ''));

    if ($nama === '' || $alamat === '' || $paket === '' || $telepon === '') {
        throw new DomainException('Semua data wajib diisi!');
    }
    if (panjang($nama) > 80 || panjang($alamat) > 200) {
        throw new DomainException('Teks terlalu panjang.');
    }
    if ($telepon === null) {
        throw new DomainException('Nomor telepon tidak valid.');
    }
    if (!namaPaketAda($paket)) {
        throw new DomainException('Paket tidak ditemukan.');
    }
    return ['nama' => $nama, 'alamat' => $alamat, 'telepon' => $telepon, 'paket' => $paket];
}
