<?php

namespace App\Models;

class PelangganModel extends JsonModel
{
    protected string $nama = 'pelanggan';

    // id 0 = pelanggan baru. false kalau id tidak ditemukan
    public function simpan(int $id, array $data): bool
    {
        $ok = $id === 0;
        $this->ubah(function (array $list) use ($id, $data, &$ok) {
            if ($id === 0) {
                $list[] = ['id' => $this->idBaru()] + $data;
            }
            foreach ($list as $i => $p) {
                if ($p['id'] === $id) {
                    $list[$i] = array_merge($p, $data);
                    $ok       = true;
                }
            }

            return $list;
        });

        return $ok;
    }

    public function dariPendaftaran(array $r): void
    {
        $lama = array_column($this->semua(), 'id', 'username');
        $this->simpan($lama[$r['username']] ?? 0, [
            'username' => $r['username'], 'nama' => $r['nama'], 'alamat' => $r['alamat'],
            'wa' => $r['telepon'], 'paket' => $r['paket'], 'status' => 'Aktif',
        ]);
    }
}
