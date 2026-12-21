(function guard() {
  const role = localStorage.getItem('role');
  if (role !== 'user') {
    alert('Silakan login sebagai pelanggan terlebih dahulu.');
    location.href = 'login.html?next=pembayaran.html';
    return;
  }
  document.getElementById('payUser').textContent = localStorage.getItem('username') || '';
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

function showToast(msg, type) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.className = 'show ' + (type || 'success');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => { t.className = ''; }, 3000);
}

//ikon Flaticon (Uicons), stylesheet dimuat di pembayaran.html
const ICON = {
  receipt: '<i class="fi fi-rr-receipt"></i>',
  alert:   '<i class="fi fi-rr-exclamation"></i>',
  clock:   '<i class="fi fi-rr-clock"></i>',
  bank:    '<i class="fi fi-rr-bank"></i>',
  wallet:  '<i class="fi fi-rr-wallet"></i>',
};

let terpilihId = null;

function tagihanSaya() {
  const username = localStorage.getItem('username');
  return Pay.ambilTerbaru()
    .filter(p => p.username === username)
    .sort((a, b) => b.periode.localeCompare(a.periode));
}

function renderSummary(list) {
  const S = Pay.STATUS;
  const belum = list.filter(p => p.status === S.BELUM || p.status === S.TERLAMBAT);
  const telat = list.filter(p => p.status === S.TERLAMBAT).length;
  const verif = list.filter(p => p.status === S.MENUNGGU).length;
  const total = belum.reduce((s, p) => s + (p.jumlah || 0), 0);
  //tagihan dengan jatuh tempo paling dekat
  const next  = belum.slice().sort((a, b) => a.jatuhTempo.localeCompare(b.jatuhTempo))[0];
  const nama  = Pay.esc(localStorage.getItem('username') || '');

  let utama;
  if (next) {
    utama = `
      <div class="hero-label">Total yang harus dibayar</div>
      <div class="hero-total">${Pay.rupiah(total)}</div>
      <p class="hero-due">Jatuh tempo terdekat <b>${Pay.tglIndo(next.jatuhTempo)}</b> &middot; ${Pay.sisaWaktu(next)}</p>
      <button class="hero-btn" onclick="bayarTagihan('${next.id}')">Bayar Sekarang</button>`;
  } else {
    const pesan = verif ? 'Pembayaran sedang diverifikasi admin'
                : list.length ? 'Semua tagihan sudah lunas' : 'Belum ada tagihan';
    utama = `<div class="hero-label">Status tagihan</div><div class="hero-total hero-ok">${pesan}</div>`;
  }

  document.getElementById('paySummary').innerHTML = `
    <div class="hero-main">
      <div class="hero-hi">Halo, ${nama}</div>
      ${utama}
    </div>
    <div class="hero-stats">
      <div class="hero-stat">${ICON.receipt}<b>${belum.length}</b><span>Belum dibayar</span></div>
      <div class="hero-stat">${ICON.alert}<b>${telat}</b><span>Terlambat</span></div>
      <div class="hero-stat">${ICON.clock}<b>${verif}</b><span>Menunggu verifikasi</span></div>
    </div>`;
}

function renderTagihan() {
  const list = tagihanSaya();
  renderSummary(list);
  document.getElementById('countTagihan').textContent = list.length + ' tagihan';

  const box = document.getElementById('tableTagihan');
  if (!list.length) {
    box.innerHTML = `<div class="empty-state"><p>Belum ada tagihan. Tagihan terbit setelah pendaftaran Anda disetujui admin.</p></div>`;
    document.getElementById('payDetail').style.display = 'none';
    return;
  }

  box.innerHTML = list.map(p => `
    <div class="inv-card ${p.id === terpilihId ? 'selected' : ''}" data-st="${p.status.toLowerCase().replace(/\s+/g, '-')}" onclick="pilihTagihan('${p.id}')">
      <div class="inv-top"><span class="inv-period">${Pay.namaPeriode(p.periode)}</span>${Pay.badge(p.status)}</div>
      <div class="inv-paket">${Pay.esc(p.paket)}</div>
      <div class="inv-price">${Pay.esc(p.harga)}</div>
      <div class="inv-meta"><span>${p.id}</span><span>Jatuh tempo ${Pay.tglIndo(p.jatuhTempo)}</span></div>
    </div>`).join('');

  //pilih otomatis tagihan yang paling perlu dibayar
  if (!terpilihId || !list.some(p => p.id === terpilihId)) {
    const target = list.slice().reverse().find(p => p.status === Pay.STATUS.TERLAMBAT || p.status === Pay.STATUS.BELUM) || list[0];
    terpilihId = target.id;
    renderTagihan();
    return;
  }
  tampilDetail();
}

//dari tombol "Bayar Sekarang": pilih tagihan lalu geser ke form pembayaran
function bayarTagihan(id) {
  pilihTagihan(id);
  document.getElementById('payDetail').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function pilihTagihan(id) {
  terpilihId = id;
  resetForm();
  renderTagihan();
}

//alur status tagihan: terbit, diajukan, lunas
function renderStepper(p) {
  const S = Pay.STATUS, box = document.getElementById('payStepper');
  if (p.status === S.DIBATALKAN) { box.innerHTML = '<div class="pay-cancel">Tagihan ini dibatalkan</div>'; return; }
  const diajukan = p.status === S.MENUNGGU || p.status === S.LUNAS;
  const langkah = [['Tagihan terbit', true], ['Pembayaran diajukan', diajukan], ['Lunas', p.status === S.LUNAS]];
  box.innerHTML = langkah.map(([t, ok], i) =>
    `<div class="step ${ok ? 'done' : ''}"><span class="step-dot">${ok ? '&#10003;' : i + 1}</span><span class="step-label">${t}</span></div>`).join('');
}

function tampilDetail() {
  const p = Pay.ambilTerbaru().find(x => x.id === terpilihId);
  if (!p) return;
  document.getElementById('payDetail').style.display = 'grid';
  renderStepper(p);
  document.getElementById('dID').textContent      = p.id;
  document.getElementById('dPeriode').textContent = Pay.namaPeriode(p.periode);
  document.getElementById('dPaket').textContent   = p.paket;
  document.getElementById('dHarga').textContent   = p.harga;
  document.getElementById('dTempo').textContent   = Pay.tglIndo(p.jatuhTempo);
  document.getElementById('dSisa').textContent    = (p.status === Pay.STATUS.LUNAS) ? '-' : Pay.sisaWaktu(p);
  document.getElementById('dStatus').innerHTML    = Pay.badge(p.status) +
    (p.bukti ? `<a class="bukti-link" href="${Pay.urlBukti(p.id)}" target="_blank" rel="noopener">Lihat bukti</a>` : '');

  const cat = document.getElementById('dCatatan');
  if (p.catatan) { cat.textContent = p.catatan; cat.style.display = 'block'; }
  else           { cat.style.display = 'none'; }

  //form aktif hanya kalau tagihan boleh dibayar
  const bisa = (p.status === Pay.STATUS.BELUM || p.status === Pay.STATUS.TERLAMBAT);
  document.getElementById('formBayar').classList.toggle('disabled', !bisa);
}

function renderMetode() {
  //warna khas tiap metode; ikon: bank untuk transfer, dompet untuk e-wallet
  const ikon = { 'Transfer Bank': ['bank', '#0b5cab'], 'DANA': ['wallet', '#118eea'], 'OVO': ['wallet', '#4c2a86'], 'GoPay': ['wallet', '#00aa13'] };
  document.getElementById('payMethods').innerHTML = Object.keys(Pay.METODE).map(m => {
    const [i, c] = ikon[m] || ['wallet', '#7F77DD'];
    return `<label class="method"><input type="radio" name="metode" value="${Pay.esc(m)}" onchange="tampilPetunjuk()">
      <span class="method-ico" style="background:${c}">${ICON[i]}</span><span class="method-name">${Pay.esc(m)}</span></label>`;
  }).join('');
}

function metodeTerpilih() {
  const r = document.querySelector('input[name="metode"]:checked');
  return r ? r.value : '';
}

function tampilPetunjuk() {
  const m = metodeTerpilih();
  const p = Pay.semua().find(x => x.id === terpilihId);
  const box = document.getElementById('payInstruksi');
  if (!m || !p) { box.textContent = 'Pilih metode untuk melihat petunjuk pembayaran.'; return; }
  const t = Pay.METODE[m];
  const bank = m === 'Transfer Bank';
  const baris = [[bank ? 'Bank' : 'Metode', t.label], [bank ? 'No. Rekening' : 'Nomor', t.nomor, true],
                 ['Atas Nama', t.an], ['Jumlah', p.harga]];
  box.innerHTML = baris.map(([k, v, salin]) =>
    `<div class="ins-row"><span>${k}</span><b>${Pay.esc(v)}</b>` +
    (salin ? `<button type="button" class="ins-copy" onclick="salinNomor('${v}', this)">Salin</button>` : '') + '</div>').join('');
}

//salin nomor rekening/e-wallet (cadangan lewat execCommand kalau clipboard tidak tersedia)
function salinNomor(teks, tombol) {
  const selesai = () => { tombol.textContent = 'Tersalin'; setTimeout(() => { tombol.textContent = 'Salin'; }, 1500); };
  if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(teks).then(selesai); return; }
  const ta = document.createElement('textarea');
  ta.value = teks; document.body.appendChild(ta); ta.select();
  document.execCommand('copy'); ta.remove(); selesai();
}

function resetForm() {
  document.querySelectorAll('input[name="metode"]').forEach(r => r.checked = false);
  document.getElementById('chkSudah').checked = false;
  document.getElementById('inpReferensi').value = '';
  document.getElementById('inpBukti').value = '';
  document.getElementById('previewBukti').style.display = 'none';
  document.getElementById('payInstruksi').textContent = 'Pilih metode untuk melihat petunjuk pembayaran.';
}

//perkecil foto sebelum dikirim (foto HP bisa 5 MB lebih): sisi terpanjang 1280 px, JPEG kualitas 80%
//hasilnya data URL, biasanya hanya 150-400 KB
function kompresGambar(file) {
  return new Promise((resolve, reject) => {
    if (!file || !/^image\//.test(file.type)) { reject(new Error('File harus berupa gambar.')); return; }
    const url = URL.createObjectURL(file);
    const img = new Image();
    img.onload = () => {
      const skala = Math.min(1, 1280 / Math.max(img.naturalWidth, img.naturalHeight));
      const canvas = document.createElement('canvas');
      canvas.width  = Math.max(1, Math.round(img.naturalWidth  * skala));
      canvas.height = Math.max(1, Math.round(img.naturalHeight * skala));
      const ctx = canvas.getContext('2d');
      if (!ctx) { URL.revokeObjectURL(url); reject(new Error('Browser tidak dapat memproses gambar ini.')); return; }
      ctx.fillStyle = '#ffffff';                       //latar putih untuk PNG transparan
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      URL.revokeObjectURL(url);
      resolve(canvas.toDataURL('image/jpeg', 0.8));
    };
    img.onerror = () => { URL.revokeObjectURL(url); reject(new Error('Gambar tidak bisa dibaca. Coba foto lain.')); };
    img.src = url;
  });
}

//pratinjau gambar yang dipilih
function previewBukti() {
  const file = document.getElementById('inpBukti').files[0];
  const img  = document.getElementById('previewBukti');
  if (!file || !/^image\//.test(file.type)) { img.style.display = 'none'; return; }
  img.src = URL.createObjectURL(file);
  img.style.display = 'block';
}

//kirim pembayaran ke admin untuk divalidasi
async function bayarSekarang() {
  if (!terpilihId) { showToast('Pilih tagihan terlebih dahulu.', 'error'); return; }

  const metode = metodeTerpilih();
  if (!metode) { showToast('Pilih metode pembayaran terlebih dahulu.', 'error'); return; }
  const fileBukti = document.getElementById('inpBukti').files[0];
  if (!fileBukti) { showToast('Unggah bukti pembayaran terlebih dahulu.', 'error'); return; }
  if (!document.getElementById('chkSudah').checked) {
    showToast('Centang konfirmasi pembayaran terlebih dahulu.', 'error'); return;
  }
  if (!confirm('Apakah Anda yakin sudah melakukan pembayaran melalui ' + metode + '?')) return;

  let bukti;
  try { bukti = await kompresGambar(fileBukti); }
  catch (err) { showToast(err.message, 'error'); return; }

  const hasil = await Pay.ajukan(terpilihId, metode, document.getElementById('inpReferensi').value.trim(), bukti);
  if (!hasil.ok) { showToast(hasil.pesan || 'Pembayaran gagal diajukan.', 'error'); return; }

  showToast('Pembayaran diajukan. Menunggu verifikasi admin.', 'success');
  resetForm();
  renderTagihan();
}

renderMetode();
//tagihan diambil dari server (server juga menerbitkan tagihan bulanan yang belum ada)
Pay.muatPembayaran().then(ok => {
  if (!ok) alert('Data tagihan gagal dimuat. Pastikan server PHP berjalan dan Anda sudah login, lalu muat ulang halaman.');
  renderTagihan();
});
