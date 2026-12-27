// tombol menu untuk layar HP: sidebar disembunyikan dulu
(function () {
  const sidebar = document.querySelector('.sidebar');
  if (!sidebar) return;
  const tombol = document.createElement('button');
  tombol.type = 'button';
  tombol.className = 'menu-toggle';
  tombol.textContent = '☰';
  tombol.setAttribute('aria-label', 'Buka menu');
  const tirai = document.createElement('div');
  tirai.className = 'menu-tirai';
  const atur = buka => { sidebar.classList.toggle('open', buka); tirai.classList.toggle('open', buka); };
  tombol.onclick = () => atur(true);
  tirai.onclick = () => atur(false);
  sidebar.addEventListener('click', e => { if (e.target.closest('a')) atur(false); });
  document.body.append(tombol, tirai);
})();
