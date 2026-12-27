(function guard() {
  if (localStorage.getItem('role') !== 'owner') {
    alert('Akses ditolak! Silakan login sebagai owner.');
    location.href = 'login.html';
    return;
  }
  const name = localStorage.getItem('username') || 'Owner';
  document.getElementById('ownerName').textContent = name;
  document.getElementById('ownerBadge').textContent = name;
})();

function logout() {
  localStorage.removeItem('role');
  localStorage.removeItem('username');
  localStorage.removeItem('currentUser');
  //hapus session di server, lalu pindah ke halaman login
  fetch('api/logout.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'same-origin',
    body: '{}'
  }).catch(() => {}).finally(() => { location.href = 'login.html'; });
}

document.querySelectorAll('.menu li[data-target]').forEach(li => {
  li.addEventListener('click', function (e) { e.preventDefault(); switchSection(this.dataset.target); });
});
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.addEventListener('click', e => { if (e.target.classList.contains('modal-overlay')) e.target.classList.remove('open'); });

function switchSection(id) {
  document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.menu li').forEach(l => l.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  const li = document.querySelector(`.menu li[data-target="${id}"]`);
  if (li) li.classList.add('active');
  renderAll();
}

//data pelanggan dari server (hanya dipakai untuk menghitung pelanggan aktif)
let PELANGGAN_OWNER = [];
function dataPendaftar() { return Pay.pendaftarList(); }
function dataPelanggan() { return PELANGGAN_OWNER; }

async function muatDataOwner() {
  const [paketOk, pendaftaranOk, pembayaranOk, pel] = await Promise.all([
    muatPaket(),
    Pay.muatPendaftaran(),
    Pay.muatPembayaran(),
    fetch('api/pelanggan.php', { credentials: 'same-origin' }).then(r => r.json()).catch(() => ({ ok: false })),
  ]);
  if (pel.ok) PELANGGAN_OWNER = pel.pelanggan;
  return paketOk && pendaftaranOk && pembayaranOk && pel.ok;
}
function dataBayar() { return Pay.ambilTerbaru(); }

const esc = Pay.esc;
function statusDaftar(s) {
  const map = { 'Menunggu Approval': 'waiting', 'Disetujui': 'approved', 'Ditolak': 'rejected' };
  return `<span class="badge badge-${map[s] || 'waiting'}">${esc(s)}</span>`;
}
//id pendaftaran = waktu daftar, dipakai sebagai tanggal
function tglDaftar(r) { const d = new Date(Number(r.id)); return isNaN(d) ? null : d; }

//isi pilihan bulan dan tahun (tahun berjalan dan beberapa tahun sebelumnya) untuk filter tabel dan dialog cetak
function isiFilterPeriode(bulanId, tahunId) {
  const b = document.getElementById(bulanId), t = document.getElementById(tahunId);
  b.innerHTML = '<option value="0">Semua Bulan</option>' +
    Pay.NAMA_BULAN.map((n, i) => `<option value="${i + 1}">${n}</option>`).join('');
  const now = new Date().getFullYear();
  t.innerHTML = '<option value="0">Semua Tahun</option>';
  for (let y = now + 1; y >= now - 4; y--) t.innerHTML += `<option value="${y}">${y}</option>`;
  b.value = '0'; t.value = String(now);
}
function periodeTerpilih(bulanId, tahunId) {
  return { bulan: Number(document.getElementById(bulanId).value), tahun: Number(document.getElementById(tahunId).value) };
}
function labelPeriode(p) {
  if (!p.bulan && !p.tahun) return 'Semua Periode';
  if (!p.bulan) return 'Tahun ' + p.tahun;
  return Pay.NAMA_BULAN[p.bulan - 1] + (p.tahun ? ' ' + p.tahun : '');
}

//satu sumber filter untuk tabel, CSV, dan cetak; `pilihan` dari dialog cetak menggantikan filter di toolbar
function filterPendaftar(pilihan) {
  const q = pilihan ? '' : (document.getElementById('qPendaftar').value || '').toLowerCase();
  const fs = pilihan ? pilihan.status : document.getElementById('statusPendaftar').value;
  const p = pilihan ? { bulan: pilihan.bulan, tahun: pilihan.tahun } : periodeTerpilih('bulanPendaftar', 'tahunPendaftar');
  const rows = dataPendaftar().filter(r => {
    const d = tglDaftar(r);
    if (p.tahun && (!d || d.getFullYear() !== p.tahun)) return false;
    if (p.bulan && (!d || d.getMonth() + 1 !== p.bulan)) return false;
    if (fs && r.status !== fs) return false;
    return !q || (r.nama || '').toLowerCase().includes(q) || (r.paket || '').toLowerCase().includes(q);
  }).sort((a, b) => Number(a.id) - Number(b.id));
  return { rows, periode: p };
}

function filterBayar(pilihan) {
  const q = pilihan ? '' : (document.getElementById('qBayar').value || '').toLowerCase();
  const fs = pilihan ? pilihan.status : document.getElementById('statusBayar').value;
  const p = pilihan ? { bulan: pilihan.bulan, tahun: pilihan.tahun } : periodeTerpilih('bulanBayar', 'tahunBayar');
  const rows = dataBayar().filter(r => {
    const [y, m] = r.periode.split('-').map(Number);
    if (p.tahun && y !== p.tahun) return false;
    if (p.bulan && m !== p.bulan) return false;
    if (fs && r.status !== fs) return false;
    return !q || (r.nama || '').toLowerCase().includes(q) || r.id.toLowerCase().includes(q)
      || (r.paket || '').toLowerCase().includes(q);
  }).sort((a, b) => a.periode.localeCompare(b.periode) || a.id.localeCompare(b.id));
  return { rows, periode: p };
}

function ringkasBayar(rows) {
  const jml = s => rows.filter(r => r.status === s);
  const sum = a => a.reduce((t, r) => t + (r.jumlah || 0), 0);
  const lunas = jml(Pay.STATUS.LUNAS);
  const belum = rows.filter(r => [Pay.STATUS.BELUM, Pay.STATUS.TERLAMBAT, Pay.STATUS.MENUNGGU].includes(r.status));
  return {
    lunasN: lunas.length, lunasRp: sum(lunas),
    belumN: belum.length, belumRp: sum(belum),
    total: rows.length,
  };
}

function renderDashboard() {
  const pd = dataPendaftar(), by = dataBayar();
  document.getElementById('stTotalDaftar').textContent = pd.length;
  document.getElementById('stPelanggan').textContent = dataPelanggan().filter(x => x.status === 'Aktif').length;
  document.getElementById('stBelumLunas').textContent =
    by.filter(x => [Pay.STATUS.BELUM, Pay.STATUS.TERLAMBAT, Pay.STATUS.MENUNGGU].includes(x.status)).length;

  const bulanIni = Pay.hariIni().slice(0, 7);
  const pendapatan = by.filter(x => x.status === Pay.STATUS.LUNAS && (x.tanggalBayar || '').startsWith(bulanIni))
    .reduce((t, x) => t + (x.jumlah || 0), 0);
  document.getElementById('stPendapatan').textContent = Pay.rupiah(pendapatan);

  const rp = [...pd].sort((a, b) => Number(b.id) - Number(a.id)).slice(0, 5);
  document.getElementById('recentPendaftar').innerHTML = rp.length ? rp.map(r => `
    <tr><td><strong>${esc(r.nama)}</strong></td><td>${esc(r.paket)}</td>
        <td style="color:#9ca3af;font-size:12px">${esc(r.tanggal || '-')}</td><td>${statusDaftar(r.status)}</td></tr>`).join('')
    : `<tr><td colspan="4" style="text-align:center;color:#9ca3af;padding:24px">Belum ada pendaftar</td></tr>`;

  const rb = [...by].sort((a, b) => b.id.localeCompare(a.id)).slice(0, 5);
  document.getElementById('recentBayar').innerHTML = rb.length ? rb.map(r => `
    <tr><td><strong>${esc(r.nama)}</strong></td><td>${Pay.namaPeriode(r.periode)}</td>
        <td>${Pay.rupiah(r.jumlah)}</td><td>${Pay.badge(r.status)}</td></tr>`).join('')
    : `<tr><td colspan="4" style="text-align:center;color:#9ca3af;padding:24px">Belum ada tagihan</td></tr>`;
}

function renderPendaftar() {
  const { rows } = filterPendaftar();
  document.getElementById('tablePendaftar').innerHTML = rows.length ? rows.map((r, i) => `
    <tr><td>${i + 1}</td><td><strong>${esc(r.nama)}</strong></td><td>${esc(r.alamat)}</td>
        <td>${esc(r.telepon || '-')}</td><td>${esc(r.paket)}</td>
        <td style="font-size:12px;color:#9ca3af">${esc(r.tanggal || '-')}</td><td>${statusDaftar(r.status)}</td></tr>`).join('')
    : `<tr><td colspan="7"><div class="empty-state"><p>Tidak ada data pendaftar</p></div></td></tr>`;

  const h = s => rows.filter(r => r.status === s).length;
  document.getElementById('ringkasPendaftar').innerHTML =
    `Total <strong>${rows.length}</strong> pendaftar · Disetujui <strong>${h('Disetujui')}</strong> · ` +
    `Menunggu <strong>${h('Menunggu Approval')}</strong> · Ditolak <strong>${h('Ditolak')}</strong>`;
}

function renderBayar() {
  const { rows } = filterBayar();
  document.getElementById('tableBayar').innerHTML = rows.length ? rows.map(r => `
    <tr><td><strong>${r.id}</strong></td><td>${esc(r.nama)}</td><td>${Pay.namaPeriode(r.periode)}</td>
        <td>${esc(r.paket)}</td><td>${Pay.rupiah(r.jumlah)}</td><td>${Pay.tglIndo(r.jatuhTempo)}</td>
        <td>${Pay.tglIndo(r.tanggalBayar)}</td><td>${esc(r.metode || '-')}${r.bukti ? `<div><a href="${Pay.urlBukti(r.id)}" target="_blank" rel="noopener" style="font-size:12px;font-weight:600">Lihat bukti</a></div>` : ''}</td><td>${Pay.badge(r.status)}</td></tr>`).join('')
    : `<tr><td colspan="9"><div class="empty-state"><p>Tidak ada data pembayaran</p></div></td></tr>`;

  const s = ringkasBayar(rows);
  document.getElementById('ringkasBayar').innerHTML =
    `Lunas <strong>${s.lunasN}</strong> tagihan (<strong>${Pay.rupiah(s.lunasRp)}</strong>) · ` +
    `Belum lunas <strong>${s.belumN}</strong> tagihan (<strong>${Pay.rupiah(s.belumRp)}</strong>)`;
}

function renderAll() { renderDashboard(); renderPendaftar(); renderBayar(); }

//nama file laporan, mis. LaporanKeuangan_Desember_2026.csv; tanpa ekstensi dipakai sebagai judul dokumen cetak
const AWALAN_FILE = { pendaftar: 'LaporanPendaftaran', bayar: 'LaporanKeuangan' };
function namaFile(awalan, p, ext) {
  const bln = p.bulan ? Pay.NAMA_BULAN[p.bulan - 1] : 'SemuaBulan';
  return `${awalan}_${bln}_${p.tahun || 'SemuaTahun'}` + (ext ? '.' + ext : '');
}
function csvSel(v) { return '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"'; }
function unduh(nama, isi, tipe) {
  const blob = new Blob(['\ufeff' + isi], { type: tipe });   //BOM supaya Excel membaca UTF-8
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob); a.download = nama;
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(a.href), 1000);
}

//unduh data hasil filter sebagai file CSV
function eksporCSV(jenis) {
  let head, baris, nama;
  if (jenis === 'pendaftar') {
    const { rows, periode } = filterPendaftar();
    head = ['No', 'Nama', 'Alamat', 'No WA', 'Paket', 'Tanggal Daftar', 'Status'];
    baris = rows.map((r, i) => [i + 1, r.nama, r.alamat, r.telepon, r.paket, r.tanggal, r.status]);
    nama = namaFile(AWALAN_FILE.pendaftar, periode, 'csv');
  } else {
    const { rows, periode } = filterBayar();
    head = ['ID Tagihan', 'Pelanggan', 'Periode', 'Paket', 'Jumlah', 'Jatuh Tempo', 'Tanggal Bayar', 'Metode', 'Status'];
    baris = rows.map(r => [r.id, r.nama, Pay.namaPeriode(r.periode), r.paket, r.jumlah,
    Pay.tglIndo(r.jatuhTempo), Pay.tglIndo(r.tanggalBayar), r.metode || '-', r.status]);
    nama = namaFile(AWALAN_FILE.bayar, periode, 'csv');
  }
  if (!baris.length) { alert('Tidak ada data untuk diekspor pada filter ini.'); return; }
  //pemisah ; karena Excel Indonesia memakai titik koma
  unduh(nama, [head, ...baris].map(b => b.map(csvSel).join(';')).join('\r\n'), 'text/csv;charset=utf-8');
}

// ===== CETAK LAPORAN =====
// Tampilan meniru template JasperReports: A4 portrait, kop + logo, tabel ungu, ringkasan, tanda tangan owner.
// Ukuran dalam pt supaya sama dengan koordinat di file .jasper (lebar isi 535pt).
const LOGO_CETAK = 'images/logo-icon.png';
const WARNA_STATUS = {          //sama dengan warna status di template jasper
  'DISETUJUI': '#1e7b34', 'LUNAS': '#1e7b34',
  'DITOLAK': '#b3261e', 'TERLAMBAT': '#b3261e',
  'PENDING': '#b26a00', 'BELUM BAYAR': '#b26a00',
  'MENUNGGU VERIFIKASI': '#1f5fbf',
  'DIBATALKAN': '#6b7280',
};
const dua = n => String(n).padStart(2, '0');
function fmtTgl(d) { return dua(d.getDate()) + '/' + dua(d.getMonth() + 1) + '/' + d.getFullYear(); }
function fmtTglJam(d) { return fmtTgl(d) + ' ' + dua(d.getHours()) + ':' + dua(d.getMinutes()); }
function fmtTglPanjang(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); }

//sel tabel: teks biasa, atau { t: teks, c: warna, b: tebal }
function selCetak(c) {
  if (c && typeof c === 'object') {
    const gaya = (c.c ? 'color:' + c.c + ';' : '') + (c.b ? 'font-weight:700;' : '');
    return `<td${gaya ? ` style="${gaya}"` : ''}>${esc(c.t)}</td>`;
  }
  return `<td>${esc(c)}</td>`;
}

//susun dokumen HTML laporan dari konfigurasi (dipakai semua jenis laporan)
function bangunHtmlLaporan(cfg) {
  const sekarang = new Date();
  const logo = new URL(LOGO_CETAK, document.baseURI).href;   //alamat penuh, karena dokumen dibuka di jendela baru
  const lebar = cfg.kolom.reduce((t, k) => t + k.w, 0);

  const colgroup = cfg.kolom.map(k => `<col style="width:${k.w}pt">`).join('');
  const thead = cfg.kolom.map(k => `<th>${esc(k.h)}</th>`).join('');
  const rataKolom = cfg.kolom.map(k => k.rata || 'left');
  const tbody = cfg.baris.map(r => `<tr>${r.map((c, i) =>
    selCetak(c).replace('<td', `<td class="${rataKolom[i]}"`)).join('')}</tr>`).join('');

  const ring = cfg.ringkasan.baris.map(([k, v]) =>
    `<div class="rg-baris"><span class="rg-k">${esc(k)}</span><span class="rg-v">: ${esc(v)}</span></div>`).join('');

  return `<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>${esc(cfg.judulDoc)}</title>
<style>
  @page {
    size: A4 portrait;
    margin: 25pt 30pt 47pt 30pt;
    /* garis tipis di atas nomor halaman (tiga kotak margin yang berdampingan = satu garis penuh) */
    @bottom-left   { content: ""; border-top: .5pt solid #808080; }
    @bottom-center { content: ""; border-top: .5pt solid #808080; }
    @bottom-right  { content: "Halaman " counter(page) " dari " counter(pages); border-top: .5pt solid #808080;
                     font: 9pt Arial, Helvetica, sans-serif; color: #18063c; text-align: right; vertical-align: top; padding-top: 5pt; white-space: nowrap; }
  }
  * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  html, body { margin: 0; padding: 0; }
  body { font-family: Arial, Helvetica, sans-serif; font-size: 9pt; color: #18063c; }
  .halaman { width: ${lebar}pt; margin: 0 auto; }

  /* band title: 112pt, elemen diletakkan sesuai koordinat jasper */
  .kop { position: relative; height: 112pt; }
  .kop > * { position: absolute; margin: 0; display: flex; align-items: center; justify-content: center; text-align: center; }
  .kop-logo   { left: 0; top: 0; width: 62pt; height: 60pt; }
  .kop-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
  .kop-nama   { left: 0; top: 6pt;  width: 100%; height: 24pt; font-size: 18pt; font-weight: 700; color: #1e006c; }
  .kop-alamat { left: 66pt; top: 31pt; width: calc(100% - 132pt); height: 30pt; line-height: 1.3; }
  .kop-garis  { left: 0; top: 64pt; width: 100%; height: 0; border-top: 1.5pt solid #7a21d1; }
  .kop-judul  { left: 0; top: 71pt; width: 100%; height: 22pt; font-size: 14pt; font-weight: 700; color: #1e006c; }
  .kop-sub    { left: 0; top: 94pt; width: 100%; height: 14pt; }

  /* tabel: header ungu, baris belang, garis ungu muda */
  table { width: 100%; border-collapse: separate; border-spacing: 0; table-layout: fixed; }
  thead { display: table-header-group; }
  th { background: #7a21d1; color: #fff; font-weight: 700; font-size: 9pt; height: 24pt; padding: 0 4pt; border-right: .5pt solid #7a21d1; border-bottom: .5pt solid #7a21d1; text-align: center; vertical-align: middle; }
  td { height: 22pt; padding: 2pt 4pt; border-right: .5pt solid #dccbf3; border-bottom: .5pt solid #dccbf3; background: #fff; vertical-align: middle; overflow-wrap: break-word; }
  th { border-top: .5pt solid #7a21d1; } th:first-child { border-left: .5pt solid #7a21d1; }
  td:first-child { border-left: .5pt solid #dccbf3; }
  tbody tr:nth-child(even) td { background: #f5eefc; }
  tr { break-inside: avoid; }
  td.center { text-align: center; } td.right { text-align: right; } td.left { text-align: left; }

  /* band summary: 130pt */
  .akhir { position: relative; height: 130pt; margin-top: 4pt; break-inside: avoid; }
  .rg { position: absolute; left: 0; top: 10pt; width: 320pt; }
  .rg-judul { font-weight: 700; height: 16pt; line-height: 16pt; }
  .rg-baris { display: flex; height: 16pt; line-height: 16pt; }
  .rg-k { width: ${cfg.ringkasan.lebarLabel || 200}pt; flex-shrink: 0; }
  .ttd { position: absolute; left: ${lebar - 200}pt; top: 10pt; width: 200pt; text-align: center; height: 110pt; }
  .ttd > div { height: 16pt; line-height: 16pt; }
  .ttd .nama { position: absolute; left: 0; right: 0; top: 92pt; font-weight: 700; }

</style></head><body>
  <div class="halaman">
    <div class="kop">
      <div class="kop-logo"><img src="${esc(logo)}" alt=""></div>
      <div class="kop-nama">PT. REKAMAYA INTI MEDIA</div>
      <div class="kop-alamat">Jl. Purwasari-Sindangagung, Sindangagung, Kec. Sindangagung,<br>Kabupaten Kuningan, Jawa Barat 45573</div>
      <div class="kop-garis"></div>
      <div class="kop-judul">${esc(cfg.judul)}</div>
      <div class="kop-sub">${esc(cfg.subjudul)}${esc('   |   Dicetak: ' + fmtTglJam(sekarang))}</div>
    </div>

    <table>
      <colgroup>${colgroup}</colgroup>
      <thead><tr>${thead}</tr></thead>
      <tbody>${tbody}</tbody>
    </table>

    <div class="akhir">
      <div class="rg"><div class="rg-judul">${esc(cfg.ringkasan.judul)}</div>${ring}</div>
      <div class="ttd">
        <div>Kuningan, ${esc(fmtTglPanjang(sekarang))}</div>
        <div>Mengetahui,</div>
        <div class="nama">Owner Rekamaya</div>
      </div>
    </div>
  </div>
  <script>window.onload = function () { window.focus(); window.print(); };<\/script>
</body></html>`;
}

//cetak laporan sesuai pilihan dialog lewat jendela baru; judul dokumen jadi nama file PDF bawaan
function cetakLaporan(jenis, pilihan) {
  let cfg;

  if (jenis === 'pendaftar') {
    const f = filterPendaftar(pilihan);
    if (!f.rows.length) { alert('Tidak ada data untuk dicetak pada filter ini.'); return; }

    //ID cetak: REG-0001 dst. menurut urutan waktu daftar (id pendaftaran asli berupa cap waktu panjang)
    const urutan = dataPendaftar().map(r => Number(r.id)).sort((a, b) => a - b);
    const idCetak = r => 'REG-' + String(urutan.indexOf(Number(r.id)) + 1).padStart(4, '0');
    const label = { 'Menunggu Approval': 'PENDING', 'Disetujui': 'DISETUJUI', 'Ditolak': 'DITOLAK' };
    const paket = getPaket();
    const hargaPaket = r => { const p = paket.find(x => x.nama === r.paket); return p ? p.harga : '-'; };
    const jml = s => f.rows.filter(r => r.status === s).length;
    const fs = pilihan.status;

    cfg = {
      judulDoc: namaFile(AWALAN_FILE.pendaftar, f.periode),
      judul: 'LAPORAN DATA PENDAFTARAN LAYANAN WIFI',
      subjudul: 'Periode: ' + labelPeriode(f.periode) + '   |   Filter status: ' + (fs ? label[fs] : 'SEMUA'),
      kolom: [
        { h: 'No', w: 25, rata: 'center' }, { h: 'ID', w: 55 }, { h: 'Nama Pelanggan', w: 90 },
        { h: 'Telepon', w: 75 }, { h: 'Paket', w: 80 }, { h: 'Harga', w: 85 },
        { h: 'Tgl Daftar', w: 60, rata: 'center' }, { h: 'Status', w: 65, rata: 'center' },
      ],
      baris: f.rows.map((r, i) => {
        const d = tglDaftar(r), st = label[r.status] || String(r.status || '-').toUpperCase();
        return [i + 1, idCetak(r), r.nama, r.telepon || '-', r.paket, hargaPaket(r),
        d ? fmtTgl(d) : (r.tanggal || '-'), { t: st, c: WARNA_STATUS[st], b: true }];
      }),
      ringkasan: {
        judul: 'Ringkasan', lebarLabel: 130,
        baris: [['Total pendaftar', f.rows.length], ['Disetujui', jml('Disetujui')],
        ['Menunggu (PENDING)', jml('Menunggu Approval')], ['Ditolak', jml('Ditolak')]],
      },
    };
  } else {
    const f = filterBayar(pilihan);
    if (!f.rows.length) { alert('Tidak ada data untuk dicetak pada filter ini.'); return; }

    const S = Pay.STATUS;
    const total = daftar => daftar.reduce((t, r) => t + (r.jumlah || 0), 0);
    const lunas = f.rows.filter(r => r.status === S.LUNAS);
    const menunggu = f.rows.filter(r => r.status === S.MENUNGGU);
    const tunggak = f.rows.filter(r => r.status === S.BELUM || r.status === S.TERLAMBAT);
    const fs = pilihan.status;

    cfg = {
      judulDoc: namaFile(AWALAN_FILE.bayar, f.periode),
      judul: 'LAPORAN PEMBAYARAN TAGIHAN WIFI',
      subjudul: 'Periode: ' + labelPeriode(f.periode) + '   |   Filter status: ' + (fs || 'SEMUA'),
      //kolom sama dengan template jasper, ditambah Status supaya tagihan belum lunas tetap terbaca
      kolom: [
        { h: 'No', w: 22, rata: 'center' }, { h: 'ID Bayar', w: 48 }, { h: 'Nama Pelanggan', w: 78 },
        { h: 'Paket', w: 76 }, { h: 'Jatuh Tempo', w: 58, rata: 'center' }, { h: 'Tgl Bayar', w: 58, rata: 'center' },
        { h: 'Metode', w: 58 }, { h: 'Nominal', w: 62, rata: 'right' }, { h: 'Status', w: 75, rata: 'center' },
      ],
      baris: f.rows.map((r, i) => [
        i + 1, r.id, r.nama, r.paket, Pay.tglIndo(r.jatuhTempo), Pay.tglIndo(r.tanggalBayar),
        r.metode || '-', Pay.rupiah(r.jumlah), { t: r.status, c: WARNA_STATUS[r.status], b: true },
      ]),
      ringkasan: {
        judul: 'Ringkasan Keuangan', lebarLabel: 200,
        baris: [['Total terkumpul (LUNAS)', Pay.rupiah(total(lunas))],
        ['Menunggu verifikasi admin', Pay.rupiah(total(menunggu))],
        ['Tunggakan (belum bayar + terlambat)', Pay.rupiah(total(tunggak))]],
      },
    };
  }

  const w = window.open('', '_blank');
  if (!w) { alert('Pop-up diblokir browser. Izinkan pop-up untuk situs ini lalu coba lagi.'); return; }
  w.document.open(); w.document.write(bangunHtmlLaporan(cfg)); w.document.close();
}

// ===== DIALOG CETAK =====
let jenisCetak = null;

//baca pilihan di dialog (bulan 0 = semua bulan)
function pilihanCetak() {
  const v = id => document.getElementById(id).value;
  return { bulan: Number(v('cetakBulan')), tahun: Number(v('cetakTahun')), status: v('cetakStatus') };
}

//buka dialog; bulan awal mengikuti filter tabel, kalau belum dipilih memakai bulan berjalan
function bukaDialogCetak(jenis) {
  jenisCetak = jenis;
  const idBulan = jenis === 'pendaftar' ? 'bulanPendaftar' : 'bulanBayar';
  const idTahun = jenis === 'pendaftar' ? 'tahunPendaftar' : 'tahunBayar';
  const idStatus = jenis === 'pendaftar' ? 'statusPendaftar' : 'statusBayar';

  isiFilterPeriode('cetakBulan', 'cetakTahun');
  document.getElementById('cetakBulan').value = document.getElementById(idBulan).value !== '0'
    ? document.getElementById(idBulan).value : String(new Date().getMonth() + 1);
  document.getElementById('cetakTahun').value = document.getElementById(idTahun).value;
  document.getElementById('cetakStatus').innerHTML = document.getElementById(idStatus).innerHTML;
  document.getElementById('cetakStatus').value = document.getElementById(idStatus).value;
  document.getElementById('cetakJudul').textContent =
    jenis === 'pendaftar' ? 'Cetak Laporan Pendaftaran' : 'Cetak Laporan Keuangan';

  perbaruiDialogCetak();
  openModal('modalCetak');
}

//tampilkan nama file hasil cetak dan jumlah data; tombol cetak mati kalau datanya kosong
function perbaruiDialogCetak() {
  const pilihan = pilihanCetak();
  const rows = (jenisCetak === 'pendaftar' ? filterPendaftar(pilihan) : filterBayar(pilihan)).rows;
  document.getElementById('cetakNama').textContent = namaFile(AWALAN_FILE[jenisCetak], pilihan, 'pdf');
  document.getElementById('cetakJumlah').textContent = rows.length
    ? rows.length + ' data akan dicetak.'
    : 'Tidak ada data pada periode ini.';
  document.getElementById('btnProsesCetak').disabled = !rows.length;
}

function prosesCetak() {
  const pilihan = pilihanCetak();
  closeModal('modalCetak');
  cetakLaporan(jenisCetak, pilihan);   //dipanggil langsung dari klik supaya pop-up tidak diblokir
}

isiFilterPeriode('bulanPendaftar', 'tahunPendaftar');
isiFilterPeriode('bulanBayar', 'tahunBayar');
//semua data diambil dari server dulu, lalu halaman dirender
muatDataOwner().then(ok => {
  if (!ok) alert('Sebagian data gagal dimuat. Pastikan server PHP berjalan dan Anda login sebagai owner, lalu muat ulang halaman.');
  renderAll();
});

// tombol menu untuk layar HP: sidebar disembunyikan dulu
(function () {
  const sidebar = document.querySelector('.sidebar');
  if (!sidebar) return;
  const tombol = document.createElement('button');
  tombol.type = 'button';
  tombol.className = 'menu-toggle';
  tombol.textContent = '☰';
  tombol.setAttribute('aria-label', 'Buka menu');
  const tirai = document.createElement('div');
  tirai.className = 'menu-tirai';
  const atur = buka => { sidebar.classList.toggle('open', buka); tirai.classList.toggle('open', buka); };
  tombol.onclick = () => atur(true);
  tirai.onclick = () => atur(false);
  sidebar.addEventListener('click', e => { if (e.target.closest('a')) atur(false); });
  document.body.append(tombol, tirai);
})();
