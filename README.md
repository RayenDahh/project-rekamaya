# Rekamaya Inti Media (CodeIgniter 4)

Aplikasi web layanan internet: pelanggan mendaftar paket dan membayar tagihan,
admin memvalidasi, owner melihat laporan. **Tanpa database**, data disimpan di file JSON.

## Menjalankan

Butuh PHP 8.2+ (ekstensi `intl` dan `mbstring`) serta Composer.

```bash
composer install
php spark serve
```

Buka http://localhost:8080

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Owner | owner | owner123 |

Pelanggan mendaftar sendiri lewat halaman Registrasi.

## Struktur

| Folder | Isi |
|---|---|
| `app/Controllers` | Penerima request per fitur |
| `app/Models` | Aturan dan akses data JSON |
| `app/Views` | Layout, halaman, dan komponen |
| `app/Filters/Role.php` | Pembatasan akses per role |
| `app/Config/Routes.php` | Daftar URL |
| `public` | CSS, JavaScript, gambar |
| `writable/data` | Data JSON (tidak di-commit) |

## Rencana pengembangan

Ganti/reset password, alasan penolakan pendaftaran, batas percobaan login,
dan pencegahan tagihan ganda.

Versi PHP native ada di branch `php-backend`.
