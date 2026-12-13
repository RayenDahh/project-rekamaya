const DEFAULT_PAKET = [
  {
    id: 1, nama: 'Lite 10 Mbps', speed: '10 Mbps', harga: 'Rp 100.000', populer: true,
    deskripsi: 'Untuk kebutuhan dasar',
    fitur: ['Cocok untuk 1–5 perangkat', 'Browsing & media sosial lancar', 'IP Dinamis']
  },
  {
    id: 2, nama: 'Home 15 Mbps', speed: '15 Mbps', harga: 'Rp 150.000', populer: false,
    deskripsi: 'Untuk keluarga kecil',
    fitur: ['Cocok untuk 1–10 perangkat', 'Streaming HD & video call lancar', 'IP Dinamis']
  },
  {
    id: 3, nama: 'Stream 20 Mbps', speed: '20 Mbps', harga: 'Rp 200.000', populer: false,
    deskripsi: 'Untuk kebutuhan premium',
    fitur: ['Streaming 4K & gaming lancar', 'Cocok untuk 10–15 perangkat, WFH & online meeting', 'IP Dinamis']
  },
  {
    id: 4, nama: 'Max 30 Mbps', speed: '30 Mbps', harga: 'Rp 280.000', populer: false,
    deskripsi: 'Untuk kebutuhan intensif',
    fitur: ['Streaming 4K, gaming & upload lebih maksimal', 'Cocok untuk 1–20 perangkat & aktivitas online tanpa hambatan', 'IP Dinamis']
  },
];

//ambil paket dari localStorage, kalau kosong pakai paket bawaan
function getPaket() {
  const saved = JSON.parse(localStorage.getItem('paket'));
  if (!saved) return DEFAULT_PAKET;
  //data lama yang belum punya deskripsi dilengkapi dari paket bawaan
  return saved.map(p => {
    if (p.deskripsi !== undefined || p.fitur !== undefined) return p;
    const d = DEFAULT_PAKET.find(x => x.nama === p.nama);
    return d ? { ...p, deskripsi: d.deskripsi, fitur: d.fitur, populer: d.populer } : p;
  });
}
