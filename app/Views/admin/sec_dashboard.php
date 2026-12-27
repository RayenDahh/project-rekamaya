    <section class="page-section active" id="sec-dashboard">
      <div class="topbar">
        <div>
          <h1>Dashboard Admin</h1>
          <p>Selamat datang kembali, <strong id="adminName">Admin</strong>!</p>
        </div>
        <div class="topbar-right">
          <div class="admin-badge">
            <div class="admin-avatar">A</div>
            <span id="adminBadge">Admin</span>
          </div>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-users"></i></div>
          <div class="stat-info">
            <h3 id="statPelanggan">0</h3>
            <p>Pelanggan Aktif</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-hourglass-end"></i></div>
          <div class="stat-info">
            <h3 id="statMenunggu">0</h3>
            <p>Menunggu Approval</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="statDisetujui">0</h3>
            <p>Disetujui Bulan Ini</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-box"></i></div>
          <div class="stat-info">
            <h3>4</h3>
            <p>Paket Internet</p>
          </div>
        </div>
      </div>

      <div class="section-header" style="margin-top:8px;">
        <h2>Pendaftaran Terbaru</h2>
        <a href="#" class="btn btn-outline" onclick="switchSection('sec-pendaftaran')">Lihat Semua</a>
      </div>
      <div class="table-box">
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="recentPendaftaran"></tbody>
        </table>
      </div>
    </section>
