const Pay = (function () {

  const STATUS = {
    BELUM:      'BELUM BAYAR',
    MENUNGGU:   'MENUNGGU VERIFIKASI',
    LUNAS:      'LUNAS',
    TERLAMBAT:  'TERLAMBAT',
    DIBATALKAN: 'DIBATALKAN',
  };

  const HARI_JATUH_TEMPO = 10;  //jatuh tempo tagihan bulanan: tanggal 10
  const TENGGAT_PERTAMA  = 7;   //tagihan pertama: 7 hari sejak disetujui

  //tujuan pembayaran per metode, ubah di sini kalau berganti
  const METODE = {
    'Transfer Bank': { label: 'Bank BRI',  nomor: '5221840235873404', an: 'Muhammad Anwar' },
    'DANA':          { label: 'DANA',      nomor: '089636104804',     an: 'Muhammad Anwar' },
    'OVO':           { label: 'OVO',       nomor: '089636104804',     an: 'Muhammad Anwar' },
    'GoPay':         { label: 'GoPay',     nomor: '089636104804',     an: 'Muhammad Anwar' },
  };

  function semua()       { return JSON.parse(localStorage.getItem('pembayaran')) || []; }
  function simpan(data)  { localStorage.setItem('pembayaran', JSON.stringify(data)); }
  function paketList()   { return getPaket(); }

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
  function tambahHari(ymd, n) {
    const [y, m, d] = ymd.split('-').map(Number);
    return toYMD(new Date(y, m - 1, d + n));
  }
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
  function ymTambah(ym, n) {
    const [y, m] = ym.split('-').map(Number);
    const d = new Date(y, m - 1 + n, 1);
    return d.getFullYear() + '-' + pad(d.getMonth() + 1);
  }
  function hariDalamBulan(ym) {
    const [y, m] = ym.split('-').map(Number);
    return new Date(y, m, 0).getDate();
  }

  //status otomatis: belum bayar jadi terlambat kalau lewat jatuh tempo
  function hitungStatus(p) {
    if ([STATUS.LUNAS, STATUS.MENUNGGU, STATUS.DIBATALKAN].includes(p.status)) return p.status;
    return hariIni() > p.jatuhTempo ? STATUS.TERLAMBAT : STATUS.BELUM;
  }

  function sisaWaktu(p) {
    const h = selisihHari(hariIni(), p.jatuhTempo);
    if (h > 0)  return h + ' hari lagi';
    if (h === 0) return 'Hari ini';
    return 'Terlambat ' + Math.abs(h) + ' hari';
  }

  //ambil semua tagihan dengan status terbaru (disimpan kalau ada yang berubah)
  function ambilTerbaru() {
    const data = semua();
    let berubah = false;
    data.forEach(p => {
      const baru = hitungStatus(p);
      if (baru !== p.status) { p.status = baru; berubah = true; }
    });
    if (berubah) simpan(data);
    return data;
  }

  function nextId(data) {
    const max = data.reduce((m, p) => Math.max(m, Number(String(p.id).replace(/\D/g, '')) || 0), 0);
    return 'PAY-' + String(max + 1).padStart(4, '0');
  }

  //terbitkan tagihan untuk pendaftaran yang disetujui: tagihan pertama langsung, lalu tiap bulan (tgl 1)
  //periode yang sudah ada (termasuk yang dibatalkan) tidak dibuat lagi; hasilnya jumlah tagihan baru
  function terbitkanTagihanBulanan() {
    //harga tagihan diambil dari paket; kalau paket belum dimuat dari server, jangan terbitkan
    //(kalau tetap jalan, tagihan akan terbit dengan harga Rp 0 dan tidak bisa diperbaiki otomatis)
    if (typeof paketSiap === 'function' && !paketSiap()) return 0;
    if (!pendaftaranSiap) return 0;

    const data = semua();
    const pakets = paketList();
    const sekarang = ymSekarang();
    let dibuat = 0;

    pendaftarList().forEach(r => {
      if (r.status !== 'Disetujui') return;

      const milik = data.filter(p => String(p.idPendaftaran) === String(r.id));
      const periodeAda = new Set(milik.map(p => p.periode));
      const pertama = milik.length === 0;
      const awal = pertama ? sekarang : milik.map(p => p.periode).sort()[0];

      const paket = pakets.find(x => x.nama === r.paket);
      const jumlah = paket ? parseHarga(paket.harga) : 0;

      for (let ym = awal; ym <= sekarang; ym = ymTambah(ym, 1)) {
        if (periodeAda.has(ym)) continue;
        const jatuhTempo = pertama
          ? tambahHari(hariIni(), TENGGAT_PERTAMA)
          : ym + '-' + pad(Math.min(HARI_JATUH_TEMPO, hariDalamBulan(ym)));

        const tagihan = {
          id: nextId(data),
          idPendaftaran: r.id,
          username: r.username || '',
          nama: r.nama,
          paket: r.paket,
          harga: paket ? paket.harga : rupiah(jumlah),
          jumlah: jumlah,
          periode: ym,
          jatuhTempo: jatuhTempo,
          tanggalBayar: null,
          metode: null,
          referensi: '',
          catatan: '',
          status: STATUS.BELUM,
        };
        tagihan.status = hitungStatus(tagihan);
        data.push(tagihan);
        periodeAda.add(ym);
        dibuat++;
      }
    });

    if (dibuat > 0) simpan(data);
    return dibuat;
  }

  //pelanggan mengajukan pembayaran, status jadi menunggu verifikasi
  function ajukan(id, metode, referensi) {
    const data = semua();
    const p = data.find(x => x.id === id);
    if (!p) return { ok: false, msg: 'Tagihan tidak ditemukan.' };
    if (p.status === STATUS.LUNAS || p.status === STATUS.MENUNGGU || p.status === STATUS.DIBATALKAN)
      return { ok: false, msg: 'Tagihan ini tidak bisa dibayar (' + p.status + ').' };
    p.metode = metode;
    p.referensi = referensi || '';
    p.catatan = '';
    p.status = STATUS.MENUNGGU;
    simpan(data);
    return { ok: true };
  }

  //admin menandai tagihan lunas (hasil validasi atau bayar tunai)
  function lunas(id) {
    const data = semua();
    const p = data.find(x => x.id === id);
    if (!p || p.status === STATUS.LUNAS || p.status === STATUS.DIBATALKAN) return false;
    p.status = STATUS.LUNAS;
    p.tanggalBayar = hariIni();
    if (!p.metode) p.metode = 'Verifikasi Admin';
    p.catatan = '';
    simpan(data);
    return true;
  }

  //admin menolak pembayaran, pelanggan bisa mengajukan ulang
  function tolak(id, alasan) {
    const data = semua();
    const p = data.find(x => x.id === id);
    if (!p || p.status !== STATUS.MENUNGGU) return false;
    p.catatan = 'Ditolak admin' + (alasan ? ': ' + alasan : '');
    p.metode = null;
    p.referensi = '';
    p.status = hitungStatus({ ...p, status: STATUS.BELUM });
    simpan(data);
    return true;
  }

  //tagihan dibatalkan tidak dibuat ulang oleh terbitkanTagihanBulanan
  function batalkan(id) {
    const data = semua();
    const p = data.find(x => x.id === id);
    if (!p || p.status === STATUS.LUNAS) return false;
    p.status = STATUS.DIBATALKAN;
    simpan(data);
    return true;
  }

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
    semua, ambilTerbaru, terbitkanTagihanBulanan,
    ajukan, lunas, tolak, batalkan,
    parseHarga, rupiah, tglIndo, namaPeriode, ymSekarang, sisaWaktu, badge, esc, hariIni,
    pendaftarList, muatPendaftaran, aksiPendaftaran,
  };
})();
