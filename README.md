# flowerdhistoire.ktb

Aplikasi web manajemen pesanan untuk UMKM. Admin dan staf dapat mengelola produk, pelanggan, dan pesanan dalam satu dashboard, lengkap dengan chat Customer Service yang dijawab bot AI.

## Fitur

- Login dan logout dengan peran **admin** dan **staf**
- Kelola produk, termasuk unggah foto
- Kelola pelanggan dan pesanan beserta statusnya (`baru`, `diproses`, `dikirim`, `selesai`, `batal`)
- Total harga pesanan dihitung otomatis
- Riwayat pesanan
- Tombol **Kirim ke WA** dengan pesan konfirmasi yang terisi otomatis
- Widget chat CS dengan bot AI yang membaca katalog dari database
- Pembatasan jumlah pesan chat per menit
- Ekspor data ke CSV

## Tech Stack

| Bagian | Teknologi |
|---|---|
| Bahasa | PHP |
| Framework | CodeIgniter 4 |
| Database | MySQL / MariaDB |
| Tampilan | HTML, CSS, JavaScript |
| Bot AI | API AI eksternal |

## Cara Menjalankan

**Kebutuhan:** PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`, `curl`), Composer, dan MySQL/MariaDB.

1. Pasang dependensi:

   ```bash
   composer install
   ```

2. Buat database kosong di MySQL, `flowerdhistoire`.

3. Buat tabel dan isi data contoh:

   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   ```

4. Jalankan server:

   ```bash
   php spark serve
   ```

5. Buka `http://localhost:8080`.
