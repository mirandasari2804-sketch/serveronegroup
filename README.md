# SERVER ONE - Platform Web Telekomunikasi & Pembayaran QRIS

**SERVER ONE** adalah aplikasi web layanan telekomunikasi full stack modern yang terinspirasi dari MyTelkomsel. Aplikasi ini dibangun secara fungsional (*functional web application*) untuk melayani pembelian pulsa, paket internet, manajemen operator seluler, pembayaran digital QRIS dinamis berbatas waktu, verifikasi webhook, aktivasi produk melalui provider telekomunikasi, pelaporan PDF/Excel, serta audit log aktivitas.

---

## 1. Arsitektur & Teknologi

### Backend
- **Framework**: Laravel 10 (PHP 8.1+)
- **Database**: PostgreSQL 18
- **ORM**: Laravel Eloquent ORM
- **Autentikasi & Middleware**: Role-Based Access Control (`admin` & `user`)
- **PDF Engine**: Barryvdh DomPDF
- **QR Code Engine**: SimpleSoftwareIO QR Code / Dynamic EMVCo QRIS Generator

### Frontend
- **UI Framework**: Bootstrap 5.3 & Bootstrap Icons
- **Visual Charts**: Chart.js 4.4 (Grafik Penjualan & Pendapatan 7 Hari)
- **Typography**: Inter (Google Fonts)
- **Desain UI/UX**:
  - Primary: `#2563EB` (Blue)
  - Secondary: `#1E3A8A` (Navy)
  - Surface: `#EFF6FF` (Light Blue)
  - Text: `#1E293B` (Dark Slate)
  - Mobile Bottom Navigation Bar untuk smartphone dan Sidebar responsif untuk panel admin.

---

## 2. Struktur Database PostgreSQL (10 Tabel)

Aplikasi menggunakan database tunggal **PostgreSQL** bernama `server_one`:

1. `users`: Menyimpan identitas akun, email, nomor handphone, role (`admin` / `user`), status (`active` / `inactive`), dan password ter-hash.
2. `operators`: Daftar operator seluler (Telkomsel, Indosat Ooredoo, XL Axiata, Tri, Smartfren, Axis).
3. `categories`: Kategori produk telekomunikasi (Pulsa Reguler, Paket Internet).
4. `products`: Katalog pulsa dan paket internet (operator_id, category_id, nominal/kuota, masa aktif, harga jual, harga modal, status).
5. `promos`: Kupon diskon promosi (`HEMAT5K`, `SERVERONE10`, `DISCON10K`) bertipe persentase (%) atau nominal tetap (Rp).
6. `transactions`: Header transaksi (kode `TRX-YYYYMMDD-XXXX`, user_id, total_price, diskon, payment_status, transaction_status, notes).
7. `transaction_details`: Item transaksi (product_id, phone_number tujuan, harga, subtotal).
8. `payments`: Record gateway QRIS (payment_reference, qr_code_url, qr_code_payload EMVCo, amount, expired_at, paid_at).
9. `notifications`: Notifikasi real-time akun pengguna (transaksi dibuat, pembayaran berhasil, aktivasi produk sukses/gagal).
10. `activity_logs`: Audit trail aktivitas administrator dan aksi sensitif pengguna dengan IP Address & User Agent.

---

## 3. Akun Pengguna Bawaan (Default Credentials)

Database Seeder telah menginisialisasi 2 akun utama dengan tombol auto-fill cepat di halaman login:

| Peran (Role) | Alamat Email | Kata Sandi | Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@serverone.com` | `password123` | Dashboard Admin, Manajemen Produk, Operator, Kategori, User, Transaksi, Promo, Broadcast Notifikasi, Laporan PDF & Excel |
| **Pelanggan (User)** | `user@serverone.com` | `password123` | Dashboard Pelanggan, Beli Pulsa, Beli Paket Internet, Bayar QRIS, Riwayat Transaksi, Invoice PDF, Profil |

---

## 4. Alur Kerja Fitur (Workflow)

### A. Pembelian Pulsa & Paket Internet
1. Pengguna memasukkan nomor handphone tujuan.
2. Sistem secara otomatis mendeteksi operator seluler berdasarkan 4 digit pertama (misal: `0812` $\rightarrow$ Telkomsel, `0857` $\rightarrow$ Indosat, `0896` $\rightarrow$ Tri).
3. Pengguna memilih nominal pulsa atau paket kuota internet yang diinginkan.
4. Pengguna dapat memasukkan kode promo (misal: `HEMAT5K` atau `SERVERONE10`) untuk mendapatkan potongan harga langsung.
5. Sistem memvalidasi ketersediaan produk dan mencegah transaksi duplikat dalam rentang waktu singkat.

### B. Pembayaran QRIS Dinamis & Webhook
1. Sistem menerbitkan invoice dan transaksi berstatus `payment_status: pending` dan `transaction_status: pending`.
2. Sistem menghasilkan string QRIS standar EMVCo dinamis berbatas waktu (countdown timer 15 menit).
3. Halaman pembayaran memantau status secara live (*polling background* setiap 3.5 detik).
4. Ketika gateway mengirim webhook resmi ke `/webhook/payment` dengan signature HMAC SHA-256 yang valid:
   - `payment_status` berubah menjadi `paid`.
   - `transaction_status` berubah menjadi `processing`.
   - Transaksi otomatis diteruskan ke **ProviderService** untuk aktivasi produk ke nomor tujuan.
   - Status aktivasi diperbarui menjadi `success` beserta Serial Number (SN) dan notifikasi masuk ke akun pelanggan.
5. Disediakan tombol **[SIMULASI] Bayar Sukses Sekarang (Webhook Test)** di halaman pembayaran untuk kemudahan demonstrasi tanpa memerlukan aplikasi perbankan sungguhan.

---

## 5. Cara Menjalankan Aplikasi

### Prasyarat
- PHP 8.1+ dengan ekstensi `pdo_pgsql`, `pgsql`, `openssl`, `mbstring` aktif.
- PostgreSQL 14+ (server cluster berjalan di port 5433 atau 5432).
- Composer 2.x

### Langkah Instalasi
1. **Clone / Buka Direktori Proyek**:
   ```bash
   cd "C:\laragon\www\Server One"
   ```

2. **Pastikan Database PostgreSQL Berjalan**:
   ```powershell
   & "C:\Program Files\PostgreSQL\18\bin\pg_ctl.exe" -D "c:\laragon\www\Server One\postgres_data" start
   ```

3. **Konfigurasi Environment `.env`**:
   Pastikan pengaturan database di `.env` telah sesuai:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5433
   DB_DATABASE=server_one
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

4. **Jalankan Migrasi & Seeder Data Awal**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan Web Server**:
   ```bash
   php artisan serve --port=8000
   ```

6. **Buka Aplikasi di Browser**:
   - URL Aplikasi: [http://localhost:8000](http://localhost:8000)
   - Login Admin: `admin@serverone.com` / `password123`
   - Login User: `user@serverone.com` / `password123`

---

## 6. Menjalankan Pengujian Otomatis (Testing)

Seluruh alur utama telah diuji menggunakan PHPUnit:

```bash
php artisan test
```

### Hasil Test Suite:
- **AuthTest**: 6 test (Registrasi, Login, Validasi, Logout, Role redirect) $\rightarrow$ **PASS**
- **RoleAccessTest**: 5 test (Proteksi rute Admin & User, Isolasi transaksi) $\rightarrow$ **PASS**
- **AdminCrudTest**: 4 test (CRUD Operator, Kategori, Produk, Promo) $\rightarrow$ **PASS**
- **PurchaseAndPaymentTest**: 6 test (Auto-detect operator, Checkout, QRIS, Webhook Signature, Invoice PDF) $\rightarrow$ **PASS**
- **ExampleTest & Unit**: 2 test $\rightarrow$ **PASS**

**Total: 23 Passed, 77 Assertions (100% Berhasil)**.
