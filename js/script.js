//localStorage hanya cermin untuk tampilan; yang sah adalah session di server (api/me.php).
//Kalau berbeda (mis. sesi habis karena browser ditutup), samakan lalu muat ulang sekali.
(function sinkronSesi() {
  fetch('api/me.php', { credentials: 'same-origin' })
    .then(res => res.json())
    .then(d => {
      const user = d.ok ? d.user : null;
      const role = localStorage.getItem('role');
      const nama = localStorage.getItem('username');
      const sama = user ? (role === user.role && nama === user.username) : !role;
      if (sama) { sessionStorage.removeItem('sinkron'); return; }
      if (sessionStorage.getItem('sinkron')) return;   //cegah muat ulang berulang
      sessionStorage.setItem('sinkron', '1');
      if (user) {
        localStorage.setItem('role', user.role);
        localStorage.setItem('username', user.username);
        localStorage.setItem('currentUser', JSON.stringify({ username: user.username, role: user.role }));
      } else {
        ['role', 'username', 'currentUser'].forEach(k => localStorage.removeItem(k));
      }
      location.reload();
    })
    .catch(() => {});   //server tidak terjangkau: biarkan apa adanya
})();

document.addEventListener('DOMContentLoaded', function () {

  //form pendaftaran hanya untuk pelanggan yang sudah login; arahkan ke login sejak awal
  if (document.getElementById('paketSelect') && document.getElementById('nama') &&
      localStorage.getItem('role') !== 'user') {
    alert('Silakan login atau daftar akun terlebih dahulu untuk mendaftar paket.');
    location.href = 'login.html?next=' + encodeURIComponent('daftar.html' + location.search);
    return;
  }

  //paket diambil dari server; kartu dan dropdown dirender setelah datanya datang
  muatPaket().then(ok => {
    if (!ok) {
      const grid = document.getElementById('pkgGrid');
      if (grid) grid.innerHTML = '<p style="text-align:center;color:var(--text-secondary)">Data paket gagal dimuat. Pastikan server berjalan, lalu muat ulang halaman.</p>';
      return;
    }
    renderPaketSection();
    renderPaketDropdown();
    document.querySelectorAll('.pkg-card').forEach(animasiMasuk);
  });

  const hamburger  = document.querySelector('.nav-hamburger');
  const mobileNav  = document.querySelector('.mobile-nav');
  const mobileClose = document.querySelector('.mobile-nav-close');

  if (hamburger && mobileNav && mobileClose) {
    hamburger.addEventListener('click', () => {
      mobileNav.classList.add('open');
      document.body.style.overflow = 'hidden';
    });

    mobileClose.addEventListener('click', closeMobileNav);

    mobileNav.addEventListener('click', function (e) {
      if (e.target === mobileNav) closeMobileNav();
    });

    function closeMobileNav() {
      mobileNav.classList.remove('open');
      document.body.style.overflow = '';
    }

    document.querySelectorAll('.mobile-nav-links a').forEach(link => {
      link.addEventListener('click', closeMobileNav);
    });
  }

  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.style.boxShadow = window.scrollY > 20
        ? '0 2px 16px rgba(0,0,0,0.08)'
        : 'none';
    });
  }

  const pkgTabs     = document.querySelectorAll('.pkg-tab');
  const pkgContents = document.querySelectorAll('.pkg-content');

  pkgTabs.forEach(tab => {
    tab.addEventListener('click', function () {
      const target = this.dataset.tab;

      pkgTabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');

      pkgContents.forEach(content => {
        content.classList.remove('active');
        content.style.display = 'none';
      });

      const active = document.querySelector(`.pkg-content[data-tab="${target}"]`);
      if (active) {
        active.style.display = 'grid';
        active.classList.add('active');
      }
    });
  });

  if (pkgContents.length > 0) {
    pkgContents.forEach((c, i) => {
      c.style.display = i === 0 ? 'grid' : 'none';
    });
  }

  document.querySelectorAll('.faq-item').forEach(item => {
    item.querySelector('.faq-question').addEventListener('click', function () {
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(fi => fi.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    });
  });

  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#') {          //link kosong ("#"): jangan dipakai sebagai selector
        e.preventDefault();
        return;
      }
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const top = target.getBoundingClientRect().top + window.scrollY - 80;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  const animateEls = document.querySelectorAll(
    '.why-card, .pkg-card, .tech-card, .testi-card, .area-item, .faq-item'
  );

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.style.opacity    = '1';
          entry.target.style.transform  = entry.target.classList.contains('popular')
            ? 'scale(1.03) translateY(0)'
            : 'translateY(0)';
        }, i * 60);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  //efek muncul saat di-scroll; dipakai juga untuk kartu paket yang dirender setelah data datang
  const animasiMasuk = el => {
    el.style.opacity   = '0';
    el.style.transform = el.classList.contains('popular')
      ? 'scale(1.03) translateY(20px)'
      : 'translateY(20px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
  };
  animateEls.forEach(animasiMasuk);

  const waNumber = '6281336399993';
  document.querySelectorAll('.btn-wa').forEach(button => {
    button.addEventListener('click', function () {
      const pesan = 'Halo Admin Rekamaya, saya ingin bertanya mengenai layanan internet Rekamaya.';
      window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(pesan)}`, '_blank');
    });
  });

  const sections  = document.querySelectorAll('section[id]');
  const navLinks  = document.querySelectorAll('.nav-links a');

  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        navLinks.forEach(link => {
          link.style.color = link.getAttribute('href') === `#${entry.target.id}`
            ? 'var(--purple)'
            : '';
        });
      }
    });
  }, { threshold: 0.4 });

  sections.forEach(sec => sectionObserver.observe(sec));

});


//login dicek ke server (api/login.php). Sesi disimpan di session PHP.
//localStorage (role & username) sementara masih diisi karena halaman lain belum dipindah ke PHP.
async function login() {
  const username = document.getElementById('username')?.value.trim();
  const password = document.getElementById('password')?.value.trim();

  if (!username || !password) {
    alert('Username dan Password wajib diisi!');
    return;
  }

  try {
    const res = await fetch('api/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({
        username,
        password,
        next: new URLSearchParams(location.search).get('next')
      })
    });
    const data = await res.json();

    if (!data.ok) {
      alert(data.pesan || 'Username atau password salah!');
      return;
    }

    localStorage.setItem('role', data.role);
    localStorage.setItem('username', data.username);
    localStorage.setItem('currentUser', JSON.stringify({ username: data.username, role: data.role }));
    location.href = data.redirect;
  } catch (err) {
    alert('Tidak dapat terhubung ke server. Pastikan server PHP sudah berjalan.');
  }
}

//registrasi dikirim ke server (api/register.php); password disimpan dalam bentuk hash
async function registerUser() {
  const username = document.getElementById('username')?.value.trim();
  const password = document.getElementById('password')?.value.trim();
  const confirmPassword = document.getElementById('confirmPassword')?.value.trim();

  if (!username || !password || !confirmPassword) {
    alert('Username, Password, dan Konfirmasi Password wajib diisi!');
    return;
  }

  if (password !== confirmPassword) {
    alert('Konfirmasi password tidak sama!');
    return;
  }

  try {
    const res = await fetch('api/register.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ username, password, confirmPassword })
    });
    const data = await res.json();

    if (!data.ok) {
      alert(data.pesan || 'Registrasi gagal!');
      return;
    }

    alert(data.pesan);
    window.location.href = 'login.html';
  } catch (err) {
    alert('Tidak dapat terhubung ke server. Pastikan server PHP sudah berjalan.');
  }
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

//kirim pendaftaran paket, statusnya "Menunggu Approval" sampai disetujui admin
async function daftar() {
  const nama    = document.getElementById('nama')?.value.trim();
  const alamat  = document.getElementById('alamat')?.value.trim();
  const telepon = document.getElementById('telepon')?.value.trim();
  const paket   = document.getElementById('paketSelect')?.value;

  if (!nama || !alamat || !telepon || !paket) {
    alert('Semua data wajib diisi!');
    return;
  }

  const currentUser = JSON.parse(localStorage.getItem('currentUser'));
  if (!currentUser || localStorage.getItem('role') !== 'user') {
    alert('Silakan login sebagai pelanggan terlebih dahulu!');
    window.location.href = 'login.html?next=' + encodeURIComponent('daftar.html' + location.search);
    return;
  }

  //dikirim ke server (api/pendaftaran.php); server yang mengecek login, paket, dan pendaftaran ganda
  try {
    const res = await fetch('api/pendaftaran.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ aksi: 'kirim', nama, alamat, telepon, paket })
    });
    const data = await res.json();

    if (res.status === 401 || res.status === 403) {
      //sesi di server sudah habis walau localStorage masih terisi
      ['role', 'username', 'currentUser'].forEach(k => localStorage.removeItem(k));
      alert('Sesi login Anda sudah berakhir. Silakan login kembali.');
      window.location.href = 'login.html?next=' + encodeURIComponent('daftar.html' + location.search);
      return;
    }
    if (res.status === 409) {
      alert(data.pesan);
      window.location.href = 'index.html';
      return;
    }
    if (!data.ok) {
      alert(data.pesan || 'Pendaftaran gagal dikirim.');
      return;
    }

    alert(data.pesan);
    window.location.href = 'index.html';
  } catch (err) {
    alert('Tidak dapat terhubung ke server. Pastikan server PHP sudah berjalan.');
  }
}

(function initProfileDropdown() {
  const wrapper = document.getElementById('profileWrapper');
  if (!wrapper) return;

  const role     = localStorage.getItem('role');
  const username = localStorage.getItem('username') || '';

  const loginBtn  = document.getElementById('navLoginBtn');
  const daftarBtn = document.getElementById('navDaftarBtn');

  if (role === 'user' && username) {
    if (loginBtn)  loginBtn.style.display  = 'none';
    if (daftarBtn) daftarBtn.style.display = 'none';
    wrapper.style.display = 'block';

    const initial = username.charAt(0).toUpperCase();
    setTextSafe('profileName',  username);
    setTextSafe('profileAvatar', initial);
    setTextSafe('pdAvatar',      initial);
    setTextSafe('pdUsername',    username);

    const mobileGuest = document.getElementById('mobileNavGuest');
    const mobileUser  = document.getElementById('mobileNavUser');
    if (mobileGuest) mobileGuest.style.display = 'none';
    if (mobileUser)  mobileUser.style.display  = 'block';
    setTextSafe('mobileAvatar',   initial);
    setTextSafe('mobileUsername', username);

    loadPaketStatus(username);
    loadTagihanCount(username);
  } else {
    wrapper.style.display = 'none';
  }

  const trigger  = document.getElementById('profileTrigger');
  const dropdown = document.getElementById('profileDropdown');
  if (!trigger || !dropdown) return;

  trigger.addEventListener('click', function (e) {
    e.stopPropagation();
    wrapper.classList.toggle('open');
  });

  document.addEventListener('click', function (e) {
    if (!wrapper.contains(e.target)) {
      wrapper.classList.remove('open');
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') wrapper.classList.remove('open');
  });
})();

function setTextSafe(id, text) {
  const el = document.getElementById(id);
  if (el) el.textContent = text;
}

//isi kotak status pendaftaran di dropdown profil
function loadPaketStatus(username) {
  if (typeof Pay === 'undefined') return;
  Pay.muatPendaftaran().then(() => tampilkanStatusPaket(username, Pay.pendaftarList()));
}

function tampilkanStatusPaket(username, semua) {
  const milikku = semua
    .filter(x => x.username === username)
    .sort((a, b) => Number(b.id) - Number(a.id));

  const statusBox  = document.getElementById('pdStatusBox');
  const paketInfo  = document.getElementById('pdPaketInfo');
  const statusIcon  = document.getElementById('pdStatusIcon');
  const statusTitle = document.getElementById('pdStatusTitle');
  const statusSub   = document.getElementById('pdStatusSub');

  const setMobile = teks => { const el = document.getElementById('mobileStatus'); if (el) el.textContent = teks; };

  if (!milikku.length) {
    setMobile('Belum mendaftar. Pilih paket untuk mendaftar.');
    if (statusBox) {
      statusBox.className = 'pd-status-box';
      statusIcon.innerHTML   = '<i class="fi fi-rr-document"></i>';
      statusTitle.textContent = 'Belum Mendaftar';
      statusSub.textContent   = 'Klik "Daftar Sekarang" untuk mendaftar paket';
    }
    if (paketInfo) paketInfo.style.display = 'none';
    return;
  }

  const latest = milikku[0];

  const statusMap = {
    'Menunggu Approval': {
      cls: 'status-waiting',
      icon: '<i class="fi fi-rr-hourglass-end"></i>',
      title: 'Menunggu Persetujuan',
      sub: 'Pendaftaran Anda sedang ditinjau oleh admin',
    },
    'Disetujui': {
      cls: 'status-approved',
      icon: '<i class="fi fi-rr-check"></i>',
      title: 'Paket Disetujui',
      sub: 'Selamat! Instalasi akan segera dijadwalkan',
    },
    'Ditolak': {
      cls: 'status-rejected',
      icon: '<i class="fi fi-rr-cross"></i>',
      title: 'Pendaftaran Ditolak',
      sub: 'Anda bisa mendaftar ulang lewat tombol Daftar pada paket, atau hubungi admin',
    },
  };

  const info = statusMap[latest.status] || statusMap['Menunggu Approval'];
  const alasan = latest.status === 'Ditolak' && latest.alasan ? '. Alasan: ' + latest.alasan : '';
  setMobile('Pendaftaran ' + latest.paket + ': ' + info.title + alasan);

  if (statusBox) {
    statusBox.className     = 'pd-status-box ' + info.cls;
    statusIcon.innerHTML    = info.icon;
    statusTitle.textContent = info.title;
    statusSub.textContent   = (latest.status === 'Ditolak' && latest.alasan ? 'Alasan: ' + latest.alasan + '. ' : '') + info.sub;
  }

  if (paketInfo) paketInfo.style.display = 'block';
  setTextSafe('pdPaket',   latest.paket);
  setTextSafe('pdTanggal', latest.tanggal || '-');
}

//escape teks sebelum dimasukkan ke innerHTML
function escHtml(t) {
  return String(t == null ? '' : t).replace(/[&<>"']/g,
    c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

//tampilkan kartu paket di beranda (deskripsi, fitur, harga)
function renderPaketSection() {
  const grid = document.getElementById('pkgGrid');
  if (!grid) return;

  const paket = getPaket();

  if (!paket.length) {
    grid.innerHTML = '<p style="text-align:center;color:var(--text-secondary)">Belum ada paket tersedia saat ini.</p>';
    return;
  }

  grid.innerHTML = paket.map(p => {
    const fitur = Array.isArray(p.fitur) ? p.fitur.slice() : [];
    //tambah baris kecepatan kalau belum ada di nama paket
    if (p.speed && !String(p.nama).includes(p.speed)) fitur.unshift('Kecepatan ' + p.speed);

    return `
    <div class="pkg-card${p.populer ? ' popular' : ''}">
      ${p.populer ? '<div class="popular-badge">Populer</div>' : ''}
      <div class="pkg-name">${escHtml(p.nama)}</div>
      ${p.deskripsi ? `<div class="pkg-desc">${escHtml(p.deskripsi)}</div>` : ''}
      <div class="pkg-price"><sup>Rp</sup> ${escHtml(String(p.harga).replace(/^Rp\.?\s*/i, ''))} <sub>/bulan</sub></div>
      ${fitur.length ? `<ul class="pkg-features">${fitur.map(f => `
        <li><span class="pkg-check"><i class="fi fi-rr-check"></i></span>${escHtml(f)}</li>`).join('')}
      </ul>` : ''}
      <a href="daftar.html?paket=${encodeURIComponent(p.nama)}" class="btn btn-primary btn-daftar" style="width:100%" data-paket="${escHtml(p.nama)}">
        Daftar Sekarang
      </a>
    </div>`;
  }).join('');
}

//isi pilihan paket di form daftar, bisa terpilih otomatis dari ?paket=
function renderPaketDropdown() {
  const sel = document.getElementById('paketSelect');
  if (!sel) return;

  const paket = getPaket();
  const params = new URLSearchParams(window.location.search);
  const preselect = params.get('paket');

  sel.innerHTML = '<option value="">Pilih Paket</option>' +
    paket.map(p => `<option value="${escHtml(p.nama)}">${escHtml(p.nama)} \u2013 ${escHtml(p.harga)}/bulan</option>`).join('');

  if (preselect && paket.some(p => p.nama === preselect)) {
    sel.value = preselect;
  }
}

//jumlah tagihan belum dibayar, tampil di dropdown profil
function loadTagihanCount(username) {
  if (typeof Pay === 'undefined') return;
  //server menerbitkan tagihan saat daftar tagihan diambil
  Pay.muatPembayaran().then(() => {
    const n = Pay.ambilTerbaru().filter(p =>
      p.username === username &&
      (p.status === Pay.STATUS.BELUM || p.status === Pay.STATUS.TERLAMBAT)).length;
    ['pdTagihanCount', 'mobileTagihanCount'].forEach(id => {
      const el = document.getElementById(id);
      if (el) { el.textContent = n; el.style.display = n ? 'inline-block' : 'none'; }
    });
  });
}
