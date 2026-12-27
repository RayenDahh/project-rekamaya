    <section class="page-section" id="sec-pendaftaran">
      <div class="topbar">
        <div>
          <h1>Validasi Pendaftaran</h1>
          <p>Setujui atau tolak pengajuan pelanggan baru</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Pengajuan</h2>
        <span class="badge-count" id="countPendaftaran">0 pengajuan</span>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / paket…" id="searchPendaftaran"
            oninput="renderPendaftaran()">
          <select style="padding:8px 10px; border:1.5px solid #e5e7eb; border-radius:8px; font-size:13px; outline:none;"
            id="filterStatus" onchange="renderPendaftaran()">
            <option value="">Semua Status</option>
            <option value="Menunggu Approval">Menunggu</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
          </select>
        </div>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No WA</th>
              <th>Paket</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePendaftaran"></tbody>
        </table>
      </div>
    </section>
