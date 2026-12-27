<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Ganti Password<?= $this->endSection() ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="css/password.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main>
  <a href="javascript:history.back()">&larr; Kembali</a>
  <div class="kartu">
    <img src="images/logo-icon.png" alt="Logo Rekamaya">
    <h2>Ganti Password</h2>
    <p class="kecil">Masukkan password lama, lalu password baru minimal 6 karakter.</p>
    <label for="lama">Password lama</label><input id="lama" type="password">
    <label for="baru">Password baru</label><input id="baru" type="password">
    <label for="ulang">Ulangi password baru</label><input id="ulang" type="password">
    <button id="ganti">Simpan Password</button>
    <p id="pesan" role="status"></p>
  </div>
</main>
<script src="js/password.js"></script>
<?= $this->endSection() ?>
