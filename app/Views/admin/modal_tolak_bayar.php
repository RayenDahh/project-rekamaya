  <div class="modal-overlay" id="modalTolakBayar">
    <div class="modal">
      <h3>Tolak Pembayaran</h3>
      <input type="hidden" id="tolakBayarId">
      <div class="form-group">
        <label>Alasan penolakan <small style="font-weight:400;color:#9ca3af">(akan terlihat oleh
            pelanggan)</small></label>
        <input type="text" id="inpAlasanTolak" placeholder="cth: Dana belum masuk / nominal tidak sesuai">
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal('modalTolakBayar')">Batal</button>
        <button class="btn btn-reject" onclick="simpanTolakBayar()">Tolak Pembayaran</button>
      </div>
    </div>
  </div>
