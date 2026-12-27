    <section class="page-section" id="sec-pembayaran">
      <div class="topbar">
        <div>
          <h1>Data Pembayaran</h1>
          <p>Hanya untuk dilihat. Validasi pembayaran dilakukan oleh admin.</p>
        </div>
      </div>

      <div class="section-header">
        <h2>Laporan Keuangan</h2>
        <div class="action-group">
          <button class="btn btn-outline" onclick="eksporCSV('bayar')"><i class="fi fi-rr-download"></i> Ekspor
            CSV</button>
          <button class="add-btn" onclick="bukaDialogCetak('bayar')"><i class="fi fi-rr-print"></i> Cetak
            Laporan</button>
        </div>
      </div>

      <div class="table-box">
        <div class="table-toolbar">
          <input class="search-input" type="text" placeholder="Cari nama / ID / paket…" id="qBayar"
            oninput="renderBayar()">
          <select class="flt" id="bulanBayar" onchange="renderBayar()"></select>
          <select class="flt" id="tahunBayar" onchange="renderBayar()"></select>
          <select class="flt" id="statusBayar" onchange="renderBayar()">
            <option value="">Semua Status</option>
            <option value="LUNAS">Lunas</option>
            <option value="MENUNGGU VERIFIKASI">Menunggu Verifikasi</option>
            <option value="BELUM BAYAR">Belum Bayar</option>
            <option value="TERLAMBAT">Terlambat</option>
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
              <th>Tgl Bayar</th>
              <th>Metode</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="tableBayar"></tbody>
        </table>
      </div>
      <p class="ringkas" id="ringkasBayar"></p>
      <p class="pay-hint">Filter bulan &amp; tahun pada data pembayaran mengikuti <strong>periode tagihan</strong>,
        bukan tanggal bayar.</p>
    </section>
