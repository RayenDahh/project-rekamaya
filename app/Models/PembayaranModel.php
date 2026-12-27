<?php

namespace App\Models;

use DateTime;
use DomainException;
use RuntimeException;

// Aturan tagihan dan bukti pembayaran
class PembayaranModel extends JsonModel
{
    protected string $nama = 'pembayaran';

    public static function hariIni(): string
    {
        return date_create('now', timezone_open('Asia/Jakarta'))->format('Y-m-d');
    }
    // Tagihan dan pembayaran (data/pembayaran.json).
    // Server yang menerbitkan tagihan bulanan dan menghitung status "terlambat",
    // jadi semua perangkat melihat data yang sama.


    public const BAYAR_BELUM    = 'BELUM BAYAR';
    public const BAYAR_MENUNGGU = 'MENUNGGU VERIFIKASI';
    public const BAYAR_LUNAS    = 'LUNAS';
    public const BAYAR_TERLAMBAT = 'TERLAMBAT';
    public const BAYAR_BATAL    = 'DIBATALKAN';

    public const HARI_JATUH_TEMPO = 10; // tagihan bulanan jatuh tempo tanggal 10
    public const TENGGAT_PERTAMA  = 7;  // tagihan pertama: 7 hari sejak terbit

    // Nama metode harus sama dengan Pay.METODE di js/payment.js
    public const METODE_BAYAR = ['Transfer Bank', 'DANA', 'OVO', 'GoPay'];

    // Bukti pembayaran: gambar yang disimpan di data/bukti/ (tidak bisa dibuka langsung dari browser,
    // hanya lewat api/bukti.php yang mengecek hak akses).
    public const BUKTI_MAKS_BYTE = 1500000;
    public const BUKTI_MIME      = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    public const BUKTI_POLA      = '/^PAY-\d{4,}-\d+\.(jpg|png|webp)$/';

    public static function tambahHari(string $ymd, int $n): string
    {
        return (new DateTime($ymd))->modify(($n >= 0 ? '+' : '') . $n . ' days')->format('Y-m-d');
    }

    public static function tambahBulan(string $ym, int $n): string
    {
        return (new DateTime($ym . '-01'))->modify(($n >= 0 ? '+' : '') . $n . ' month')->format('Y-m');
    }

    public static function angkaHarga(string $harga): int
    {
        return (int) preg_replace('/\D+/', '', $harga);
    }

    // Belum bayar otomatis menjadi terlambat kalau lewat jatuh tempo.
    public static function hitungStatusBayar(array $p, string $hariIni): string
    {
        if (in_array($p['status'], [self::BAYAR_LUNAS, self::BAYAR_MENUNGGU, self::BAYAR_BATAL], true)) {
            return $p['status'];
        }
        return $hariIni > $p['jatuhTempo'] ? self::BAYAR_TERLAMBAT : self::BAYAR_BELUM;
    }

    // Fungsi murni (tidak menyentuh file): terbitkan tagihan yang belum ada dan perbarui status.
    // Mengembalikan [data baru, jumlah tagihan baru, apakah ada perubahan].
    public static function sinkronTagihan(array $data, array $pendaftaran, array $paket, string $hariIni): array
    {
        $data    = array_values($data);
        $berubah = false;
        $dibuat  = 0;

        foreach ($data as &$p) {
            $baru = self::hitungStatusBayar($p, $hariIni);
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
            if ($r['status'] !== PendaftaranModel::DISETUJUI) {
                continue;
            }
            // paket sudah dihapus/diganti nama: lebih baik tidak menerbitkan daripada tagihan Rp 0
            if (!isset($hargaPaket[$r['paket']])) {
                continue;
            }
            $harga = $hargaPaket[$r['paket']];

            $periodeAda = [];
            $periodeUser = []; // tagihan pelanggan yang sama, dari pendaftaran mana pun
            foreach ($data as $p) {
                if ((string) $p['idPendaftaran'] === (string) $r['id']) {
                    $periodeAda[$p['periode']] = true;
                }
                if ($p['username'] === $r['username'] && $p['status'] !== 'DIBATALKAN') {
                    $periodeUser[$p['periode']] = true;
                }
            }
            $pertama = !$periodeAda && !$periodeUser;
            $kunci   = array_map('strval', array_keys($periodeAda));
            sort($kunci);
            $awal = $kunci[0] ?? $sekarang;

            for ($ym = $awal; $ym <= $sekarang; $ym = self::tambahBulan($ym, 1)) {
                if (isset($periodeAda[$ym]) || isset($periodeUser[$ym])) {
                    continue;
                }
                $jatuhTempo = $pertama
                    ? self::tambahHari($hariIni, self::TENGGAT_PERTAMA)
                    : sprintf('%s-%02d', $ym, min(self::HARI_JATUH_TEMPO, (int) date('t', strtotime($ym . '-01'))));

                $tagihan = [
                    'id'            => sprintf('PAY-%04d', ++$maks),
                    'idPendaftaran' => $r['id'],
                    'username'      => $r['username'] ?? '',
                    'nama'          => $r['nama'],
                    'paket'         => $r['paket'],
                    'harga'         => $harga,
                    'jumlah'        => self::angkaHarga($harga),
                    'periode'       => $ym,
                    'jatuhTempo'    => $jatuhTempo,
                    'tanggalBayar'  => null,
                    'metode'        => null,
                    'referensi'     => '',
                    'bukti'         => null,
                    'catatan'       => '',
                    'status'        => self::BAYAR_BELUM,
                ];
                $tagihan['status'] = self::hitungStatusBayar($tagihan, $hariIni);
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
    public static function jalankanSinkron(?string $hariIni = null): int
    {
        $hariIni ??= self::hariIni();
        $pendaftaran = (new PendaftaranModel())->semua();
        $paket       = (new PaketModel())->semua();

        [, , $berubah] = self::sinkronTagihan((new self())->semua(), $pendaftaran, $paket, $hariIni);
        if (!$berubah) {
            return 0;
        }
        $total = 0;
        (new self())->ubah(function (array $data) use ($pendaftaran, $paket, $hariIni, &$total) {
            [$baru, $dibuat] = self::sinkronTagihan($data, $pendaftaran, $paket, $hariIni);
            $total = $dibuat;
            return $baru;
        });
        return $total;
    }

    // Admin/owner melihat semua tagihan; pelanggan hanya miliknya.
    public static function pembayaranUntuk(array $user): array
    {
        $semua = array_values((new self())->semua());
        if ($user['role'] === 'user') {
            $semua = array_values(array_filter($semua, fn($p) => ($p['username'] ?? '') === $user['username']));
        }
        return $semua;
    }

    public static function dirBukti(): string
    {
        return WRITEPATH . 'data' . '/bukti';
    }

    // Periksa kiriman bukti (base64, boleh berawalan "data:image/...;base64,").
    // Isi file dicek benar-benar gambar, bukan hanya dari namanya. Mengembalikan [biner, ekstensi].
    public static function periksaBukti(string $b64): array
    {
        $b64 = preg_replace('#^data:[^,]*,#', '', trim($b64));
        if ($b64 === '') {
            throw new DomainException('Bukti pembayaran wajib diunggah.');
        }
        if (strlen($b64) > (int) (self::BUKTI_MAKS_BYTE * 4 / 3) + 16) {
            throw new DomainException('Ukuran bukti terlalu besar (maksimal 1,5 MB).');
        }
        $bin = base64_decode($b64, true);
        if ($bin === false || $bin === '') {
            throw new DomainException('File bukti tidak valid.');
        }
        if (strlen($bin) > self::BUKTI_MAKS_BYTE) {
            throw new DomainException('Ukuran bukti terlalu besar (maksimal 1,5 MB).');
        }
        $info = @getimagesizefromstring($bin);
        if (!$info || !isset(self::BUKTI_MIME[$info['mime']])) {
            throw new DomainException('Bukti harus berupa gambar JPG, PNG, atau WEBP.');
        }
        if ($info[0] > 8000 || $info[1] > 8000) {
            throw new DomainException('Dimensi gambar terlalu besar.');
        }
        return [$bin, self::BUKTI_MIME[$info['mime']]];
    }

    // Simpan file bukti dan kembalikan namanya, mis. PAY-0001-1797800000.jpg
    public static function simpanBukti(string $idTagihan, string $bin, string $ext): string
    {
        $dir = self::dirBukti();
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Folder bukti tidak bisa dibuat');
        }
        $nama = sprintf('%s-%d.%s', $idTagihan, time(), $ext);
        if (file_put_contents($dir . '/' . $nama, $bin, LOCK_EX) === false) {
            throw new RuntimeException('Bukti tidak bisa disimpan');
        }
        return $nama;
    }

    public static function hapusBukti(?string $nama): void
    {
        if ($nama && preg_match(self::BUKTI_POLA, $nama)) {
            @unlink(self::dirBukti() . '/' . $nama);
        }
    }
}
