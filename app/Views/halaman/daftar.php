<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Pendaftaran Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?> class="daftar-page"<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="daftar-card">

        <h2>Form Pendaftaran</h2>

        <div class="daftar-group">
            <label>Nama Lengkap</label>
            <input type="text" id="nama" placeholder="Masukkan Nama Lengkap" required>
        </div>

        <div class="daftar-group">
            <label>Alamat</label>
            <input type="text" id="alamat" placeholder="Masukkan Alamat" required>
        </div>

        <div class="daftar-group">
            <label>No WhatsApp</label>
            <input type="text" id="telepon" placeholder="Masukkan No WhatsApp" required>
        </div>

        <div class="daftar-group">
            <label>Paket</label>
            <select id="paketSelect" required>
                <option value="">Pilih Paket</option>
            </select>
        </div>

        <button onclick="daftar()" type="button" class="btn btn-primary daftar-btn">
            Kirim Pendaftaran
        </button>

        <div class="daftar-footer">
            <a href="index.html">
                Kembali ke Beranda
            </a>
        </div>

    </div>

    <script src="js/data-paket.js"></script>
    <script src="js/script.js"></script>
<?= $this->endSection() ?>
