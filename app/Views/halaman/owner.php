<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Dashboard Owner – Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<!-- Ikon: Uicons by Flaticon (https://www.flaticon.com/uicons) -->
  
  
  
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/pembayaran.css">
  <link rel="stylesheet"
    href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
  <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<aside class="sidebar">
    <div class="brand">
      <img src="images/logo-icon.png" alt="Logo Rekamaya" class="brand-logo">
      <div>
        <h2>REKAMAYA</h2>
        <span>Owner</span>
      </div>
    </div>

    <ul class="menu">
      <li class="active" data-target="sec-dashboard">
        <a href="#"><i class="fi fi-rr-home"></i> Dashboard</a>
      </li>
      <li data-target="sec-pendaftar">
        <a href="#"><i class="fi fi-rr-list-check"></i> Data Pendaftar</a>
      </li>
      <li data-target="sec-pembayaran">
        <a href="#"><i class="fi fi-rr-receipt"></i> Data Pembayaran</a>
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
          <h1>Dashboard Owner</h1>
          <p>Selamat datang, <strong id="ownerName">Owner</strong>! Ringkasan usaha Rekamaya.</p>
        </div>
        <div class="topbar-right">
          <div class="admin-badge">
            <div class="admin-avatar">O</div>
            <span id="ownerBadge">Owner</span>
          </div>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-users"></i></div>
          <div class="stat-info">
            <h3 id="stTotalDaftar">0</h3>
            <p>Total Pendaftar</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="stPelanggan">0</h3>
            <p>Pelanggan Aktif</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-receipt"></i></div>
          <div class="stat-info">
            <h3 id="stBelumLunas">0</h3>
            <p>Tagihan Belum Lunas</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-wallet"></i></div>
          <div class="stat-info">
            <h3 id="stPendapatan" style="font-size:20px">Rp 0</h3>
            <p>Pendapatan Bulan Ini</p>
          </div>
        </div>
      </div>

      <div class="section-header" style="margin-top:8px;">
        <h2>Pendaftar Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pendaftar')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="recentPendaftar"></tbody>
        </table>
      </div>

      <div class="section-header" style="margin-top:24px;">
        <h2>Pembayaran Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pembayaran')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Pelanggan</th>
              <th>Periode</th>
              <th>Jumlah</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="recentBayar"></tbody>
        </table>
      </div>
    </section>

    <section class="page-section" id="sec-pendaftar">
      <div class="topbar">
        <div>
          <h1>Data Pendaftar</h1>
          <p>Hanya untuk dilihat. Persetujuan dilakukan oleh admin.</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Laporan Pendaftaran</h2>
        <div class="action-group">
          <button class="btn btn-outline" onclick="eksporCSV('pendaftar')"><i class="fi fi-rr-download"></i> Ekspor
            CSV</button>
          <button class="add-btn" onclick="bukaDialogCetak('pendaftar')"><i class="fi fi-rr-print"></i> Cetak
            Laporan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / paket…" id="qPendaftar"
            oninput="renderPendaftar()">
          <select class="flt" id="bulanPendaftar" onchange="renderPendaftar()"></select>
          <select class="flt" id="tahunPendaftar" onchange="renderPendaftar()"></select>
          <select class="flt" id="statusPendaftar" onchange="renderPendaftar()">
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
            </tr>
          </thead>
          <tbody id="tablePendaftar"></tbody>
        </table>
      </div>
      <p class="ringkas" id="ringkasPendaftar"></p>
    </section>

    <section class="page-section" id="sec-pembayaran">
      <div class="topbar">
        <div>
          <h1>Data Pembayaran</h1>
          <p>Hanya untuk dilihat. Validasi pembayaran dilakukan oleh admin.</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Laporan Keuangan</h2>
        <div class="action-group">
          <button class="btn btn-outline" onclick="eksporCSV('bayar')"><i class="fi fi-rr-download"></i> Ekspor
            CSV</button>
          <button class="add-btn" onclick="bukaDialogCetak('bayar')"><i class="fi fi-rr-print"></i> Cetak
            Laporan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / ID / paket…" id="qBayar"
            oninput="renderBayar()">
          <select class="flt" id="bulanBayar" onchange="renderBayar()"></select>
          <select class="flt" id="tahunBayar" onchange="renderBayar()"></select>
          <select class="flt" id="statusBayar" onchange="renderBayar()">
            <option value="">Semua Status</option>
            <option value="LUNAS">Lunas</option>
            <option value="MENUNGGU VERIFIKASI">Menunggu Verifikasi</option>
            <option value="BELUM BAYAR">Belum Bayar</option>
            <option value="TERLAMBAT">Terlambat</option>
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
              <th>Tgl Bayar</th>
              <th>Metode</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="tableBayar"></tbody>
        </table>
      </div>
      <p class="ringkas" id="ringkasBayar"></p>
      <p class="pay-hint">Filter bulan &amp; tahun pada data pembayaran mengikuti <strong>periode tagihan</strong>,
        bukan tanggal bayar.</p>
    </section>

  </main>

  <!-- dialog pilihan periode sebelum laporan dicetak -->
  <div class="modal-overlay" id="modalCetak">
    <div class="modal">
      <h3 id="cetakJudul">Cetak Laporan</h3>

      <div class="cetak-row">
        <div class="form-group">
          <label for="cetakBulan">Bulan</label>
          <select id="cetakBulan" onchange="perbaruiDialogCetak()"></select>
        </div>
        <div class="form-group">
          <label for="cetakTahun">Tahun</label>
          <select id="cetakTahun" onchange="perbaruiDialogCetak()"></select>
        </div>
      </div>
      <div class="form-group">
        <label for="cetakStatus">Status</label>
        <select id="cetakStatus" onchange="perbaruiDialogCetak()"></select>
      </div>

      <div class="cetak-info">
        <div><i class="fi fi-rr-document"></i> <span id="cetakNama"></span></div>
        <div id="cetakJumlah"></div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalCetak')">Batal</button>
        <button class="add-btn" id="btnProsesCetak" onclick="prosesCetak()"><i class="fi fi-rr-print"></i>
          Cetak</button>
      </div>
    </div>
  </div>

  <script src="js/data-paket.js"></script>
  <script src="js/payment.js"></script>
  <script src="js/owner.js"></script>
<?= $this->endSection() ?>
