<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends ApiController
{
    public function index()
    {
        return $this->ok(['pelanggan' => (new PelangganModel())->semua()]);
    }

    public function proses()
    {
        if (($body = $this->body()) === null) {
            return $this->gagal('Permintaan tidak valid', 415);
        }
        $model = new PelangganModel();

        if (($body['aksi'] ?? '') === 'hapus') {
            return $model->hapus('id', (int) ($body['id'] ?? 0))
                ? $this->index()
                : $this->gagal('Pelanggan tidak ditemukan.');
        }

        $in = (array) ($body['pelanggan'] ?? []) + ['status' => 'Aktif', 'wa' => ''];
        if (! $this->validateData($in, [
            'nama'   => 'required|max_length[80]',
            'alamat' => 'required|max_length[200]',
            'paket'  => 'required',
            'status' => 'in_list[Aktif,Nonaktif]',
        ])) {
            return $this->gagal('Nama, Alamat, dan Paket wajib diisi dengan benar.');
        }
        $wa = $this->nomor((string) $in['wa']);
        if ($wa === null) {
            return $this->gagal('Nomor WhatsApp tidak valid.');
        }
        if (! $this->paketAda($in['paket'])) {
            return $this->gagal('Paket tidak ditemukan.');
        }

        $data = ['nama' => trim($in['nama']), 'alamat' => trim($in['alamat']), 'wa' => $wa,
            'paket' => $in['paket'], 'status' => $in['status']];

        return $model->simpan((int) ($in['id'] ?? 0), $data)
            ? $this->index()
            : $this->gagal('Pelanggan tidak ditemukan.');
    }
}
