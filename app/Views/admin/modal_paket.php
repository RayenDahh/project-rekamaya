  <div class="modal-overlay" id="modalPaket">
    <div class="modal">
      <h3 id="modalPaketTitle">Tambah Paket</h3>
      <input type="hidden" id="editPaketId">
      <div class="form-group">
        <label>Nama Paket</label>
        <input type="text" id="inpPaketNama" placeholder="cth: Home 15 Mbps">
      </div>
      <div class="form-group">
        <label>Kecepatan</label>
        <input type="text" id="inpPaketSpeed" placeholder="cth: 15 Mbps">
      </div>
      <div class="form-group">
        <label>Harga / Bulan</label>
        <input type="text" id="inpPaketHarga" placeholder="cth: Rp 150.000">
      </div>
      <div class="form-group">
        <label>Deskripsi Singkat</label>
        <input type="text" id="inpPaketDesk" placeholder="cth: Untuk keluarga kecil">
      </div>
      <div class="form-group">
        <label>Fitur / Keterangan <small>(satu per baris)</small></label>
        <textarea id="inpPaketFitur" rows="4" placeholder="cth: Cocok untuk 1–10 perangkat"></textarea>
      </div>
      <label class="check-row">
        <input type="checkbox" id="inpPaketPopuler"> Tandai sebagai paket populer
      </label>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalPaket')">Batal</button>
        <button class="btn btn-primary" onclick="savePaket()">Simpan</button>
      </div>
    </div>
  </div>
