<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Dashboard Admin – Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<!-- Ikon: Uicons by Flaticon (https://www.flaticon.com/uicons) -->
  
  
  
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/pembayaran.css">
  <link rel="stylesheet"
    href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-brands/css/uicons-brands.css" />
  <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<aside class="sidebar">
    <div class="brand">
      <img src="images/logo-icon.png" alt="Logo Rekamaya" class="brand-logo">
      <div>
        <h2>REKAMAYA</h2>
        <span>Administrator</span>
      </div>
    </div>

    <ul class="menu">
      <li class="active" data-target="sec-dashboard">
        <a href="#"><i class="fi fi-rr-home"></i> Dashboard</a>
      </li>
      <li data-target="sec-pendaftaran">
        <a href="#"><i class="fi fi-rr-list-check"></i> Pendaftaran</a>
      </li>
      <li data-target="sec-pelanggan">
        <a href="#"><i class="fi fi-rr-users"></i> Data Pelanggan</a>
      </li>
      <li data-target="sec-pembayaran">
        <a href="#"><i class="fi fi-rr-receipt"></i> Pembayaran <span class="menu-count" id="menuCountBayar"
            style="display:none"></span></a>
      </li>
      <li data-target="sec-paket">
        <a href="#"><i class="fi fi-rr-box"></i> Paket Internet</a>
      </li>
      <li data-target="sec-users">
        <a href="#"><i class="fi fi-rr-key"></i> Manajemen User</a>
      </li>
    </ul>

    <div class="sidebar-divider"></div>
    <button class="logout-btn" onclick="logout()"><i class="fi fi-rr-sign-out"></i> Logout</button>
    <p class="icon-credit">Uicons by <a href="https://www.flaticon.com/uicons" target="_blank"
        rel="noopener">Flaticon</a></p>
  </aside>

  <main class="content">

    <section class="page-section active" id="sec-dashboard">
      <div class="topbar">
        <div>
          <h1>Dashboard Admin</h1>
          <p>Selamat datang kembali, <strong id="adminName">Admin</strong>!</p>
        </div>
        <div class="topbar-right">
          <div class="admin-badge">
            <div class="admin-avatar">A</div>
            <span id="adminBadge">Admin</span>
          </div>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-users"></i></div>
          <div class="stat-info">
            <h3 id="statPelanggan">0</h3>
            <p>Pelanggan Aktif</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-hourglass-end"></i></div>
          <div class="stat-info">
            <h3 id="statMenunggu">0</h3>
            <p>Menunggu Approval</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="statDisetujui">0</h3>
            <p>Disetujui Bulan Ini</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-box"></i></div>
          <div class="stat-info">
            <h3>4</h3>
            <p>Paket Internet</p>
          </div>
        </div>
      </div>

      <div class="section-header" style="margin-top:8px;">
        <h2>Pendaftaran Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pendaftaran')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="recentPendaftaran"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-pendaftaran">
      <div class="topbar">
        <div>
          <h1>Validasi Pendaftaran</h1>
          <p>Setujui atau tolak pengajuan pelanggan baru</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Pengajuan</h2>
        <span class="badge-count" id="countPendaftaran">0 pengajuan</span>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / paket…" id="searchPendaftaran"
            oninput="renderPendaftaran()">
          <select style="padding:8px 10px; border:1.5px solid #e5e7eb; border-radius:8px; font-size:13px; outline:none;"
            id="filterStatus" onchange="renderPendaftaran()">
            <option value="">Semua Status</option>
            <option value="Menunggu Approval">Menunggu</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
          </select>
        </div>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No WA</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePendaftaran"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-pelanggan">
      <div class="topbar">
        <div>
          <h1>Data Pelanggan</h1>
          <p>Kelola semua data pelanggan aktif</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Pelanggan</h2>
        <button class="add-btn" onclick="openPelangganModal()"><i class="fi fi-rr-plus"></i> Tambah Pelanggan</button>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / alamat…" id="searchPelanggan"
            oninput="renderPelanggan()">
        </div>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No WA</th>
              <th>Paket</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePelanggan"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-pembayaran">
      <div class="topbar">
        <div>
          <h1>Validasi Pembayaran</h1>
          <p>Periksa pembayaran dari pelanggan lalu tandai lunas atau tolak</p>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-hourglass-end"></i></div>
          <div class="stat-info">
            <h3 id="statBayarMenunggu">0</h3>
            <p>Menunggu Verifikasi</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="statBayarLunas">0</h3>
            <p>Lunas</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-receipt"></i></div>
          <div class="stat-info">
            <h3 id="statBayarBelum">0</h3>
            <p>Belum Bayar</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-exclamation"></i></div>
          <div class="stat-info">
            <h3 id="statBayarTelat">0</h3>
            <p>Terlambat</p>
          </div>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Tagihan</h2>
        <div class="action-group">
          <span class="badge-count" id="countPembayaran">0 tagihan</span>
          <button class="add-btn" onclick="terbitkanTagihan()"><i class="fi fi-rr-refresh"></i> Terbitkan
            Tagihan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / ID / paket…" id="searchPembayaran"
            oninput="renderPembayaran()">
          <select style="padding:8px 10px; border:1.5px solid #e5e7eb; border-radius:8px; font-size:13px; outline:none;"
            id="filterBayar" onchange="renderPembayaran()">
            <option value="">Semua Status</option>
            <option value="MENUNGGU VERIFIKASI">Menunggu Verifikasi</option>
            <option value="BELUM BAYAR">Belum Bayar</option>
            <option value="TERLAMBAT">Terlambat</option>
            <option value="LUNAS">Lunas</option>
            <option value="DIBATALKAN">Dibatalkan</option>
          </select>
        </div>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Pelanggan</th>
              <th>Periode</th>
              <th>Paket</th>
              <th>Jumlah</th>
              <th>Jatuh Tempo</th>
              <th>Metode</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePembayaran"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-paket">
      <div class="topbar">
        <div>
          <h1>Paket Internet</h1>
          <p>Kelola paket layanan yang tersedia</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Paket</h2>
        <button class="add-btn" onclick="openPaketModal()"><i class="fi fi-rr-plus"></i> Tambah Paket</button>
      </div>

      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Paket</th>
              <th>Kecepatan</th>
              <th>Harga / Bulan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePaket"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-users">
      <div class="topbar">
        <div>
          <h1>Manajemen User</h1>
          <p>Daftar akun yang terdaftar di sistem</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar User</h2>
        <span class="badge-count" id="countUsers">0 user</span>
      </div>

      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Username</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tableUsers"></tbody>
        </table>
      </div>
    </section>

  </main>

  <div class="modal-overlay" id="modalPelanggan">
    <div class="modal">
      <h3 id="modalPelangganTitle">Tambah Pelanggan</h3>
      <input type="hidden" id="editPelangganId">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" id="inpNama" placeholder="Nama lengkap pelanggan">
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <input type="text" id="inpAlamat" placeholder="Alamat lengkap">
      </div>
      <div class="form-group">
        <label>No WhatsApp</label>
        <input type="text" id="inpWA" placeholder="628xxxxxxxxxx">
      </div>
      <div class="form-group">
        <label>Paket Internet</label>
        <select id="inpPaket">
          <option value="">Pilih Paket</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select id="inpStatus">
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalPelanggan')">Batal</button>
        <button class="btn btn-primary" onclick="savePelanggan()">Simpan</button>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="modalPaket">
    <div class="modal">
      <h3 id="modalPaketTitle">Tambah Paket</h3>
      <input type="hidden" id="editPaketId">
      <div class="form-group">
        <label>Nama Paket</label>
        <input type="text" id="inpPaketNama" placeholder="cth: Home 15 Mbps">
      </div>
      <div class="form-group">
        <label>Kecepatan</label>
        <input type="text" id="inpPaketSpeed" placeholder="cth: 15 Mbps">
      </div>
      <div class="form-group">
        <label>Harga / Bulan</label>
        <input type="text" id="inpPaketHarga" placeholder="cth: Rp 150.000">
      </div>
      <div class="form-group">
        <label>Deskripsi Singkat</label>
        <input type="text" id="inpPaketDesk" placeholder="cth: Untuk keluarga kecil">
      </div>
      <div class="form-group">
        <label>Fitur / Keterangan <small>(satu per baris)</small></label>
        <textarea id="inpPaketFitur" rows="4" placeholder="cth: Cocok untuk 1–10 perangkat"></textarea>
      </div>
      <label class="check-row">
        <input type="checkbox" id="inpPaketPopuler"> Tandai sebagai paket populer
      </label>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalPaket')">Batal</button>
        <button class="btn btn-primary" onclick="savePaket()">Simpan</button>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="modalTolakBayar">
    <div class="modal">
      <h3>Tolak Pembayaran</h3>
      <input type="hidden" id="tolakBayarId">
      <div class="form-group">
        <label>Alasan penolakan <small style="font-weight:400;color:#9ca3af">(akan terlihat oleh
            pelanggan)</small></label>
        <input type="text" id="inpAlasanTolak" placeholder="cth: Dana belum masuk / nominal tidak sesuai">
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalTolakBayar')">Batal</button>
        <button class="btn btn-reject" onclick="simpanTolakBayar()">Tolak Pembayaran</button>
      </div>
    </div>
  </div>

  <div class="confirm-overlay" id="confirmDialog">
    <div class="confirm-box">
      <h3 id="confirmTitle">Konfirmasi</h3>
      <p id="confirmMsg">Apakah Anda yakin?</p>
      <div class="confirm-btns">
        <button class="btn btn-outline" onclick="closeConfirm()">Batal</button>
        <button class="btn" id="confirmOkBtn" onclick="runConfirm()">Ya, Lanjutkan</button>
      </div>
    </div>
  </div>

  <div id="toast">
    <div class="toast-dot"></div><span id="toastMsg"></span>
  </div>

  <script src="js/data-paket.js"></script>
  <script src="js/payment.js"></script>
  <script src="js/admin.js"></script>
<?= $this->endSection() ?>
