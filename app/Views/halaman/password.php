<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Ganti Password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
body{margin:0;background:#f5f4fb;font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:#1c1b29}
main{max-width:380px;margin:0 auto;padding:32px 16px}
.kartu{background:#fff;border-radius:16px;padding:28px 22px;box-shadow:0 8px 30px rgba(60,40,120,.1)}
.kartu img{width:44px;display:block}
h2{margin:14px 0 4px}
.kecil{margin:0 0 18px;color:#6b6a7b;font-size:14px}
label{display:block;font-size:13px;font-weight:600;margin-top:12px}
input,button{width:100%;box-sizing:border-box;border-radius:10px;padding:12px;font:inherit}
input{border:1px solid #d9d7e8;margin-top:6px}
button{border:0;margin-top:20px;color:#fff;font-weight:700;background:linear-gradient(90deg,#6c5ce7,#c2417a)}
a{display:inline-block;margin-bottom:14px;color:#6c5ce7;text-decoration:none;font-weight:600}
#pesan{font-size:14px;margin:12px 0 0;text-align:center}
</style>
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
<script>
(function () {
  const el = id => document.getElementById(id);
  const tulis = t => { el('pesan').textContent = t; };
  async function kirim(data) {
    const res = await fetch('api/password', {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)});
    const hasil = await res.json();
    tulis(hasil.pesan);
    if (hasil.ok) document.querySelectorAll('main input').forEach(i => { i.value = ''; });
  }
  fetch('api/me').then(r => r.json()).then(d => {
    if (!d.user) location.href = 'login.html';
  });
  el('ganti').onclick = () => el('baru').value !== el('ulang').value
    ? tulis('Konfirmasi password tidak sama.')
    : kirim({aksi: 'ganti', lama: el('lama').value, baru: el('baru').value});
})();
</script>
<?= $this->endSection() ?>
