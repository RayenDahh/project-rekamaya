  <div class="modal-overlay" id="modalPelanggan">
    <div class="modal">
      <h3 id="modalPelangganTitle">Tambah Pelanggan</h3>
      <input type="hidden" id="editPelangganId">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" id="inpNama" placeholder="Nama lengkap pelanggan">
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <input type="text" id="inpAlamat" placeholder="Alamat lengkap">
      </div>
      <div class="form-group">
        <label>No WhatsApp</label>
        <input type="text" id="inpWA" placeholder="628xxxxxxxxxx">
      </div>
      <div class="form-group">
        <label>Paket Internet</label>
        <select id="inpPaket">
          <option value="">Pilih Paket</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select id="inpStatus">
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalPelanggan')">Batal</button>
        <button class="btn btn-primary" onclick="savePelanggan()">Simpan</button>
      </div>
    </div>
  </div>
