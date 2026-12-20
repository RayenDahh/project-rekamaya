//Data paket disimpan di server (data/paket.json) dan diambil lewat api/paket.php.
//getPaket() tetap sinkron: ia membaca salinan di memori yang diisi oleh muatPaket().
//Panggil muatPaket() dulu sebelum halaman memakai getPaket().

let PAKET_CACHE = [];
let PAKET_SIAP  = false;     //true setelah data paket berhasil diambil dari server
let paketPromise = null;

function paketSiap() { return PAKET_SIAP; }
function getPaket()  { return PAKET_CACHE; }

function isiPaket(list) {
  PAKET_CACHE = Array.isArray(list) ? list : [];
  PAKET_SIAP  = true;
}

//ambil paket dari server; hasilnya true kalau berhasil, false kalau gagal
function muatPaket() {
  if (!paketPromise) {
    paketPromise = fetch('api/paket.php', { credentials: 'same-origin' })
      .then(res => res.json())
      .then(data => {
        if (!data.ok) throw new Error(data.pesan || 'Gagal memuat paket');
        isiPaket(data.paket);
        return true;
      })
      .catch(err => {
        console.error('Gagal memuat paket:', err);
        paketPromise = null;     //boleh dicoba lagi
        return false;
      });
  }
  return paketPromise;
}

//kirim perubahan paket (khusus admin): {aksi:'simpan', paket:{...}} atau {aksi:'hapus', id}
async function kirimPaket(body) {
  try {
    const res = await fetch('api/paket.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(body)
    });
    const data = await res.json();
    if (data.ok) isiPaket(data.paket);
    return data;
  } catch (err) {
    return { ok: false, pesan: 'Tidak dapat terhubung ke server.' };
  }
}
