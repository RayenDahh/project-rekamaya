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
<?= $this->include('komponen/navbar') ?>

<?= $this->include('beranda/hero') ?>

<?= $this->include('beranda/paket') ?>

<?= $this->include('beranda/teknologi') ?>

<?= $this->include('beranda/cakupan') ?>

<?= $this->include('beranda/testimoni') ?>

<?= $this->include('beranda/faq') ?>

<?= $this->include('komponen/footer') ?>

  <a href="#" class="wa-float btn-wa" aria-label="Chat WhatsApp">
    <i class="fi fi-brands-whatsapp"></i>
    Chat WhatsApp
  </a>

<?= $this->include('komponen/skrip_inti') ?>
  <script src="js/script.js"></script>
<?= $this->endSection() ?>
