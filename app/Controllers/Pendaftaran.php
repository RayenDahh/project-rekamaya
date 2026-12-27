<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\PendaftaranModel;

class Pendaftaran extends ApiController
{
    public function index()
    {
        $list = (new PendaftaranModel())->semua();
        if ($this->role() === 'user') {
            $saya = session()->get('user')['username'];
            $list = array_values(array_filter($list, static fn ($r) => $r['username'] === $saya));
        }

        return $this->ok(['pendaftaran' => $list]);
    }

    public function proses()
    {
        if (($body = $this->body()) === null) {
            return $this->gagal('Permintaan tidak valid', 415);
        }
        $aksi = $body['aksi'] ?? '';
        if ($aksi === 'kirim') {
            return $this->kirim($body);
        }
        if ($this->role() !== 'admin') {
            return $this->gagal('Akses ditolak.', 403);
        }

        $model = new PendaftaranModel();
        $id    = (int) ($body['id'] ?? 0);

        if ($aksi === 'hapus') {
            return $model->hapus('id', $id)
                ? $this->ok(['pendaftaran' => $model->semua()])
                : $this->gagal('Data tidak ditemukan.');
        }
        if ($aksi !== 'setujui' && $aksi !== 'tolak') {
            return $this->gagal('Aksi tidak dikenal.', 400);
        }

        $alasan = $aksi === 'tolak' ? trim((string) ($body['alasan'] ?? '')) : '';
        if (mb_strlen($alasan) > 150) {
            return $this->gagal('Alasan maksimal 150 karakter.');
        }
        $data = $model->putuskan($id, $aksi === 'setujui' ? $model::DISETUJUI : $model::DITOLAK, $alasan);
        if ($data === null) {
            return $this->gagal('Data tidak ditemukan atau sudah diproses.', 409);
        }
        if ($aksi === 'setujui') {
            (new PelangganModel())->dariPendaftaran($data);
            \App\Models\PembayaranModel::jalankanSinkron();
        }

        return $this->ok(['pendaftaran' => $model->semua(), 'pelanggan' => (new PelangganModel())->semua()]);
    }

    private function kirim(array $body)
    {
        if ($this->role() !== 'user') {
            return $this->gagal('Akses ditolak.', 403);
        }
        if (! $this->validateData($body, [
            'nama'    => 'required|max_length[80]',
            'alamat'  => 'required|max_length[200]',
            'telepon' => 'required',
            'paket'   => 'required',
        ])) {
            return $this->gagal('Semua data wajib diisi dengan benar!');
        }
        $telepon = $this->nomor($body['telepon']);
        if (! $telepon) {
            return $this->gagal('Nomor telepon tidak valid.');
        }
        if (! $this->paketAda($body['paket'])) {
            return $this->gagal('Paket tidak ditemukan.');
        }

        $tolak = (new PendaftaranModel())->ajukan(session()->get('user')['username'], [
            'nama' => trim($body['nama']), 'alamat' => trim($body['alamat']),
            'telepon' => $telepon, 'paket' => $body['paket'],
        ]);

        return $tolak === null
            ? $this->ok(['pesan' => 'Pendaftaran berhasil dikirim! Silakan tunggu persetujuan admin.'])
            : $this->gagal($tolak, 409);
    }
}
