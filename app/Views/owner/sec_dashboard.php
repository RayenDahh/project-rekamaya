    <section class="page-section active" id="sec-dashboard">
      <div class="topbar">
        <div>
          <h1>Dashboard Owner</h1>
          <p>Selamat datang, <strong id="ownerName">Owner</strong>! Ringkasan usaha Rekamaya.</p>
        </div>
        <div class="topbar-right">
          <div class="admin-badge">
            <div class="admin-avatar">O</div>
            <span id="ownerBadge">Owner</span>
          </div>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-users"></i></div>
          <div class="stat-info">
            <h3 id="stTotalDaftar">0</h3>
            <p>Total Pendaftar</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="stPelanggan">0</h3>
            <p>Pelanggan Aktif</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-receipt"></i></div>
          <div class="stat-info">
            <h3 id="stBelumLunas">0</h3>
            <p>Tagihan Belum Lunas</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-wallet"></i></div>
          <div class="stat-info">
            <h3 id="stPendapatan" style="font-size:20px">Rp 0</h3>
            <p>Pendapatan Bulan Ini</p>
          </div>
        </div>
      </div>

      <div class="section-header" style="margin-top:8px;">
        <h2>Pendaftar Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pendaftar')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="recentPendaftar"></tbody>
        </table>
      </div>

      <div class="section-header" style="margin-top:24px;">
        <h2>Pembayaran Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pembayaran')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Pelanggan</th>
              <th>Periode</th>
              <th>Jumlah</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="recentBayar"></tbody>
        </table>
      </div>
    </section>
