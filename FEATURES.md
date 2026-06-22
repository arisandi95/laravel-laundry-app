# Fitur Aplikasi Management Transaksi Laundry

## 1. Ringkasan Aplikasi
Aplikasi ini mengelola seluruh siklus transaksi laundry: pembuatan order, penjadwalan layanan, pengelolaan pelanggan, pemrosesan pembayaran, dan pelaporan. Sistem mendukung dua peran utama: **admin** dan **user**.

## 2. Peran dan Hak Akses
- `admin`
  - Mengelola semua data pelanggan, pesanan, layanan, harga, pembayaran, dan laporan.
  - Mengakses dashboard admin untuk ringkasan KPI laundry.
  - Mengelola akun user dan hak akses.
  - Menyetujui/menolak perubahan layanan dan memproses refund.
- `user`
  - Membuat order laundry baru.
  - Melihat status order dan riwayat transaksi.
  - Melihat invoice, melengkapi data pengambilan/pengantaran, dan melakukan pembayaran.
  - Mengelola profil dan preferensi.

## 3. Modul Fitur Detail

### 3.1 Autentikasi & Otorisasi
- Registrasi user dengan nama, email, nomor telepon, alamat, dan kata sandi.
- Login/logout dan reset password via email.
- Middleware otorisasi berdasarkan peran (`admin`, `user`).
- Role management: only admin can mengubah peran atau menonaktifkan user.

### 3.2 Manajemen Pelanggan
- CRUD data pelanggan laundry.
- Informasi pelanggan: nama, nomor telepon, email, alamat, catatan preferensi, status aktif.
- Relasi satu pelanggan ke banyak order.
- Validasi alamat dan nomor telepon.

### 3.3 Katalog Layanan Laundry
- CRUD layanan laundry.
- Atribut layanan: nama layanan, tipe berat (`kilo`, `pcs`, `set`), durasi estimasi, harga satuan, kategori (`cuci`, `setrika`, `komplit`, `express`).
- Pengaturan harga khusus untuk `express`, `wash & fold`, `dry cleaning`.
- Opsi layanan tambahan: pewangi, antar jemput, cuci sofa/karpet.

### 3.4 Pembuatan Order Laundry
- User dapat membuat order dengan memilih pelanggan, layanan, berat/kuantitas, paket layanan, tanggal masuk, dan tanggal estimasi selesai.
- Menentukan jenis pengambilan: `ambil di toko`, `antar`, `jemput`.
- Menyertakan catatan khusus order.
- Menghasilkan nomor order unik.
- Validasi input order: berat/kuantitas > 0, tanggal masuk tidak di masa lalu, estimasi selesai setelah tanggal masuk.

### 3.5 Alur Status Order
- Status order utama:
  - `draft` / `baru`
  - `diproses`
  - `siap diambil`
  - `sedang diantar`
  - `selesai`
  - `dibatalkan`
- Admin dapat memperbarui status order.
- User dapat melihat status secara real-time di dashboard.
- Otomatisasi status ketika pembayaran lunas atau saat order selesai.

### 3.6 Manajemen Pembayaran
- CRUD pembayaran terkait order.
- Atribut pembayaran: metode (`tunai`, `transfer bank`, `QRIS`), jumlah, tanggal pembayaran, status (`pending`, `paid`, `failed`, `refunded`).
- Integrasi sederhana dengan gateway pembayaran (stub/mock) untuk agent coding AI.
- Kalkulasi total order berdasarkan detail layanan, diskon, biaya tambahan, dan pajak.
- Invoice digital yang bisa diunduh atau dikirim via email.

### 3.7 Dashboard Admin
- Ringkasan metrik utama:
  - total pendapatan harian/mingguan/bulanan
  - jumlah order aktif, selesai, dibatalkan
  - jumlah pelanggan baru
  - layanan paling populer
- Grafik ringkas tren transaksi.
- Tabel order terbaru dan status uptime.

### 3.8 Riwayat Order dan Laporan
- Halaman riwayat order untuk user dan admin.
- Filter dan pencarian berdasarkan tanggal, status, pelanggan, atau nomor order.
- Laporan keuangan sederhana: pendapatan per periode, order per jenis layanan.
- Export laporan sebagai CSV/Excel (opsional untuk AI agent).

### 3.9 Notifikasi & Pesan
- Notifikasi in-app untuk perubahan status order dan request pembayaran.
- Opsi pemberitahuan email saat order siap diambil atau pembayaran diterima.
- Pesan validasi dan error yang jelas di UI.

### 3.10 Profil dan Pengaturan User
- Halaman profil user untuk mengubah nama, email, telepon, alamat, dan password.
- Pengaturan preferensi notifikasi.
- Riwayat order pribadi dan status order.

### 3.11 Administrasi Sistem
- Halaman manajemen user oleh admin.
- Pengaturan toko laundry: nama toko, alamat, jam operasional, kontak, dan ketentuan layanan.
- Pengaturan harga default, ongkos antar jemput, dan diskon promosi.

## 4. Spesifikasi Data Domain

### 4.1 Entitas Utama
- `User` (peran `admin` atau `user`)
- `Customer` / `Pelanggan`
- `LaundryService`
- `LaundryOrder`
- `OrderItem` (jika order dapat berisi beberapa layanan)
- `Payment`
- `Role` / `Permission` jika diperlukan

### 4.2 Relasi Kunci
- `User` 1 - N `LaundryOrder` (user membuat order)
- `Customer` 1 - N `LaundryOrder` (pelanggan dapat memiliki banyak order)
- `LaundryOrder` 1 - N `OrderItem` (order dapat berisi beberapa item layanan)
- `LaundryOrder` 1 - 1/ N `Payment` (order dapat memiliki satu atau beberapa pembayaran)
- `LaundryService` 1 - N `OrderItem`

## 5. Non-Functional & Deployment

- Deployment target: **Vercel**.
- API harus stateless, cocok untuk hosting serverless.
- Semua konfigurasi sensitif disimpan di environment variables (`.env` untuk lokal, Vercel env vars untuk produksi).
- Fokus pada performa dan keamanan: validasi server-side, otorisasi role-based, dan proteksi data user.
- Gunakan format URL RESTful untuk endpoint API.

## 6. Instruksi untuk AI Agent Coding

1. Mulai dari pembuatan model dan migration untuk `User`, `Customer`, `LaundryService`, `LaundryOrder`, `OrderItem`, dan `Payment`.
2. Buat middleware otorisasi role `admin`/`user`.
3. Implementasikan layanan inti (`LaundryOrderService`, `PaymentService`, `CustomerService`).
4. Buat Form Request untuk validasi order, customer, payment, dan profil.
5. Rancang UI admin dashboard dan user order flow menggunakan Blade + Tailwind.
6. Siapkan endpoint API yang bersih dan dokumentasikan model output JSON untuk front-end.
7. Tambahkan test coverage minimal untuk alur order, status order, dan otorisasi role.
