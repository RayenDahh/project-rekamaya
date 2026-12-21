const Pay = (function () {

  const STATUS = {
    BELUM:      'BELUM BAYAR',
    MENUNGGU:   'MENUNGGU VERIFIKASI',
    LUNAS:      'LUNAS',
    TERLAMBAT:  'TERLAMBAT',
    DIBATALKAN: 'DIBATALKAN',
  };

  //tujuan pembayaran per metode, ubah di sini kalau berganti
  //(nama metodenya harus sama dengan METODE_BAYAR di src/pembayaran.php)
  const METODE = {
    'Transfer Bank': { label: 'Bank BRI',  nomor: '5221840235873404', an: 'Muhammad Anwar' },
    'DANA':          { label: 'DANA',      nomor: '089636104804',     an: 'Muhammad Anwar' },
    'OVO':           { label: 'OVO',       nomor: '089636104804',     an: 'Muhammad Anwar' },
    'GoPay':         { label: 'GoPay',     nomor: '089636104804',     an: 'Muhammad Anwar' },
  };

  //Tagihan disimpan di server (data/pembayaran.json). Server yang menerbitkan tagihan bulanan,
  //menghitung status terlambat, dan memeriksa setiap perubahan.
  //semua()/ambilTerbaru() tetap sinkron: keduanya membaca salinan di memori dari muatPembayaran().
  //Admin/owner menerima semua tagihan, pelanggan hanya miliknya sendiri.
  let pembayaranCache   = [];
  let pembayaranPromise = null;

  function semua()        { return pembayaranCache; }
  function ambilTerbaru() { return pembayaranCache; }

  function isiPembayaran(list) { pembayaranCache = Array.isArray(list) ? list : []; }

  //ambil dari server (sekaligus memicu penerbitan tagihan); true kalau berhasil.
  //paksa = true untuk mengambil ulang
  function muatPembayaran(paksa) {
    if (paksa) pembayaranPromise = null;
    if (!pembayaranPromise) {
      pembayaranPromise = fetch('api/pembayaran.php', { credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) throw new Error(data.pesan || 'Gagal memuat pembayaran');
          isiPembayaran(data.pembayaran);
          return true;
        })
        .catch(err => {
          console.error('Gagal memuat pembayaran:', err);
          pembayaranPromise = null;
          return false;
        });
    }
    return pembayaranPromise;
  }

  //kirim aksi ke server; hasilnya objek {ok, pesan, ...}. Salinan di memori ikut diperbarui.
  async function aksiPembayaran(body) {
    try {
      const res = await fetch('api/pembayaran.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(body)
      });
      const data = await res.json();
      data.status = res.status;
      if (data.ok && data.pembayaran) isiPembayaran(data.pembayaran);
      return data;
    } catch (err) {
      return { ok: false, status: 0, pesan: 'Tidak dapat terhubung ke server.' };
    }
  }

  //Data pendaftaran disimpan di server (data/pendaftaran.json).
  //pendaftarList() tetap sinkron: ia membaca salinan di memori yang diisi oleh muatPendaftaran().
  //Admin/owner menerima semua pendaftaran, pelanggan hanya miliknya sendiri.
  let pendaftaranCache = [];
  let pendaftaranSiap  = false;
  let pendaftaranPromise = null;

  function pendaftarList() { return pendaftaranCache; }

  function isiPendaftaran(list) {
    pendaftaranCache = Array.isArray(list) ? list : [];
    pendaftaranSiap  = true;
  }

  //ambil dari server; hasilnya true kalau berhasil, false kalau gagal (mis. belum login)
  function muatPendaftaran() {
    if (!pendaftaranPromise) {
      pendaftaranPromise = fetch('api/pendaftaran.php', { credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) throw new Error(data.pesan || 'Gagal memuat pendaftaran');
          isiPendaftaran(data.pendaftaran);
          return true;
        })
        .catch(err => {
          console.error('Gagal memuat pendaftaran:', err);
          pendaftaranPromise = null;
          return false;
        });
    }
    return pendaftaranPromise;
  }

  //kirim aksi pendaftaran ke server: kirim / setujui / tolak / hapus
  async function aksiPendaftaran(body) {
    try {
      const res = await fetch('api/pendaftaran.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(body)
      });
      const data = await res.json();
      data.status = res.status;
      if (data.ok && data.pendaftaran) isiPendaftaran(data.pendaftaran);
      return data;
    } catch (err) {
      return { ok: false, status: 0, pesan: 'Tidak dapat terhubung ke server.' };
    }
  }

  function parseHarga(str) {
    return Number(String(str || '').replace(/[^\d]/g, '')) || 0;
  }
  function rupiah(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }
  const pad = n => String(n).padStart(2, '0');

  //tanggal lokal YYYY-MM-DD (toISOString bisa menggeser zona waktu)
  function toYMD(d)  { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
  function hariIni() { return toYMD(new Date()); }
  function selisihHari(dari, ke) {
    const a = dari.split('-').map(Number), b = ke.split('-').map(Number);
    return Math.round((new Date(b[0], b[1] - 1, b[2]) - new Date(a[0], a[1] - 1, a[2])) / 86400000);
  }
  function tglIndo(ymd) {
    if (!ymd) return '-';
    const [y, m, d] = ymd.split('-');
    return d + '/' + m + '/' + y;
  }
  const NAMA_BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli',
                      'Agustus','September','Oktober','November','Desember'];
  function namaPeriode(ym) {
    if (!ym) return '-';
    const [y, m] = ym.split('-').map(Number);
    return NAMA_BULAN[m - 1] + ' ' + y;
  }
  function ymSekarang() { const n = new Date(); return n.getFullYear() + '-' + pad(n.getMonth() + 1); }

  function sisaWaktu(p) {
    const h = selisihHari(hariIni(), p.jatuhTempo);
    if (h > 0)  return h + ' hari lagi';
    if (h === 0) return 'Hari ini';
    return 'Terlambat ' + Math.abs(h) + ' hari';
  }

  //semua fungsi di bawah dikerjakan server dan mengembalikan {ok, pesan}
  //pelanggan mengajukan pembayaran, status jadi menunggu verifikasi
  //bukti = gambar dalam bentuk data URL (base64)
  function ajukan(id, metode, referensi, bukti) {
    return aksiPembayaran({ aksi: 'ajukan', id, metode, referensi: referensi || '', bukti: bukti || '' });
  }
  //alamat gambar bukti (hanya bisa dibuka admin, owner, dan pemilik tagihan)
  function urlBukti(id) { return 'api/bukti.php?id=' + encodeURIComponent(id); }
  //admin menandai lunas (hasil validasi atau bayar tunai)
  function lunas(id) { return aksiPembayaran({ aksi: 'lunas', id }); }
  //admin menolak pembayaran, pelanggan bisa mengajukan ulang
  function tolak(id, alasan) { return aksiPembayaran({ aksi: 'tolak', id, alasan: alasan || '' }); }
  //tagihan dibatalkan tidak diterbitkan ulang
  function batalkan(id) { return aksiPembayaran({ aksi: 'batalkan', id }); }
  //admin memicu penerbitan manual; hasilnya {ok, baru}
  function terbitkanTagihanBulanan() { return aksiPembayaran({ aksi: 'terbit' }); }

  function badge(status) {
    const map = {
      'BELUM BAYAR': 'waiting', 'MENUNGGU VERIFIKASI': 'verify', 'LUNAS': 'approved',
      'TERLAMBAT': 'rejected', 'DIBATALKAN': 'inactive',
    };
    return '<span class="badge badge-' + (map[status] || 'waiting') + '">' + status + '</span>';
  }

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g,
      c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  return {
    STATUS, METODE, NAMA_BULAN,
    semua, ambilTerbaru, terbitkanTagihanBulanan, muatPembayaran, urlBukti,
    ajukan, lunas, tolak, batalkan,
    parseHarga, rupiah, tglIndo, namaPeriode, ymSekarang, sisaWaktu, badge, esc, hariIni,
    pendaftarList, muatPendaftaran, aksiPendaftaran,
  };
})();
