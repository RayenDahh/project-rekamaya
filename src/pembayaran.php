<?php
// Tagihan dan pembayaran (data/pembayaran.json).
// Server yang menerbitkan tagihan bulanan dan menghitung status "terlambat",
// jadi semua perangkat melihat data yang sama.

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/util.php';
require_once __DIR__ . '/paket.php';
require_once __DIR__ . '/pendaftaran.php';

const BAYAR_BELUM    = 'BELUM BAYAR';
const BAYAR_MENUNGGU = 'MENUNGGU VERIFIKASI';
const BAYAR_LUNAS    = 'LUNAS';
const BAYAR_TERLAMBAT = 'TERLAMBAT';
const BAYAR_BATAL    = 'DIBATALKAN';

const HARI_JATUH_TEMPO = 10; // tagihan bulanan jatuh tempo tanggal 10
const TENGGAT_PERTAMA  = 7;  // tagihan pertama: 7 hari sejak terbit

// Nama metode harus sama dengan Pay.METODE di js/payment.js
const METODE_BAYAR = ['Transfer Bank', 'DANA', 'OVO', 'GoPay'];

function tambahHari(string $ymd, int $n): string
{
    return (new DateTime($ymd))->modify(($n >= 0 ? '+' : '') . $n . ' days')->format('Y-m-d');
}

function tambahBulan(string $ym, int $n): string
{
    return (new DateTime($ym . '-01'))->modify(($n >= 0 ? '+' : '') . $n . ' month')->format('Y-m');
}

function angkaHarga(string $harga): int
{
    return (int) preg_replace('/\D+/', '', $harga);
}

// Belum bayar otomatis menjadi terlambat kalau lewat jatuh tempo.
function hitungStatusBayar(array $p, string $hariIni): string
{
    if (in_array($p['status'], [BAYAR_LUNAS, BAYAR_MENUNGGU, BAYAR_BATAL], true)) {
        return $p['status'];
    }
    return $hariIni > $p['jatuhTempo'] ? BAYAR_TERLAMBAT : BAYAR_BELUM;
}

// Fungsi murni (tidak menyentuh file): terbitkan tagihan yang belum ada dan perbarui status.
// Mengembalikan [data baru, jumlah tagihan baru, apakah ada perubahan].
function sinkronTagihan(array $data, array $pendaftaran, array $paket, string $hariIni): array
{
    $data    = array_values($data);
    $berubah = false;
    $dibuat  = 0;

    foreach ($data as &$p) {
        $baru = hitungStatusBayar($p, $hariIni);
        if ($baru !== $p['status']) {
            $p['status'] = $baru;
            $berubah = true;
        }
    }
    unset($p);

    $hargaPaket = [];
    foreach ($paket as $x) {
        $hargaPaket[$x['nama']] = $x['harga'];
    }

    $sekarang = substr($hariIni, 0, 7);
    $maks = 0;
    foreach ($data as $p) {
        $maks = max($maks, (int) preg_replace('/\D+/', '', (string) $p['id']));
    }

    foreach ($pendaftaran as $r) {
        if ($r['status'] !== STATUS_DISETUJUI) {
            continue;
        }
        // paket sudah dihapus/diganti nama: lebih baik tidak menerbitkan daripada tagihan Rp 0
        if (!isset($hargaPaket[$r['paket']])) {
            continue;
        }
        $harga = $hargaPaket[$r['paket']];

        $periodeAda = [];
        foreach ($data as $p) {
            if ((string) $p['idPendaftaran'] === (string) $r['id']) {
                $periodeAda[$p['periode']] = true;
            }
        }
        $pertama = !$periodeAda;
        if ($pertama) {
            $awal = $sekarang;
        } else {
            $kunci = array_map('strval', array_keys($periodeAda));
            sort($kunci);
            $awal = $kunci[0];
        }

        for ($ym = $awal; $ym <= $sekarang; $ym = tambahBulan($ym, 1)) {
            if (isset($periodeAda[$ym])) {
                continue;
            }
            $jatuhTempo = $pertama
                ? tambahHari($hariIni, TENGGAT_PERTAMA)
                : sprintf('%s-%02d', $ym, min(HARI_JATUH_TEMPO, (int) date('t', strtotime($ym . '-01'))));

            $tagihan = [
                'id'            => sprintf('PAY-%04d', ++$maks),
                'idPendaftaran' => $r['id'],
                'username'      => $r['username'] ?? '',
                'nama'          => $r['nama'],
                'paket'         => $r['paket'],
                'harga'         => $harga,
                'jumlah'        => angkaHarga($harga),
                'periode'       => $ym,
                'jatuhTempo'    => $jatuhTempo,
                'tanggalBayar'  => null,
                'metode'        => null,
                'referensi'     => '',
                'catatan'       => '',
                'status'        => BAYAR_BELUM,
            ];
            $tagihan['status'] = hitungStatusBayar($tagihan, $hariIni);
            $data[] = $tagihan;
            $periodeAda[$ym] = true;
            $dibuat++;
            $berubah = true;
        }
    }
    return [$data, $dibuat, $berubah];
}

// Terbitkan tagihan baru dan perbarui status di file. Hanya menulis kalau memang ada perubahan,
// supaya membuka halaman tidak selalu mengunci dan menulis ulang file.
function jalankanSinkron(?string $hariIni = null): int
{
    $hariIni ??= date('Y-m-d');
    $pendaftaran = bacaPendaftaran();
    $paket       = bacaPaket();

    [, , $berubah] = sinkronTagihan(bacaData('pembayaran'), $pendaftaran, $paket, $hariIni);
    if (!$berubah) {
        return 0;
    }
    $total = 0;
    ubahData('pembayaran', function (array $data) use ($pendaftaran, $paket, $hariIni, &$total) {
        [$baru, $dibuat] = sinkronTagihan($data, $pendaftaran, $paket, $hariIni);
        $total = $dibuat;
        return $baru;
    });
    return $total;
}

// Admin/owner melihat semua tagihan; pelanggan hanya miliknya.
function pembayaranUntuk(array $user): array
{
    $semua = array_values(bacaData('pembayaran'));
    if ($user['role'] === 'user') {
        $semua = array_values(array_filter($semua, fn($p) => ($p['username'] ?? '') === $user['username']));
    }
    return $semua;
}
