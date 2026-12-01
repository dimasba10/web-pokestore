# POKESTORE

Aplikasi web **e-commerce dan live auction** khusus koleksi Pokémon (kartu TCG, action figure, booster box, dan item kolektor) yang dibangun menggunakan **Laravel**, **MySQL**, dan **Tailwind CSS** dengan antarmuka bertema **Dark & Purple**.

## Fitur Utama

* **Etalase & Pencarian Produk**
  * Menampilkan katalog produk lengkap dengan kode produk, kategori, kondisi barang (`condition`), harga, dan stok.
  * Dukungan autentikasi pengguna (Login & Register) dengan fitur *show/hide password*.
* **Keranjang Belanja & Checkout QRIS**
  * Tambah, ubah jumlah, dan hapus item di keranjang belanja.
  * Checkout dengan pembayaran QRIS (batas waktu 24 jam) beserta upload bukti bayar, pembatalan pesanan, dan pengembalian stok otomatis.
* **Live Auction (Lelang Langsung)**
  * Halaman lelang real-time yang menampilkan harga/bid tertinggi saat ini, pemimpin bid (*leader*), serta batas waktu berbasis zona waktu `Asia/Jakarta`.
  * Konfirmasi pemenang lelang langsung terhubung ke WhatsApp admin.
* **Panel Admin**
  * Manajemen produk (tambah produk beserta gambar, kondisi, stok, dan hapus produk).
  * Manajemen pesanan & pengiriman (verifikasi pesanan, input kurir & nomor resi, serta cetak resi).
  * Pembuatan dan pemantauan sesi lelang.

## Tech Stack

* **Backend:** PHP & Laravel Framework
* **Database:** MySQL
* **Frontend:** Blade Templates, Tailwind CSS (v4 CDN), Google Fonts (*Anton*, *Plus Jakarta Sans*, *JetBrains Mono*)

## Instalasi & Menjalankan di Lokal

1. **Clone repository**
   ```bash
   git clone [https://github.com/dimasba10/web-pokestore.git](https://github.com/dimasba10/web-pokestore.git)
   cd web-pokestore
