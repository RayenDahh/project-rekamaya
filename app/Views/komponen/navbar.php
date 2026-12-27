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

            <a href="password.html" style="display:block;margin:8px 0;color:inherit;text-align:center">Ganti Password</a>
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
        <a href="password.html" style="display:block;margin:8px 0;color:inherit;text-align:center">Ganti Password</a>
        <button class="btn btn-outline" onclick="logout()"
          style="width:100%;margin-top:12px;display:flex;align-items:center;justify-content:center;gap:8px">Keluar</button>
      </div>
    </div>
  </div>
