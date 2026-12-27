(function () {
  const role = localStorage.getItem('role');
  if (role !== 'admin') {
    alert('Akses ditolak! Silakan login sebagai admin.');
    location.href = 'login.html';
    return;
  }
  const name = localStorage.getItem('username') || 'Admin';
  document.getElementById('adminName').textContent  = name;
  document.getElementById('adminBadge').textContent = name;
})();

//Data pelanggan, pendaftaran, dan user ada di server. Di sini disimpan salinannya di memori;
//muatDataAdmin() mengisinya sebelum halaman dirender.
let PELANGGAN = [];
let USERS = [];

function getPelanggan() { return PELANGGAN; }
function getPendaftar() { return Pay.pendaftarList(); }
function getUsers()     { return USERS; }

const esc = Pay.esc;   //escape HTML supaya input pelanggan tidak bisa menyisipkan script

//panggil API; tanpa body = GET, dengan body = POST JSON. Selalu mengembalikan objek {ok, ...}
async function panggilApi(url, body) {
  try {
    const opsi = { credentials: 'same-origin' };
    if (body) {
      opsi.method  = 'POST';
      opsi.headers = { 'Content-Type': 'application/json' };
      opsi.body    = JSON.stringify(body);
    }
    return await (await fetch(url, opsi)).json();
  } catch (err) {
    return { ok: false, pesan: 'Tidak dapat terhubung ke server.' };
  }
}

async function muatDataAdmin() {
  const [paketOk, pendaftaranOk, pembayaranOk, pel, usr] = await Promise.all([
    muatPaket(), Pay.muatPendaftaran(), Pay.muatPembayaran(),
    panggilApi('api/pelanggan.php'), panggilApi('api/users.php'),
  ]);
  if (pel.ok) PELANGGAN = pel.pelanggan;
  if (usr.ok) USERS = usr.users;
  return paketOk && pendaftaranOk && pembayaranOk && pel.ok && usr.ok;
}

document.querySelectorAll('.menu li[data-target]').forEach(li => {
  li.addEventListener('click', function (e) {
    e.preventDefault();
    switchSection(this.dataset.target);
  });
});

//pindah menu dashboard lalu muat ulang datanya
function switchSection(id) {
  document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.menu li').forEach(l => l.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  const li = document.querySelector(`.menu li[data-target="${id}"]`);
  if (li) li.classList.add('active');
  renderAll();
}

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

function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.className = 'show ' + type;
  clearTimeout(t._timer);
  t._timer = setTimeout(() => { t.className = ''; }, 3000);
}

//dialog konfirmasi umum: aksi (cb) hanya dijalankan kalau pengguna menekan tombol OK
let _confirmCb = null;

function openConfirm(title, msg, okLabel, okClass, cb) {
  document.getElementById('confirmTitle').textContent = title;
  document.getElementById('confirmMsg').textContent   = msg;
  const btn = document.getElementById('confirmOkBtn');
  btn.textContent = okLabel;
  btn.className   = 'btn ' + okClass;
  _confirmCb = cb;
  document.getElementById('confirmDialog').classList.add('open');
}

function closeConfirm() {
  document.getElementById('confirmDialog').classList.remove('open');
  _confirmCb = null;
}

function runConfirm() {
  const cb = _confirmCb;
  closeConfirm();
  if (cb) cb();
}

function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', function (e) {
    if (e.target === this) this.classList.remove('open');
  });
});

function statusBadge(s) {
  const map = {
    'Menunggu Approval': 'waiting',
    'Disetujui': 'approved',
    'Ditolak':   'rejected',
    'Aktif':     'active',
    'Nonaktif':  'inactive',
  };
  return `<span class="badge badge-${map[s] || 'waiting'}">${esc(s)}</span>`;
}

function renderDashboard() {
  const pd = getPendaftar();
  const pl = getPelanggan();

  document.getElementById('statPelanggan').textContent = pl.filter(x => x.status === 'Aktif').length;
  document.getElementById('statMenunggu').textContent  = pd.filter(x => x.status === 'Menunggu Approval').length;
  document.getElementById('statDisetujui').textContent = pd.filter(x => x.status === 'Disetujui').length;

  const tbody  = document.getElementById('recentPendaftaran');
  const recent = [...pd].reverse().slice(0, 5);

  if (!recent.length) {
    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;color:#9ca3af;padding:24px">Belum ada pendaftaran</td></tr>`;
    return;
  }

  tbody.innerHTML = recent.map(r => `
    <tr>
      <td><strong>${esc(r.nama)}</strong></td>
      <td>${esc(r.paket)}</td>
      <td style="color:#9ca3af;font-size:12px">${esc(r.tanggal || '-')}</td>
      <td>${statusBadge(r.status)}</td>
      <td>
        ${r.status === 'Menunggu Approval'
          ? `<div class="action-group">
               <button class="btn btn-approve" onclick="approveItem(${r.id})"><i class="fi fi-rr-check"></i> Setujui</button>
               <button class="btn btn-reject"  onclick="rejectItem(${r.id})"><i class="fi fi-rr-cross"></i> Tolak</button>
             </div>`
          : '-'}
      </td>
    </tr>`
  ).join('');
}

function renderPendaftaran() {
  const data = getPendaftar();
  const q    = (document.getElementById('searchPendaftaran')?.value || '').toLowerCase();
  const fs   = document.getElementById('filterStatus')?.value || '';

  document.getElementById('countPendaftaran').textContent = data.length + ' pengajuan';

  const filtered = data.filter(x =>
    (!q  || x.nama.toLowerCase().includes(q) || x.paket.toLowerCase().includes(q)) &&
    (!fs || x.status === fs)
  );

  const tbody = document.getElementById('tablePendaftaran');

  if (!filtered.length) {
    tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state"><p>Tidak ada data pendaftaran</p></div></td></tr>`;
    return;
  }

  tbody.innerHTML = filtered.map((r, i) => `
    <tr>
      <td>${i + 1}</td>
      <td><strong>${esc(r.nama)}</strong></td>
      <td>${esc(r.alamat)}</td>
      <td>${esc(r.telepon || '-')}</td>
      <td>${esc(r.paket)}</td>
      <td style="font-size:12px;color:#9ca3af">${esc(r.tanggal || '-')}</td>
      <td>${statusBadge(r.status)}</td>
      <td>
        <div class="action-group">
          ${r.status === 'Menunggu Approval'
            ? `<button class="btn btn-approve" onclick="approveItem(${r.id})"><i class="fi fi-rr-check"></i> Setujui</button>
               <button class="btn btn-reject"  onclick="rejectItem(${r.id})"><i class="fi fi-rr-cross"></i> Tolak</button>`
            : ''}
          ${r.status === 'Disetujui'
            ? `<button class="btn btn-approve" onclick="waNotif(${r.id})"><i class="fi fi-brands-whatsapp"></i> WA</button>`
            : ''}
          <button class="btn btn-delete" onclick="hapusPendaftaran(${r.id})"><i class="fi fi-rr-trash"></i> Hapus</button>
        </div>
      </td>
    </tr>`
  ).join('');
}

//setujui pendaftaran: server memasukkannya ke data pelanggan, lalu tagihan pertama terbit
function approveItem(id) {
  openConfirm(
    'Setujui Pendaftaran',
    'Pendaftaran ini akan disetujui, ditambahkan ke Data Pelanggan, dan notifikasi WhatsApp akan dibuka.',
    'Setujui', 'btn-approve',
    async function () {
      const hasil = await Pay.aksiPendaftaran({ aksi: 'setujui', id: Number(id) });
      if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menyetujui pendaftaran.', 'error'); return; }
      if (hasil.pelanggan) PELANGGAN = hasil.pelanggan;
      await Pay.muatPembayaran(true);   //server sudah menerbitkan tagihan pertama saat disetujui

      showToast('Pendaftaran disetujui & tagihan pertama diterbitkan!', 'success');
      renderAll();
      waNotif(id);
    }
  );
}

function rejectItem(id) {
  openConfirm(
    'Tolak Pendaftaran',
    'Pendaftaran ini akan ditolak.',
    'Tolak', 'btn-reject',
    async function () {
      const hasil = await Pay.aksiPendaftaran({ aksi: 'tolak', id: Number(id), alasan: document.getElementById('alasanTolak').value });
      if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menolak pendaftaran.', 'error'); return; }
      showToast('Pendaftaran ditolak.', 'error');
      renderAll();
    }
  );
  const alasan = document.createElement('input');
  alasan.id = 'alasanTolak';
  alasan.maxLength = 150;
  alasan.placeholder = 'Alasan (boleh kosong)';
  alasan.style.cssText = 'display:block;width:100%;margin-top:12px;padding:8px';
  document.getElementById('confirmMsg').appendChild(alasan);
}

//buka WhatsApp dengan pesan persetujuan yang sudah terisi untuk pendaftar
function waNotif(id) {
  const data = getPendaftar();
  const r = data.find(x => Number(x.id) === Number(id));
  if (!r || !r.telepon) { showToast('Nomor telepon tidak tersedia.', 'error'); return; }
  const pesan =
    `Halo ${esc(r.nama)},\n\nPendaftaran internet Rekamaya Anda telah *disetujui*.\n\nPaket : ${esc(r.paket)}\n\nTim kami akan segera menghubungi Anda untuk proses instalasi.\n\nTerima kasih - Tim Rekamaya`;
  window.open(`https://wa.me/${r.telepon}?text=${encodeURIComponent(pesan)}`, '_blank');
}

function hapusPendaftaran(id) {
  openConfirm(
    'Hapus Data', 'Data pendaftaran ini akan dihapus permanen.', 'Hapus', 'btn-delete', async function () {
    const hasil = await Pay.aksiPendaftaran({ aksi: 'hapus', id: Number(id) });
    if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menghapus data.', 'error'); return; }
    showToast('Data dihapus.', 'error');
    renderAll();
  });
}

function renderPelanggan() {
  const data = getPelanggan();
  const q    = (document.getElementById('searchPelanggan')?.value || '').toLowerCase();
  const filtered = data.filter(x =>
    !q || x.nama.toLowerCase().includes(q) || x.alamat.toLowerCase().includes(q)
  );
  const tbody = document.getElementById('tablePelanggan');

  if (!filtered.length) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><p>Tidak ada data pelanggan</p></div></td></tr>`;
    return;
  }

  tbody.innerHTML = filtered.map((r, i) => `
    <tr>
      <td>${i + 1}</td>
      <td><strong>${esc(r.nama)}</strong></td>
      <td>${esc(r.alamat)}</td>
      <td>${esc(r.wa || '-')}</td>
      <td>${esc(r.paket)}</td>
      <td>${statusBadge(r.status)}</td>
      <td>
        <div class="action-group">
          <button class="btn btn-edit"   onclick="editPelanggan(${r.id})"><i class="fi fi-rr-pencil"></i> Edit</button>
          <button class="btn btn-delete" onclick="deletePelanggan(${r.id})"><i class="fi fi-rr-trash"></i> Hapus</button>
        </div>
      </td>
    </tr>`
  ).join('');
}

function openPelangganModal(id) {
  document.getElementById('modalPelangganTitle').textContent = id ? 'Edit Pelanggan' : 'Tambah Pelanggan';
  document.getElementById('editPelangganId').value = id || '';

  const sel = document.getElementById('inpPaket');
  sel.innerHTML = '<option value="">Pilih Paket</option>' +
    getPaket().map(p => `<option value="${esc(p.nama)}">${esc(p.nama)}</option>`).join('');

  if (id) {
    const r = getPelanggan().find(x => Number(x.id) === Number(id));
    if (r) {
      document.getElementById('inpNama').value   = r.nama;
      document.getElementById('inpAlamat').value = r.alamat;
      document.getElementById('inpWA').value     = r.wa || '';
      sel.value = r.paket;
      document.getElementById('inpStatus').value = r.status;
    }
  } else {
    ['inpNama', 'inpAlamat', 'inpWA'].forEach(x => document.getElementById(x).value = '');
    sel.value = '';
    document.getElementById('inpStatus').value = 'Aktif';
  }
  openModal('modalPelanggan');
}

function editPelanggan(id) { openPelangganModal(id); }

async function savePelanggan() {
  const nama   = document.getElementById('inpNama').value.trim();
  const alamat = document.getElementById('inpAlamat').value.trim();
  const wa     = document.getElementById('inpWA').value.trim();
  const paket  = document.getElementById('inpPaket').value;
  const status = document.getElementById('inpStatus').value;
  const editId = document.getElementById('editPelangganId').value;

  if (!nama || !alamat || !paket) { showToast('Nama, Alamat, dan Paket wajib diisi.', 'error'); return; }

  const pelanggan = { nama, alamat, wa, paket, status };
  if (editId) pelanggan.id = Number(editId);

  const hasil = await panggilApi('api/pelanggan.php', { aksi: 'simpan', pelanggan });
  if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menyimpan pelanggan.', 'error'); return; }

  PELANGGAN = hasil.pelanggan;
  showToast(editId ? 'Data pelanggan diperbarui!' : 'Pelanggan berhasil ditambahkan!', 'success');
  closeModal('modalPelanggan');
  renderAll();
}

function deletePelanggan(id) {
  openConfirm(
    'Hapus Pelanggan', 'Data pelanggan ini akan dihapus permanen.', 'Hapus', 'btn-delete', async function () {
    const hasil = await panggilApi('api/pelanggan.php', { aksi: 'hapus', id: Number(id) });
    if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menghapus pelanggan.', 'error'); return; }
    PELANGGAN = hasil.pelanggan;
    showToast('Pelanggan dihapus.', 'error');
    renderAll();
  });
}

function renderPaket() {
  const data  = getPaket();
  const tbody = document.getElementById('tablePaket');
  tbody.innerHTML = data.map((p, i) => `
    <tr>
      <td>${i + 1}</td>
      <td><strong>${esc(p.nama)}</strong>${p.populer ? ' <span class="badge badge-approved">Populer</span>' : ''}
        ${p.deskripsi ? `<div style="font-size:12px;color:#9ca3af">${esc(p.deskripsi)}</div>` : ''}</td>
      <td>${esc(p.speed)}</td>
      <td>${esc(p.harga)}</td>
      <td>
        <div class="action-group">
          <button class="btn btn-edit"   onclick="editPaket(${p.id})"><i class="fi fi-rr-pencil"></i> Edit</button>
          <button class="btn btn-delete" onclick="deletePaket(${p.id})"><i class="fi fi-rr-trash"></i> Hapus</button>
        </div>
      </td>
    </tr>`
  ).join('');
}

function openPaketModal(id) {
  document.getElementById('modalPaketTitle').textContent = id ? 'Edit Paket' : 'Tambah Paket';
  document.getElementById('editPaketId').value = id || '';

  if (id) {
    const p = getPaket().find(x => Number(x.id) === Number(id));
    if (p) {
      document.getElementById('inpPaketNama').value  = p.nama;
      document.getElementById('inpPaketSpeed').value = p.speed;
      document.getElementById('inpPaketHarga').value = p.harga;
      document.getElementById('inpPaketDesk').value  = p.deskripsi || '';
      document.getElementById('inpPaketFitur').value = (p.fitur || []).join('\n');
      document.getElementById('inpPaketPopuler').checked = !!p.populer;
    }
  } else {
    ['inpPaketNama', 'inpPaketSpeed', 'inpPaketHarga', 'inpPaketDesk', 'inpPaketFitur'].forEach(x => document.getElementById(x).value = '');
    document.getElementById('inpPaketPopuler').checked = false;
  }
  openModal('modalPaket');
}

function editPaket(id) { openPaketModal(id); }

async function savePaket() {
  const nama   = document.getElementById('inpPaketNama').value.trim();
  const speed  = document.getElementById('inpPaketSpeed').value.trim();
  const harga  = document.getElementById('inpPaketHarga').value.trim();
  const deskripsi = document.getElementById('inpPaketDesk').value.trim();
  const fitur   = document.getElementById('inpPaketFitur').value.split('\n').map(x => x.trim()).filter(Boolean);
  const populer = document.getElementById('inpPaketPopuler').checked;
  const editId = document.getElementById('editPaketId').value;

  if (!nama || !speed || !harga) { showToast('Nama, kecepatan, dan harga wajib diisi.', 'error'); return; }

  //disimpan ke server (data/paket.json); server yang membuat id dan menjaga hanya satu paket populer
  const paket = { nama, speed, harga, deskripsi, fitur, populer };
  if (editId) paket.id = Number(editId);

  const hasil = await kirimPaket({ aksi: 'simpan', paket });
  if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menyimpan paket.', 'error'); return; }

  showToast(editId ? 'Paket diperbarui!' : 'Paket ditambahkan!', 'success');
  closeModal('modalPaket');
  renderAll();
}

function deletePaket(id) {
  openConfirm(
    'Hapus Paket', 'Paket ini akan dihapus permanen.', 'Hapus', 'btn-delete', async function () {
    const hasil = await kirimPaket({ aksi: 'hapus', id: Number(id) });
    if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menghapus paket.', 'error'); return; }
    showToast('Paket dihapus.', 'error');
    renderAll();
  });
}

function renderUsers() {
  const data  = getUsers();
  document.getElementById('countUsers').textContent = data.length + ' user';
  const tbody = document.getElementById('tableUsers');

  if (!data.length) {
    tbody.innerHTML = `<tr><td colspan="4"><div class="empty-state"><p>Belum ada user terdaftar</p></div></td></tr>`;
    return;
  }

  tbody.innerHTML = data.map((u, i) => `
    <tr>
      <td>${i + 1}</td>
      <td><strong>${esc(u.username)}</strong></td>
      <td><span class="badge badge-${u.role === 'admin' ? 'approved' : 'active'}">${esc(u.role || 'user')}</span></td>
      <td>
        ${u.role === 'user'
          ? `<button class="btn btn-outline" data-u="${esc(u.username)}" onclick="resetPassword(this.dataset.u)">Reset Password</button>
             <button class="btn btn-delete" data-u="${esc(u.username)}" onclick="deleteUser(this.dataset.u)"><i class="fi fi-rr-trash"></i> Hapus</button>`
          : '-'}
      </td>
    </tr>`
  ).join('');
}

function deleteUser(username) {
  openConfirm(
    'Hapus User', `Akun "${username}" akan dihapus permanen.`, 'Hapus', 'btn-delete', async function () {
    const hasil = await panggilApi('api/users.php', { aksi: 'hapus', username });
    if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menghapus user.', 'error'); return; }
    USERS = hasil.users;
    showToast('User dihapus.', 'error');
    renderAll();
  });
}


//tabel validasi pembayaran beserta angka ringkas dan penanda antrean di menu
function renderPembayaran() {
  const semua = Pay.ambilTerbaru();
  const q  = (document.getElementById('searchPembayaran')?.value || '').toLowerCase();
  const fs = document.getElementById('filterBayar')?.value || '';

  const hitung = s => semua.filter(x => x.status === s).length;
  document.getElementById('statBayarMenunggu').textContent = hitung(Pay.STATUS.MENUNGGU);
  document.getElementById('statBayarLunas').textContent    = hitung(Pay.STATUS.LUNAS);
  document.getElementById('statBayarBelum').textContent    = hitung(Pay.STATUS.BELUM);
  document.getElementById('statBayarTelat').textContent    = hitung(Pay.STATUS.TERLAMBAT);
  document.getElementById('countPembayaran').textContent   = semua.length + ' tagihan';

  const badge = document.getElementById('menuCountBayar');
  const antre = hitung(Pay.STATUS.MENUNGGU);
  badge.textContent = antre;
  badge.style.display = antre ? 'inline-block' : 'none';

  //yang menunggu verifikasi di atas, sisanya terbaru dulu
  const urut = [...semua].sort((a, b) => {
    const pa = a.status === Pay.STATUS.MENUNGGU ? 0 : 1;
    const pb = b.status === Pay.STATUS.MENUNGGU ? 0 : 1;
    return pa - pb || b.periode.localeCompare(a.periode) || b.id.localeCompare(a.id);
  });

  const filtered = urut.filter(x =>
    (!q || (x.nama || '').toLowerCase().includes(q) || (x.username || '').toLowerCase().includes(q)
        || x.id.toLowerCase().includes(q) || (x.paket || '').toLowerCase().includes(q)) &&
    (!fs || x.status === fs)
  );

  const tbody = document.getElementById('tablePembayaran');
  if (!filtered.length) {
    tbody.innerHTML = `<tr><td colspan="9"><div class="empty-state"><p>Tidak ada data pembayaran</p></div></td></tr>`;
    return;
  }

  tbody.innerHTML = filtered.map(r => {
    const bisaProses = r.status !== Pay.STATUS.LUNAS && r.status !== Pay.STATUS.DIBATALKAN;
    const metode = r.metode
      ? Pay.esc(r.metode) + (r.referensi ? `<div style="font-size:11px;color:#9ca3af">Ref: ${Pay.esc(r.referensi)}</div>` : '')
        + (r.bukti ? `<div><a href="${Pay.urlBukti(r.id)}" target="_blank" rel="noopener" style="font-size:12px;font-weight:600">Lihat bukti</a></div>` : '')
      : '-';
    return `
    <tr>
      <td><strong>${r.id}</strong></td>
      <td>${Pay.esc(r.nama)}<div style="font-size:11px;color:#9ca3af">${Pay.esc(r.username)}</div></td>
      <td>${Pay.namaPeriode(r.periode)}</td>
      <td>${Pay.esc(r.paket)}</td>
      <td>${Pay.rupiah(r.jumlah)}</td>
      <td>${Pay.tglIndo(r.jatuhTempo)}</td>
      <td>${metode}</td>
      <td>${Pay.badge(r.status)}${r.status === Pay.STATUS.LUNAS ? `<div style="font-size:11px;color:#9ca3af">${Pay.tglIndo(r.tanggalBayar)}</div>` : ''}</td>
      <td>
        <div class="action-group">
          ${bisaProses
            ? `<button class="btn btn-approve" onclick="lunasiBayar('${r.id}')"><i class="fi fi-rr-check"></i> ${r.status === Pay.STATUS.MENUNGGU ? 'Validasi' : 'Tandai Lunas'}</button>`
            : ''}
          ${r.status === Pay.STATUS.MENUNGGU
            ? `<button class="btn btn-reject" onclick="tolakBayar('${r.id}')"><i class="fi fi-rr-cross"></i> Tolak</button>`
            : ''}
          ${bisaProses && r.status !== Pay.STATUS.MENUNGGU
            ? `<button class="btn btn-delete" onclick="batalkanBayar('${r.id}')"><i class="fi fi-rr-ban"></i> Batalkan</button>`
            : ''}
        </div>
      </td>
    </tr>`;
  }).join('');
}

//validasi pembayaran dari pelanggan, atau tandai lunas manual (mis. bayar tunai)
function lunasiBayar(id) {
  const r = Pay.semua().find(x => x.id === id);
  if (!r) return;
  const dariPelanggan = r.status === Pay.STATUS.MENUNGGU;
  openConfirm(
    dariPelanggan ? 'Validasi Pembayaran' : 'Tandai Lunas',
    dariPelanggan
      ? `Pembayaran ${r.id} (${esc(r.nama)}, ${Pay.rupiah(r.jumlah)}) via ${r.metode} akan dinyatakan LUNAS.`
      : `Tagihan ${r.id} (${esc(r.nama)}) belum diajukan pelanggan. Tandai lunas secara manual (mis. dibayar tunai)?`,
    'Ya, Lunas', 'btn-approve',
    async function () {
      const hasil = await Pay.lunas(id);
      if (hasil.ok) showToast('Pembayaran ' + id + ' dinyatakan lunas.', 'success');
      else showToast(hasil.pesan || 'Tagihan tidak bisa diproses.', 'error');
      renderAll();
    }
  );
}

function tolakBayar(id) {
  document.getElementById('tolakBayarId').value = id;
  document.getElementById('inpAlasanTolak').value = '';
  openModal('modalTolakBayar');
}

async function simpanTolakBayar() {
  const id = document.getElementById('tolakBayarId').value;
  const alasan = document.getElementById('inpAlasanTolak').value.trim();
  const hasil = await Pay.tolak(id, alasan);
  if (hasil.ok) showToast('Pembayaran ditolak. Pelanggan dapat mengajukan ulang.', 'error');
  else showToast(hasil.pesan || 'Pembayaran tidak bisa ditolak.', 'error');
  closeModal('modalTolakBayar');
  renderAll();
}

//tagihan yang dibatalkan tidak diterbitkan ulang oleh penerbitan bulanan
function batalkanBayar(id) {
  openConfirm('Batalkan Tagihan', 'Tagihan ' + id + ' akan dibatalkan dan tidak diterbitkan ulang.',
    'Batalkan', 'btn-delete', async function () {
      const hasil = await Pay.batalkan(id);
      if (hasil.ok) showToast('Tagihan dibatalkan.', 'error');
      else showToast(hasil.pesan || 'Tagihan tidak bisa dibatalkan.', 'error');
      renderAll();
    });
}

async function terbitkanTagihan() {
  const hasil = await Pay.terbitkanTagihanBulanan();
  if (!hasil.ok) { showToast(hasil.pesan || 'Gagal menerbitkan tagihan.', 'error'); return; }
  const baru = hasil.baru;
  showToast(baru > 0 ? baru + ' tagihan baru diterbitkan.' : 'Semua tagihan sudah terbit.', baru > 0 ? 'success' : 'error');
  renderAll();
}

function renderAll() {
  renderDashboard();
  renderPendaftaran();
  renderPelanggan();
  renderPembayaran();
  renderPaket();
  renderUsers();
}

//semua data diambil dari server dulu (server menerbitkan tagihan yang belum ada), lalu halaman dirender
muatDataAdmin().then(ok => {
  if (!ok) alert('Sebagian data gagal dimuat. Pastikan server PHP berjalan dan Anda login sebagai admin, lalu muat ulang halaman.');
  renderAll();
});

function resetPassword(username) {
  openConfirm('Reset Password', `Password baru untuk "${username}" (minimal 6 karakter).`, 'Simpan', 'btn-delete', async function () {
    const baru = document.getElementById('passwordBaru').value;
    const hasil = await panggilApi('api/password.php', { aksi: 'reset', username, baru });
    showToast(hasil.pesan || 'Gagal mengubah password.', hasil.ok ? 'success' : 'error');
  });
  const input = document.createElement('input');
  input.id = 'passwordBaru';
  input.type = 'text';
  input.placeholder = 'Password baru';
  input.style.cssText = 'display:block;width:100%;margin-top:12px;padding:10px';
  document.getElementById('confirmMsg').appendChild(input);
}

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
