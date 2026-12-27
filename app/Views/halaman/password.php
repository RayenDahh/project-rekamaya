<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Ganti Password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main style="max-width:360px;margin:40px auto;padding:0 16px;font-family:sans-serif">
  <p><a href="javascript:history.back()">&larr; Kembali</a></p>
  <p id="pesan" role="status"></p>
  <h2>Ganti Password</h2>
  <input id="lama" type="password" placeholder="Password lama">
  <input id="baru" type="password" placeholder="Password baru (min. 6)">
  <input id="ulang" type="password" placeholder="Ulangi password baru">
  <button id="ganti">Simpan</button>
  <section id="reset" hidden>
    <h2>Reset Password Pelanggan</h2>
    <input id="username" placeholder="Username pelanggan">
    <input id="sementara" placeholder="Password baru (min. 6)">
    <button id="btnReset">Reset</button>
  </section>
</main>
<style>main input,main button{display:block;width:100%;box-sizing:border-box;margin:8px 0;padding:10px}</style>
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
    else el('reset').hidden = d.user.role !== 'admin';
  });
  el('ganti').onclick = () => el('baru').value !== el('ulang').value
    ? tulis('Konfirmasi password tidak sama.')
    : kirim({aksi: 'ganti', lama: el('lama').value, baru: el('baru').value});
  el('btnReset').onclick = () => kirim({aksi: 'reset', username: el('username').value, baru: el('sementara').value});
})();
</script>
<?= $this->endSection() ?>
