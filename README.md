# 🏍️ Dimitrescu Workshop

Aplikasi web full-stack berbasis **Laravel** untuk manajemen penjualan sparepart motor, pemesanan servis bengkel (*service booking*), dan kemitraan bengkel (*partner garage*) dengan sistem hak akses multi-role.

---

## ✨ Fitur Utama

### 1. Multi-Role Authentication & Authorization
* **Customer:** Registrasi & login, menjelajahi katalog produk berdasarkan kategori, mengelola keranjang belanja, checkout pesanan, mengunggah bukti pembayaran, melacak status pengiriman, serta melakukan booking jadwal servis.
* **Owner (Mitra Bengkel):** Pengajuan verifikasi kepemilikan bengkel, manajemen profil bengkel mitra, serta pengelolaan jadwal booking servis yang masuk.
* **Admin:** Verifikasi akun owner/bengkel mitra, manajemen data master kategori & produk, konfirmasi pembayaran & pembaruan resi pengiriman pesanan, serta pemantauan laporan transaksi.

### 2. E-Commerce Sparepart Motor
* Katalog produk sparepart terkelompok berdasarkan kategori (`Category`, `Product`).
* Manajemen keranjang belanja (`Cart`) dan pembuatan pesanan (`Order`, `OrderItem`).
* Alur pembayaran berbasis upload bukti transfer (*payment proof*) dan pembaruan status pengiriman (*shipping tracking*).

### 3. Booking Servis & Kemitraan Bengkel
* Pemesanan layanan servis kendaraan oleh pelanggan (`Booking`).
* Integrasi pemilihan bengkel mitra (`PartnerGarage`) dan validasi legalitas mitra (`OwnerVerification`).

### 4. Laporan & Dokumentasi Sistem
* Rekapitulasi laporan transaksi dan operasional (`Report`).
* Dokumentasi skema relasi database tersedia di [`docs/erd.md`](docs/erd.md) dan [`docs/erd.puml`](docs/erd.puml).

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP, Laravel Framework
* **Frontend:** Blade Template, Tailwind CSS, Vite, Axios
* **Database:** SQLite (default lokal) / MySQL compatible

---

## 🗄️ Struktur Database Utama

Proyek ini menggunakan migrasi terstruktur dengan tabel-tabel inti berikut:
* `users` & `owner_verifications` — Data pengguna, avatar, role akses, dan status verifikasi mitra.
* `categories` & `products` — Pengelompokan dan detail stok/harga sparepart.
* `carts`, `orders`, & `order_items` — Alur transaksi keranjang, detail item, status pembayaran, bukti bayar, dan tracking pengiriman.
* `partner_garages` & `bookings` — Data bengkel mitra dan jadwal reservasi servis pelanggan.
* `reports` — Pencatatan laporan operasional sistem.

---

## 🚀 Cara Menjalankan di Lokal

1. **Clone repository**
   ```bash
   git clone [https://github.com/Rahman-alghi/dimitrescu-workshop.git](https://github.com/Rahman-alghi/dimitrescu-workshop.git)
   cd dimitrescu-workshop

## 📸 Dokumentasi & Preview Aplikasi

Seluruh tampilan antarmuka (*UI Walkthrough*) untuk role **Customer**, **Admin**, dan **Owner**, serta dokumen pendukung proyek dapat dilihat melalui tautan berikut:
* 📂 **[Lihat Preview Tampilan & Dokumentasi Lengkap (Google Drive)](https://drive.google.com/drive/folders/14MJbYZsEyaDh8QD-ClbhPZ114-NpMeCu?usp=sharing)**