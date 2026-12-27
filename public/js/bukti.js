// bukti pembayaran dibuka sebagai pop-up di halaman yang sama
(function () {
  const lapisan = document.createElement('div');
  lapisan.className = 'bukti-lapisan';
  const tutup = document.createElement('button');
  tutup.type = 'button';
  tutup.className = 'bukti-tutup';
  tutup.textContent = '✕ Tutup';
  const gambar = document.createElement('img');
  gambar.alt = 'Bukti pembayaran';
  lapisan.append(tutup, gambar);
  document.body.append(lapisan);

  const tutupBukti = () => { lapisan.classList.remove('open'); gambar.removeAttribute('src'); };
  document.addEventListener('click', e => {
    const link = e.target.closest('a[href*="api/bukti"]');
    if (!link) return;
    e.preventDefault();
    gambar.src = link.href;
    lapisan.classList.add('open');
  });
  tutup.onclick = tutupBukti;
  lapisan.addEventListener('click', e => { if (e.target === lapisan) tutupBukti(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupBukti(); });
})();
