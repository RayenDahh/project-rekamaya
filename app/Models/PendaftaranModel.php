<?php

namespace App\Models;

class PendaftaranModel extends JsonModel
{
    public const MENUNGGU  = 'Menunggu Approval';
    public const DISETUJUI = 'Disetujui';
    public const DITOLAK   = 'Ditolak';

    protected string $nama = 'pendaftaran';

    // Kembalikan pesan penolakan, atau null kalau berhasil disimpan
    public function ajukan(string $username, array $data): ?string
    {
        $tolak = null;
        $this->ubah(function (array $list) use ($username, $data, &$tolak) {
            foreach ($list as $r) {
                if ($r['username'] === $username && $r['status'] !== self::DITOLAK) {
                    $tolak = $r['status'] === self::MENUNGGU
                        ? 'Pendaftaran Anda sebelumnya masih menunggu persetujuan admin.'
                        : 'Anda sudah terdaftar sebagai pelanggan. Untuk mengganti paket, hubungi admin.';

                    return $list;
                }
            }
            $list[] = ['id' => $this->idBaru(), 'username' => $username] + $data
                + ['status' => self::MENUNGGU, 'tanggal' => date_create('now', timezone_open('Asia/Jakarta'))->format('j/n/Y H.i.s')];

            return $list;
        });

        return $tolak;
    }

    // Ubah status yang masih menunggu; kembalikan datanya, atau null kalau tidak bisa
    public function putuskan(int $id, string $status, string $alasan = ''): ?array
    {
        $hasil = null;
        $this->ubah(static function (array $list) use ($id, $status, $alasan, &$hasil) {
            foreach ($list as $i => $r) {
                if ($r['id'] === $id && $r['status'] === self::MENUNGGU) {
                    $list[$i]['status'] = $status;
                    $list[$i]['alasan'] = $alasan;
                    $hasil              = $list[$i];
                }
            }

            return $list;
        });

        return $hasil;
    }
}
