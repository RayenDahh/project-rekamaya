<?php

namespace App\Models;

class PaketModel extends JsonModel
{
    protected string $nama = 'paket';

    public function semua(): array
    {
        return array_values($this->ubah(fn (array $l) => $l ?: $this->bawaan()));
    }

    private function bawaan(): array
    {
        return [
            ['id' => 1, 'nama' => 'Lite 10 Mbps', 'speed' => '10 Mbps', 'harga' => 'Rp 100.000', 'populer' => true,
             'deskripsi' => 'Untuk kebutuhan dasar',
             'fitur' => ['Cocok untuk 1–5 perangkat', 'Browsing & media sosial lancar', 'IP Dinamis']],
            ['id' => 2, 'nama' => 'Home 15 Mbps', 'speed' => '15 Mbps', 'harga' => 'Rp 150.000', 'populer' => false,
             'deskripsi' => 'Untuk keluarga kecil',
             'fitur' => ['Cocok untuk 1–10 perangkat', 'Streaming HD & video call lancar', 'IP Dinamis']],
            ['id' => 3, 'nama' => 'Stream 20 Mbps', 'speed' => '20 Mbps', 'harga' => 'Rp 200.000', 'populer' => false,
             'deskripsi' => 'Untuk kebutuhan premium',
             'fitur' => ['Streaming 4K & gaming lancar', 'Cocok untuk 10–15 perangkat, WFH & online meeting', 'IP Dinamis']],
            ['id' => 4, 'nama' => 'Max 30 Mbps', 'speed' => '30 Mbps', 'harga' => 'Rp 280.000', 'populer' => false,
             'deskripsi' => 'Untuk kebutuhan intensif',
             'fitur' => ['Streaming 4K, gaming & upload lebih maksimal', 'Cocok untuk 1–20 perangkat & aktivitas online tanpa hambatan', 'IP Dinamis']],
        ];
    }
}
