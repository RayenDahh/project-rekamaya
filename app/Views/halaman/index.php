<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Rekamaya - Internet Tanpa Batas | Rekamaya Inti Media<?= $this->endSection() ?>

<?= $this->section('head') ?>
<meta name="description"
    content="Rekamaya - Internet Tanpa Batas untuk Rumah dan Bisnis Anda. Koneksi ultra cepat dan stabil di Sindangagung." />
  
  <link rel="stylesheet" href="css/style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet"
    href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
  <link rel="stylesheet"
    href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css" />
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-brands/css/uicons-brands.css" />
  <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="nav-top-bar">
    <div class="container">
      <span>Jl. Purwasari-Sindangagung, Sindangagung, Kec. Sindangagung, Kabupaten Kuningan, Jawa Barat 45573</span>
      <span>
        <a href="tel:+6281336399993">0813-3639-9993</a>
      </span>
    </div>
  </div>

  <header class="navbar">
    <div class="container">
      <a href="#hero" class="nav-logo">
        <img src="images/logo-icon.png" alt="Logo Rekamaya" class="nav-logo-img">
        <div class="nav-logo-text">
          <strong>Rekamaya</strong>
          <span>Rekamaya Inti Media</span>
        </div>
      </a>

      <nav class="nav-links">
        <a href="#paket">Paket</a>
        <a href="#teknologi">Keunggulan</a>
        <a href="#cakupan">Cakupan</a>
        <a href="#testimoni">Testimoni</a>
        <a href="#kontak">Kontak</a>
      </nav>

      <div class="nav-actions">

        <a href="login.html" class="btn btn-outline" id="navLoginBtn">Masuk</a>
        <a href="daftar.html" class="btn btn-primary" id="navDaftarBtn">Daftar Sekarang</a>

        <div class="profile-wrapper" id="profileWrapper" style="display:none">
          <button class="profile-trigger" id="profileTrigger" aria-label="Profil akun">
            <div class="profile-avatar" id="profileAvatar">U</div>
            <span class="profile-name" id="profileName">User</span>
            <i class="fi fi-rr-angle-small-down profile-chevron"></i>
          </button>

          <div class="profile-dropdown" id="profileDropdown">

            <div class="pd-header">
              <div class="pd-avatar" id="pdAvatar">U</div>
              <div>
                <div class="pd-username" id="pdUsername">username</div>
                <div class="pd-role">Pelanggan</div>
              </div>
            </div>

            <div class="pd-divider"></div>

            <div class="pd-section-label">Status Pendaftaran</div>
            <div class="pd-status-box" id="pdStatusBox">
              <div class="pd-status-icon" id="pdStatusIcon"><i class="fi fi-rr-document"></i></div>
              <div>
                <div class="pd-status-title" id="pdStatusTitle">Belum Mendaftar</div>
                <div class="pd-status-sub" id="pdStatusSub">Silakan daftar paket terlebih dahulu</div>
              </div>
            </div>

            <div class="pd-paket-info" id="pdPaketInfo" style="display:none">
              <div class="pd-info-row">
                <span class="pd-info-label">Paket</span>
                <span class="pd-info-val" id="pdPaket">-</span>
              </div>
              <div class="pd-info-row">
                <span class="pd-info-label">Tanggal Daftar</span>
                <span class="pd-info-val" id="pdTanggal">-</span>
              </div>
            </div>

            <div class="pd-divider"></div>

            <a href="pembayaran.html" class="pd-pay-link">
              <i class="fi fi-rr-receipt"></i> Tagihan &amp; Pembayaran
              <span class="pd-pay-count" id="pdTagihanCount" style="display:none">0</span>
            </a>

            <button class="pd-logout" onclick="logout()">
              <i class="fi fi-rr-sign-out"></i>
              Keluar dari Akun
            </button>
          </div>
        </div>
      </div>

      <div class="nav-hamburger" id="hamburger" aria-label="Buka menu">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-panel">
      <div class="mobile-nav-close" id="mobileNavClose">
        <i class="fi fi-rr-cross"></i>
      </div>
      <nav class="mobile-nav-links">
        <a href="#paket">Paket</a>
        <a href="#teknologi">Keunggulan</a>
        <a href="#cakupan">Cakupan</a>
        <a href="#testimoni">Testimoni</a>
        <a href="#kontak">Kontak</a>
      </nav>
      <br />
      <div id="mobileNavGuest">
        <a href="login.html" class="btn btn-outline"
          style="display:block;margin-bottom:10px;text-align:center">Masuk</a>
        <a href="daftar.html" class="btn btn-primary" style="display:block;text-align:center">Daftar Sekarang</a>
      </div>
      <div id="mobileNavUser" style="display:none">
        <div class="mobile-user-info">
          <div class="profile-avatar" id="mobileAvatar" style="width:36px;height:36px;font-size:15px">U</div>
          <div>
            <div style="font-weight:700;font-size:14px" id="mobileUsername">user</div>
            <div style="font-size:12px;color:#9ca3af">Pelanggan</div>
          </div>
        </div>
        <div class="mobile-status" id="mobileStatus">Belum mendaftar</div>
        <a href="pembayaran.html" class="mobile-pay-link">
          <i class="fi fi-rr-receipt"></i> Tagihan &amp; Pembayaran
          <span class="pd-pay-count" id="mobileTagihanCount" style="display:none">0</span>
        </a>
        <button class="btn btn-outline" onclick="logout()"
          style="width:100%;margin-top:12px;display:flex;align-items:center;justify-content:center;gap:8px">Keluar</button>
      </div>
    </div>
  </div>

  <section class="hero" id="hero">
    <div class="container">
      <div class="hero-badge">
        <span class="hero-badge-dot"></span>
        Promo Spesial: Gratis Biaya Pemasangan!
      </div>

      <h1>
        <span class="highlight">Internet Tanpa Batas</span><br />
        Untuk Rumah dan Bisnis Anda
      </h1>

      <p>
        Rekamaya menghadirkan koneksi ultra cepat dan stabil dengan harga transparan.
        Nikmati pengalaman internet premium tanpa hambatan.
      </p>

      <div class="hero-actions">
        <a href="#paket" class="btn btn-primary btn-lg">Lihat Paket Internet</a>
        <button class="btn btn-outline btn-lg btn-wa"><i class="fi fi-brands-whatsapp"></i> Konsultasi Gratis</button>
      </div>

      <div class="why-grid">
        <div class="why-card">
          <div class="why-icon">
            <i class="fi fi-rr-wifi"></i>
          </div>
          <h4>Koneksi Super Stabil</h4>
          <p>99.9% uptime dengan monitoring 24/7</p>
        </div>
        <div class="why-card">
          <div class="why-icon">
            <i class="fi fi-rr-infinity"></i>
          </div>
          <h4>Tanpa Batas Kuota</h4>
          <p>Internet unlimited tanpa trik & tanpa FUP</p>
        </div>
        <div class="why-card">
          <div class="why-icon">
            <i class="fi fi-rr-play"></i>
          </div>
          <h4>Streaming 4K Lancar</h4>
          <p>Tanpa buffering atau lag sama sekali</p>
        </div>
        <div class="why-card">
          <div class="why-icon">
            <i class="fi fi-rr-headset"></i>
          </div>
          <h4>Dukungan 24/7</h4>
          <p>Tim siap membantu kapan saja Anda butuh</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-packages" id="paket">
    <div class="container">
      <div class="section-header">
        <h2>Paket Internet</h2>
        <p>Pilih paket sesuai kebutuhan Anda. Semua paket sudah termasuk unlimited kuota.</p>
      </div>

      <div class="pkg-tabs">
        <button class="pkg-tab active" data-tab="reguler">Paket Reguler</button>
      </div>

      <div class="pkg-content pkg-grid" data-tab="reguler" id="pkgGrid">
      </div>
    </div>
  </section>

  <section class="section-tech" id="teknologi">
    <div class="container">
      <div class="section-header">
        <h2>Teknologi Modern untuk Pengalaman Terbaik</h2>
        <p>Kami menggunakan infrastruktur terkini untuk memberikan koneksi yang cepat dan stabil.</p>
      </div>

      <div class="tech-grid">
        <div class="tech-card">
          <div class="tech-icon" style="background:#EEEDFE">
            <i class="fi fi-rr-network" style="color:#534AB7"></i>
          </div>
          <h4>Jaringan Fiber Optik</h4>
          <p>Menggunakan teknologi fiber optik untuk koneksi yang lebih stabil dan latency rendah.</p>
        </div>

        <div class="tech-card">
          <div class="tech-icon" style="background:#fbeaf0">
            <i class="fi fi-rr-shuffle" style="color:#993556"></i>
          </div>
          <h4>Load Balancing</h4>
          <p>Teknologi canggih untuk mendistribusikan beban jaringan secara merata dan efisien.</p>
        </div>

        <div class="tech-card">
          <div class="tech-icon" style="background:#E1F5EE">
            <i class="fi fi-rr-tachometer-fast" style="color:#0F6E56"></i>
          </div>
          <h4>Quality of Service</h4>
          <p>Prioritaskan lalu lintas penting seperti video call dan streaming agar tetap lancar.</p>
        </div>

        <div class="tech-card">
          <div class="tech-icon" style="background:#FAEEDA">
            <i class="fi fi-rr-shield-check" style="color:#854F0B"></i>
          </div>
          <h4>Keamanan Berlapis</h4>
          <p>Firewall dan sistem keamanan canggih untuk melindungi data dan privasi Anda.</p>
        </div>

        <div class="tech-card">
          <div class="tech-icon" style="background:#E6F1FB">
            <i class="fi fi-rr-check-circle" style="color:#185FA5"></i>
          </div>
          <h4>Instalasi Cepat</h4>
          <p>Tim teknisi profesional siap melayani dengan cepat dan tepat ke lokasi Anda.</p>
        </div>

        <div class="tech-card">
          <div class="tech-icon" style="background:#EAF3DE">
            <i class="fi fi-rr-marker" style="color:#3B6D11"></i>
          </div>
          <h4>Jaringan Luas</h4>
          <p>Cakupan area yang terus diperluas untuk melayani lebih banyak pelanggan.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-coverage" id="cakupan">
    <div class="container">
      <div class="section-header">
        <h2>Cakupan Layanan Kami</h2>
        <p>Kami terus memperluas jaringan untuk memberikan layanan terbaik di lebih banyak area.</p>
      </div>

      <div class="coverage-layout">
        <div>
          <div class="coverage-areas">
            <div class="area-item">
              <div class="area-dot"></div>
              <div>
                <h4>Sindangagung dan Sekitarnya</h4>
                <p>Mencakup Sindangagung, Kertaungaran, Citiusari, Babakanreuma, Dukuhlor, Taraju, Cimaranten, dan
                  Kertayasa.</p>
              </div>
            </div>
          </div>

          <div class="office-card" style="margin-top:20px" id="kontak">
            <div class="office-icon">
              <i class="fi fi-rr-marker"></i>
            </div>
            <div>
              <h4>Kantor Pusat</h4>
              <p>Jl. Purwasari-Sindangagung, Sindangagung, Kec. Sindangagung, Kabupaten Kuningan, Jawa Barat 45573</p>
            </div>
          </div>
        </div>

        <div class="coverage-map">
          <iframe src="https://www.google.com/maps?q=-6.9775657,108.5359972&hl=id&z=17&output=embed" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi Kantor Rekamaya">
          </iframe>
        </div>
      </div>
    </div>
  </section>

  <section class="section-testi" id="testimoni">
    <div class="container">
      <div class="section-header">
        <h2>Apa Kata Pelanggan Kami</h2>
        <p>Testimoni jujur dari pengguna layanan Rekamaya</p>
      </div>

      <div class="testi-grid">
        <div class="testi-card">
          <div class="testi-header">
            <div class="testi-avatar" style="background:#EEEDFE;color:#534AB7">R</div>
            <div>
              <div class="testi-name">Rina, Taraju</div>
              <div class="testi-pkg">Paket Home 15 Mbps</div>
              <div class="testi-stars"><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i
                  class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i></div>
            </div>
          </div>
          <p class="testi-text">
            Daftar siang, sore sudah aktif. Speed stabil untuk WFH dan Zoom meeting. Teknisinya ramah dan profesional.
          </p>
        </div>

        <div class="testi-card">
          <div class="testi-header">
            <div class="testi-avatar" style="background:#E1F5EE;color:#0F6E56">Y</div>
            <div>
              <div class="testi-name">Yoga, Citiusari</div>
              <div class="testi-pkg">Paket Stream 20 Mbps</div>
              <div class="testi-stars"><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i
                  class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i></div>
            </div>
          </div>
          <p class="testi-text">
            Streaming Netflix 4K lancar tanpa buffering. CS responsif banget, komplain langsung ditanggapi.
          </p>
        </div>

        <div class="testi-card">
          <div class="testi-header">
            <div class="testi-avatar" style="background:#fbeaf0;color:#993556">A</div>
            <div>
              <div class="testi-name">Anas, Dukuhlor</div>
              <div class="testi-pkg">Paket Max 30 Mbps</div>
              <div class="testi-stars"><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i
                  class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i><i class="fi fi-sr-star"></i></div>
            </div>
          </div>
          <p class="testi-text">
            Harga sangat kompetitif untuk kualitas yang diberikan. Paket Max sangat memuaskan, dan CS selalu cepat
            tanggap.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-faq">
    <div class="container">
      <div class="section-header">
        <h2>Pertanyaan Umum</h2>
        <p>Temukan jawaban atas pertanyaan yang sering diajukan tentang layanan kami.</p>
      </div>

      <div class="faq-list">

        <div class="faq-item open">
          <div class="faq-question">
            Berapa lama proses instalasi setelah pendaftaran?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">
            Proses instalasi biasanya memakan waktu 1-3 hari kerja setelah pendaftaran dan konfirmasi ketersediaan
            jaringan di lokasi Anda. Kami akan mengupayakan instalasi secepat mungkin dengan mengirim teknisi
            profesional ke tempat Anda.
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            Apakah benar kuotanya unlimited tanpa FUP?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">
            Ya, benar! Semua paket Rekamaya hadir dengan kuota unlimited tanpa FUP (Fair Usage Policy). Anda bisa
            menikmati internet sepuasnya tanpa khawatir kecepatan melambat.
          </div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            Bagaimana cara pembayarannya?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">
            Pembayaran dapat dilakukan melalui transfer bank, dompet digital (OVO, GoPay, Dana), atau tunai. Tagihan
            dikirimkan setiap bulan via WhatsApp dan juga akan ada teknisi yang menagih ke tempat Anda.
          </div>
        </div>

      </div>
    </div>
  </section>

  <footer>
    <div class="container">
      <div class="footer-top">

        <div>
          <div class="footer-brand">
            <img src="images/logo-icon.png" alt="Logo Rekamaya" class="footer-logo-img">
            <strong>REKAMAYA</strong>
          </div>
          <p class="footer-tagline">
            Penyedia layanan internet cepat dan stabil untuk rumah dan bisnis di Sindangagung dan Sekitarnya.
          </p>
        </div>

        <div class="footer-col">
          <h5>Layanan</h5>
          <a href="#paket">Paket Internet</a>
          <a href="#teknologi">Keunggulan</a>
          <a href="#cakupan">Cakupan Area</a>
          <a href="#testimoni">Testimoni</a>
        </div>

        <div class="footer-col">
          <h5>Perusahaan</h5>
          <a href="#">Tentang Kami</a>
          <a href="#">Blog</a>
          <a href="#">Karir</a>
          <a href="#">Kebijakan Privasi</a>
        </div>

        <div class="footer-col">
          <h5>Kontak</h5>
          <div class="footer-contact-item">
            <span class="footer-contact-icon"><i class="fi fi-rr-marker"></i></span>
            <span>Jl. Purwasari-Sindangagung, Sindangagung, Kec. Sindangagung, Kabupaten Kuningan, Jawa Barat
              45573</span>
          </div>
          <div class="footer-contact-item">
            <span class="footer-contact-icon"><i class="fi fi-rr-phone-call"></i></span>
            <a href="tel:+62813-3639-9993">0813-3639-9993</a>
          </div>
        </div>

      </div>

      <div class="footer-bottom">
        <span>© 2026 Rekamaya Inti Media. All rights reserved. &middot; Uicons by <a
            href="https://www.flaticon.com/uicons" target="_blank" rel="noopener">Flaticon</a></span>
        <div class="footer-bottom-links">
          <a href="#">Syarat & Ketentuan</a>
          <a href="#">Kebijakan Privasi</a>
        </div>
      </div>
    </div>
  </footer>

  <a href="#" class="wa-float btn-wa" aria-label="Chat WhatsApp">
    <i class="fi fi-brands-whatsapp"></i>
    Chat WhatsApp
  </a>

  <script src="js/data-paket.js"></script>
  <script src="js/payment.js"></script>
  <script src="js/script.js"></script>
<?= $this->endSection() ?>
