    <section class="page-section" id="sec-pendaftar">
      <div class="topbar">
        <div>
          <h1>Data Pendaftar</h1>
          <p>Hanya untuk dilihat. Persetujuan dilakukan oleh admin.</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Laporan Pendaftaran</h2>
        <div class="action-group">
          <button class="btn btn-outline" onclick="eksporCSV('pendaftar')"><i class="fi fi-rr-download"></i> Ekspor
            CSV</button>
          <button class="add-btn" onclick="bukaDialogCetak('pendaftar')"><i class="fi fi-rr-print"></i> Cetak
            Laporan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / paket…" id="qPendaftar"
            oninput="renderPendaftar()">
          <select class="flt" id="bulanPendaftar" onchange="renderPendaftar()"></select>
          <select class="flt" id="tahunPendaftar" onchange="renderPendaftar()"></select>
          <select class="flt" id="statusPendaftar" onchange="renderPendaftar()">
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
            </tr>
          </thead>
          <tbody id="tablePendaftar"></tbody>
        </table>
      </div>
      <p class="ringkas" id="ringkasPendaftar"></p>
    </section>
