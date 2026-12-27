<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Login - Rekamaya Inti Media<?= $this->endSection() ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="data:,">
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?> class="login-page"<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="login-card">

        <div class="login-logo">
            <img src="images/logo-rekamaya.png" alt="Logo Rekamaya Inti Media" class="login-logo-img">

            <p>Login Page</p>
        </div>

        <form onsubmit="event.preventDefault(); login();">

            <div class="form-group">
                <label>Username</label>
                <input type="text" id="username" placeholder="Masukkan Username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn btn-primary login-btn">
                Login
            </button>

        </form>

        <div class="login-footer">
            <a href="register.html">
                Daftar Akun
            </a>
        </div>
    </div>


    <script src="js/data-paket.js"></script>
    <script src="js/script.js"></script>
<?= $this->endSection() ?>
