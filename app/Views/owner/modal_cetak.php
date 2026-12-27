  <!-- dialog pilihan periode sebelum laporan dicetak -->
  <div class="modal-overlay" id="modalCetak">
    <div class="modal">
      <h3 id="cetakJudul">Cetak Laporan</h3>

      <div class="cetak-row">
        <div class="form-group">
          <label for="cetakBulan">Bulan</label>
          <select id="cetakBulan" onchange="perbaruiDialogCetak()"></select>
        </div>
        <div class="form-group">
          <label for="cetakTahun">Tahun</label>
          <select id="cetakTahun" onchange="perbaruiDialogCetak()"></select>
        </div>
      </div>
      <div class="form-group">
        <label for="cetakStatus">Status</label>
        <select id="cetakStatus" onchange="perbaruiDialogCetak()"></select>
      </div>

      <div class="cetak-info">
        <div><i class="fi fi-rr-document"></i> <span id="cetakNama"></span></div>
        <div id="cetakJumlah"></div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalCetak')">Batal</button>
        <button class="add-btn" id="btnProsesCetak" onclick="prosesCetak()"><i class="fi fi-rr-print"></i>
          Cetak</button>
      </div>
    </div>
  </div>
