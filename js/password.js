// ganti password akun sendiri
(function () {
  const el = id => document.getElementById(id);
  const tulis = t => { el('pesan').textContent = t; };
  async function kirim(data) {
    const res = await fetch('api/password.php', {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)});
    const hasil = await res.json();
    tulis(hasil.pesan);
    if (hasil.ok) document.querySelectorAll('main input').forEach(i => { i.value = ''; });
  }
  fetch('api/me.php').then(r => r.json()).then(d => {
    if (!d.user) location.href = 'login.html';
  });
  el('ganti').onclick = () => el('baru').value !== el('ulang').value
    ? tulis('Konfirmasi password tidak sama.')
    : kirim({aksi: 'ganti', lama: el('lama').value, baru: el('baru').value});
})();
