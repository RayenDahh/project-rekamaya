<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Pembayaran Tagihan – Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<!-- Ikon: Uicons by Flaticon (https://www.flaticon.com/uicons) -->
  
  
  
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/pembayaran.css">
  <link rel="stylesheet"
    href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
  <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?> class="pay-page"<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="pay-top">
    <a href="index.html" class="pay-brand">
      <img src="images/logo-icon.png" alt="Logo Rekamaya" class="brand-logo">
      <div><strong>REKAMAYA</strong><span>Pembayaran Tagihan</span></div>
    </a>
    <div class="pay-top-right">
      <span id="payUser">-</span>
      <a href="index.html" class="btn btn-outline">Beranda</a>
      <button class="btn btn-delete" onclick="logout()">Keluar</button>
    </div>
  </header>

  <main class="pay-wrap">

    <section class="pay-hero" id="paySummary"></section>

    <div class="section-header">
      <h2>Daftar Tagihan Saya</h2>
      <span class="badge-count" id="countTagihan">0 tagihan</span>
    </div>

    <div class="inv-list" id="tableTagihan"></div>

    <div class="pay-grid" id="payDetail" style="display:none">

      <div class="pay-card">
        <h3>Detail Tagihan</h3>
        <div class="pay-steps" id="payStepper"></div>
        <div class="pay-row"><span>ID Tagihan</span><strong id="dID">-</strong></div>
        <div class="pay-row"><span>Periode</span><strong id="dPeriode">-</strong></div>
        <div class="pay-row"><span>Paket</span><strong id="dPaket">-</strong></div>
        <div class="pay-row"><span>Jumlah</span><strong id="dHarga">-</strong></div>
        <div class="pay-row"><span>Jatuh Tempo</span><strong id="dTempo">-</strong></div>
        <div class="pay-row"><span>Sisa Waktu</span><strong id="dSisa">-</strong></div>
        <div class="pay-row"><span>Status</span><span id="dStatus">-</span></div>
        <div class="pay-note" id="dCatatan" style="display:none"></div>
      </div>

      <div class="pay-card" id="formBayar">
        <h3>Metode Pembayaran</h3>
        <div class="pay-methods" id="payMethods"></div>

        <div class="pay-instruksi" id="payInstruksi">Pilih metode untuk melihat petunjuk pembayaran.</div>

        <div class="form-group">
          <label>No. Referensi / Catatan Transfer <small>(opsional)</small></label>
          <input type="text" id="inpReferensi" placeholder="cth: 4 digit terakhir rekening pengirim">
        </div>

        <div class="form-group">
          <label>Bukti Pembayaran <small>(wajib, foto atau screenshot)</small></label>
          <input type="file" id="inpBukti" accept="image/*" onchange="previewBukti()">
          <img id="previewBukti" class="bukti-preview" alt="Pratinjau bukti pembayaran" style="display:none">
        </div>

        <label class="pay-check">
          <input type="checkbox" id="chkSudah"> Saya sudah melakukan pembayaran
        </label>

        <div class="action-group" style="margin-top:14px">
          <button class="btn btn-primary" onclick="bayarSekarang()">Ajukan Pembayaran</button>
          <button class="btn btn-outline" onclick="resetForm()">Reset</button>
        </div>
        <p class="pay-hint">Setelah diajukan, admin akan memeriksa pembayaran Anda. Status berubah menjadi LUNAS setelah
          divalidasi.</p>
      </div>

    </div>
    <p class="icon-credit icon-credit-page">Uicons by <a href="https://www.flaticon.com/uicons" target="_blank"
        rel="noopener">Flaticon</a></p>
  </main>

  <div id="toast">
    <div class="toast-dot"></div><span id="toastMsg"></span>
  </div>

  <script src="js/data-paket.js"></script>
  <script src="js/payment.js"></script>
  <script src="js/pembayaran.js"></script>
<?= $this->endSection() ?>
