    <section class="page-section" id="sec-pelanggan">
      <div class="topbar">
        <div>
          <h1>Data Pelanggan</h1>
          <p>Kelola semua data pelanggan aktif</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Daftar Pelanggan</h2>
        <button class="add-btn" onclick="openPelangganModal()"><i class="fi fi-rr-plus"></i> Tambah Pelanggan</button>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / alamat…" id="searchPelanggan"
            oninput="renderPelanggan()">
        </div>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No WA</th>
              <th>Paket</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tablePelanggan"></tbody>
        </table>
      </div>
    </section>
