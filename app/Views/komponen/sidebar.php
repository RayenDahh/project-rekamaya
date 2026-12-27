<aside class="sidebar">
    <div class="brand">
      <img src="images/logo-icon.png" alt="Logo Rekamaya" class="brand-logo">
      <div>
        <h2>REKAMAYA</h2>
        <span><?= esc($peran) ?></span>
      </div>
    </div>

    <ul class="menu">
<?php foreach ($menu as $i => $m): ?>
      <li<?= $i === 0 ? ' class="active"' : '' ?> data-target="<?= $m['target'] ?>">
        <a href="#"><i class="fi <?= $m['ikon'] ?>"></i> <?= esc($m['label']) ?><?= $m['tambahan'] ?? '' ?></a>
      </li>
<?php endforeach ?>
    </ul>

    <div class="sidebar-divider"></div>
    <a href="password.html" style="display:block;margin:8px 0;color:inherit;text-align:center">Ganti Password</a>
    <button class="logout-btn" onclick="logout()"><i class="fi fi-rr-sign-out"></i> Logout</button>
    <p class="icon-credit">Uicons by <a href="https://www.flaticon.com/uicons" target="_blank"
        rel="noopener">Flaticon</a></p>
  </aside>
