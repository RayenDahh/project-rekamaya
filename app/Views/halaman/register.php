<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Registrasi<?= $this->endSection() ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?> class="register-page"<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="register-card">
        <h2>Registrasi Pelanggan</h2>
        <div class="registrasi-group">
            <label>Username</label>
            <input type="text" id="username" placeholder="Masukkan Username" required>
        </div>

        <div class="registrasi-group">
            <label>Password</label>
            <input type="password" id="password" placeholder="Masukkan Password" required>
        </div>

        <div class="registrasi-group">
            <label>Konfirmasi Password</label>
            <input type="password" id="confirmPassword" placeholder="Ulangi Password" required>
        </div>

        <button onclick="registerUser()" type="submit" class="btn btn-primary register-btn">
            Daftar
        </button>
        <div class="register-footer">
            <a href="login.html">
                Kembali
            </a>
        </div>
    </div>
    <script src="js/data-paket.js"></script>
    <script src="js/script.js"></script>
<?= $this->endSection() ?>
