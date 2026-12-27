    <section class="page-section" id="sec-pembayaran">
      <div class="topbar">
        <div>
          <h1>Validasi Pembayaran</h1>
          <p>Periksa pembayaran dari pelanggan lalu tandai lunas atau tolak</p>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="fi fi-rr-hourglass-end"></i></div>
          <div class="stat-info">
            <h3 id="statBayarMenunggu">0</h3>
            <p>Menunggu Verifikasi</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon teal"><i class="fi fi-rr-check"></i></div>
          <div class="stat-info">
            <h3 id="statBayarLunas">0</h3>
            <p>Lunas</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="fi fi-rr-receipt"></i></div>
          <div class="stat-info">
            <h3 id="statBayarBelum">0</h3>
            <p>Belum Bayar</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon pink"><i class="fi fi-rr-exclamation"></i></div>
          <div class="stat-info">
            <h3 id="statBayarTelat">0</h3>
            <p>Terlambat</p>
          </div>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Tagihan</h2>
        <div class="action-group">
          <span class="badge-count" id="countPembayaran">0 tagihan</span>
          <button class="add-btn" onclick="terbitkanTagihan()"><i class="fi fi-rr-refresh"></i> Terbitkan
            Tagihan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / ID / paket…" id="searchPembayaran"
            oninput="renderPembayaran()">
          <select style="padding:8px 10px; border:1.5px solid #e5e7eb; border-radius:8px; font-size:13px; outline:none;"
            id="filterBayar" onchange="renderPembayaran()">
            <option value="">Semua Status</option>
            <option value="MENUNGGU VERIFIKASI">Menunggu Verifikasi</option>
            <option value="BELUM BAYAR">Belum Bayar</option>
            <option value="TERLAMBAT">Terlambat</option>
            <option value="LUNAS">Lunas</option>
            <option value="DIBATALKAN">Dibatalkan</option>
          </select>
        </div>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Pelanggan</th>
              <th>Periode</th>
              <th>Paket</th>
              <th>Jumlah</th>
              <th>Jatuh Tempo</th>
              <th>Metode</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePembayaran"></tbody>
        </table>
      </div>
    </section>
