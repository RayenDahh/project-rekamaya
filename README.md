# Rekamaya

Aplikasi web manajemen layanan internet **Rekamaya Inti Media**. Calon pelanggan dapat melihat paket internet dan mendaftar, pelanggan dapat membayar tagihan, admin memvalidasi pendaftaran dan pembayaran, dan owner memantau laporan pendaftaran dan keuangan.

> **Status proyek:** versi HTML/CSS/JavaScript sudah selesai (data disimpan di `localStorage`). Backend **PHP** sedang dikerjakan secara bertahap. Proyek ini **tidak menggunakan database**: data disimpan dalam file **JSON**.

---

## Fitur

### Pengunjung dan Pelanggan
- Landing page: paket internet, cakupan layanan, testimoni, dan FAQ
- Registrasi akun dan login
- Formulir pendaftaran layanan internet
- Melihat daftar tagihan, detail tagihan, dan membayar tagihan dengan mengunggah bukti pembayaran (foto otomatis diperkecil di browser)
- Pendaftaran yang ditolak dapat diajukan ulang; pelanggan yang sudah disetujui tidak dapat mendaftar lagi

### Admin
- Dashboard ringkasan data
- Validasi pendaftaran (setujui atau tolak, dengan notifikasi WhatsApp)
- Manajemen data pelanggan (tambah, ubah, hapus)
- Manajemen paket internet (tambah, ubah, hapus)
- Validasi pembayaran dengan melihat bukti (lunasi, tolak dengan alasan, batalkan) dan penerbitan tagihan
- Manajemen user

### Owner
- Dashboard ringkasan pendaftar, pelanggan, dan pendapatan
- Laporan pendaftaran dan laporan keuangan dengan filter bulan dan tahun
- Melihat bukti pembayaran di laporan keuangan (hanya lihat)
- Ekspor laporan ke CSV
- Cetak laporan

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (vanilla) |
| Backend | PHP *(dalam pengerjaan)* |
| Penyimpanan data | File JSON (tanpa database) |
| Version control | Git dan GitHub |

---

## Struktur Folder

```
Rekamaya/
├── index.html          # Landing page
├── login.html          # Halaman login
├── register.html       # Registrasi akun
├── daftar.html         # Formulir pendaftaran layanan
├── pembayaran.html     # Tagihan dan pembayaran pelanggan
├── admin.html          # Dashboard admin
├── owner.html          # Dashboard owner
├── css/
│   ├── style.css
│   ├── dashboard.css
│   └── pembayaran.css
├── js/
│   ├── script.js       # Login, registrasi, landing page
│   ├── data-paket.js   # Data paket internet
│   ├── admin.js        # Logika dashboard admin
│   ├── owner.js        # Logika dashboard owner dan laporan
│   ├── payment.js      # Logika pembayaran (shared)
│   └── pembayaran.js   # Halaman tagihan pelanggan
└── images/
    ├── logo-icon.png
    └── logo-rekamaya.png
```

Tambahan untuk versi PHP:

```
├── router.php          # Server bawaan PHP: blokir data/ dan src/, arahkan halaman terlindungi ke penjaga
├── guard.php           # Penjaga halaman admin/owner/pelanggan (dipakai juga oleh .htaccess di Apache)
├── .htaccess           # Aturan untuk Apache/XAMPP
├── api/                # Endpoint yang dipanggil JavaScript (balasan JSON)
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── me.php
│   ├── paket.php       # GET: daftar paket, POST: tambah/ubah/hapus (khusus admin)
│   ├── pendaftaran.php # Kirim pendaftaran (pelanggan), setujui/tolak/hapus (admin)
│   ├── pelanggan.php   # Data pelanggan (admin: kelola, owner: lihat)
│   ├── pembayaran.php  # Tagihan: ajukan (pelanggan), validasi/tolak/batalkan/terbit (admin)
│   ├── bukti.php       # Menampilkan gambar bukti (dengan pengecekan hak akses)
│   └── users.php       # Daftar dan hapus akun pelanggan (admin)
├── src/                # Kode PHP internal (tidak bisa dibuka dari browser)
│   ├── storage.php     # Baca/tulis file JSON dengan flock()
│   ├── auth.php        # Session, helper login
│   ├── halaman.php     # Aturan siapa boleh membuka halaman apa
│   ├── paket.php       # Validasi data paket dan paket bawaan
│   ├── pendaftaran.php # Validasi pendaftaran
│   ├── pelanggan.php   # Validasi pelanggan, pelanggan otomatis saat pendaftaran disetujui
│   ├── pembayaran.php  # Penerbitan tagihan bulanan dan status terlambat
│   └── util.php        # Fungsi kecil bersama (nomor telepon, id, tanggal)
└── data/               # File JSON penyimpanan data (tidak ikut di-commit)
    ├── users.json      # Dibuat otomatis saat pertama kali login/registrasi
    ├── paket.json      # Dibuat otomatis dari paket bawaan saat pertama kali dibuka
    ├── pendaftaran.json
    ├── pelanggan.json
    ├── pembayaran.json
    └── bukti/          # Gambar bukti pembayaran (tidak ikut di-commit)
```

---

## Penyimpanan Data

Proyek ini tidak memakai database (MySQL dan sejenisnya). Data disimpan dalam file JSON.

| Versi | Penyimpanan |
|---|---|
| Versi 1 (HTML/JS) | `localStorage` browser |
| Versi PHP | File `.json` di folder `data/`, dibaca dan ditulis oleh PHP (dipakai untuk akun, paket, pendaftaran, pelanggan, dan pembayaran) |

Pengamanan data pada versi PHP:
- Password disimpan dengan `password_hash()`, bukan teks biasa
- Login memakai `session` PHP
- Penulisan file JSON memakai `flock()` agar data tidak rusak saat ada akses bersamaan
- Folder `data/` dilindungi dari akses langsung lewat browser (`router.php` untuk server bawaan PHP, `.htaccess` untuk Apache)

---

## Cara Menjalankan

### Versi 1 (HTML/JS)
1. Clone repositori:
   ```bash
   git clone https://github.com/RayenDahh/project-rekamaya.git
   cd project-rekamaya
   ```
2. Buka `index.html` di browser, atau gunakan ekstensi *Live Server* di VS Code.

### Versi PHP
1. Pasang PHP 8.0 atau lebih baru (XAMPP/Laragon di laptop, atau `pkg install php` di Termux).
2. Jalankan server bawaan PHP dari folder proyek:
   ```bash
   php -S localhost:8000 router.php
   ```
3. Buka `http://localhost:8000` di browser.

> Gunakan perintah di atas, bukan Live Server. Halaman login dan registrasi sekarang memanggil `api/*.php`, jadi harus dilayani oleh PHP. `router.php` memblokir akses langsung ke folder `data/` dan `src/`.

Pengamanan halaman dan akses:
- Halaman `admin.html`, `owner.html`, `pembayaran.html`, dan `daftar.html` hanya terkirim kalau session server cocok dengan role-nya. Selain itu pengunjung dialihkan ke login atau ke halamannya sendiri.
- Setiap aksi di `api/*.php` dicek ulang di server (login, role, kepemilikan data), tidak bergantung pada pengecekan di JavaScript.
- Bukti pembayaran hanya bisa dibuka oleh admin, owner, dan pemilik tagihan.
- Jalankan server hanya di `localhost`. Jangan memakai `0.0.0.0` karena server bawaan PHP bukan untuk produksi.

---

## Akun Demo

> Hanya untuk keperluan pengembangan dan pembelajaran. Akun ini dibuat otomatis di `data/users.json` (password disimpan sebagai hash) saat pertama kali ada yang login atau registrasi. Ganti password-nya sebelum dipakai sungguhan.

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Owner | `owner` | `owner123` |

Akun pelanggan dibuat sendiri melalui halaman **Registrasi**.

---

## Roadmap

- [x] Antarmuka landing page, login, dan registrasi
- [x] Dashboard admin dan owner
- [x] Alur pendaftaran dan pembayaran
- [x] Laporan, ekspor CSV, dan cetak
- [x] Migrasi login dan registrasi ke PHP (session dan `password_hash`)
- [x] Migrasi data paket ke JSON
- [x] Migrasi pendaftaran dan data pelanggan ke JSON
- [x] Migrasi pembayaran dan tagihan ke JSON
- [x] Pengamanan halaman admin, owner, dan pelanggan di server (`guard.php`)
- [x] Validasi input di sisi server

---

## Kontribusi

1. Buat branch baru: `git checkout -b nama-fitur`
2. Commit perubahan: `git commit -m "Tambah fitur ..."`
3. Push ke branch: `git push origin nama-fitur`
4. Buat Pull Request

---

## Pengembang

Dikembangkan sebagai proyek pembelajaran pemrograman web.

- Nama: *(Nikolas Rayendra)*
- GitHub: [RayenDahh](https://github.com/RayenDahh)
