# VISORA — Platform Pemesanan Jasa Video Editing & Desain Grafis

VISORA adalah platform digital berbasis Laravel yang menghubungkan pelanggan (**User**) dengan tenaga kreatif (**Eksekutor**) untuk pemesanan jasa **Video Editing** dan **Desain Grafis** secara terorganisir, mulai dari pemilihan paket layanan, penugasan oleh **Admin**, penerimaan pesanan, pembaruan progres, hingga pengunggahan hasil akhir.

---

## Fokus Layanan

1. **Jasa Video Editing**: video promosi produk/bisnis, konten media sosial (Instagram Reels & TikTok), video YouTube (vlog & edukasi), dan video cinematic.
2. **Jasa Desain Grafis**: desain logo & identitas brand, poster & flyer promosi, konten media sosial (Feed & Story), serta banner & brosur promosi.

---

## Alur Transaksi & Master Data

### Master Data (M1–M3)

| Kode | Master Data | Tabel | Penanggung Jawab |
| --- | --- | --- | --- |
| **M1** | Kategori Layanan | `kategori_layanan` | **Zalfa Zahiya Nur Widianti** |
| **M2** | Paket Layanan Jasa | `paket_layanan` | **Evelyn Indriany** |
| **M3** | Add-on Layanan | `addon_layanan` | **Helga Dianova Ardhani** |

### Transaksi Bisnis (T1–T5)

| Kode | Transaksi Bisnis | Pelaksana | Penanggung Jawab |
| --- | --- | --- | --- |
| **T1** | Pemesanan Paket Layanan (Backend + Frontend) | User | **Zalfa Zahiya Nur Widianti** |
| **T1** | Pemesanan Paket Layanan (Integrasi Frontend) | User | **Evelyn Indriany** |
| **T2** | Penugasan Pesanan | Admin | **Evelyn Indriany** |
| **T3** | Penerimaan Pesanan | Eksekutor | **Helga Dianova Ardhani** |
| **T4** | Pengerjaan Pesanan | Eksekutor | **Zanuba Zahidah Muazzaroh** |
| **T5** | Pengunggahan Hasil Pekerjaan | Eksekutor | **Zanuba Zahidah Muazzaroh** |

> **Catatan:** Registrasi dan login dibuat sebagai fitur authentication/RBAC dan tidak dihitung sebagai transaksi bisnis.

---

## Entity Relationship Diagram (ERD)

![ERD VISORA](docs/erd-visora.jpg)

---

## Pembagian Tugas Kelompok

| Anggota | NIM | Tanggung Jawab Utama |
| --- | --- | --- |
| **Zalfa Zahiya Nur Widianti (Ketua)** | `434251143` | M1 (Kategori Layanan), T1 (Backend + Frontend Pemesanan & `DB::transaction()`), Authentication, RBAC (Admin, User, Eksekutor), Seeder Akun, Koordinasi Kelompok |
| **Evelyn Indriany** | `434251116` | M2 (Paket Layanan), T1 (Frontend), T2 (Penugasan Pesanan), Layout Blade, Halaman Guest, Dashboard per Role |
| **Helga Dianova Ardhani** | `434251119` | M3 (CRUD Master Data Add-on Layanan), T3 (Penerimaan Pesanan oleh Eksekutor), Pengelolaan GitHub & PR, Penyusunan README, Koordinasi Testing |
| **Zanuba Zahidah Muazzaroh** | `434251144` | T4 (Pengerjaan Pesanan), T5 (Pengunggahan Hasil Pekerjaan), Koordinasi Database & ERD, Laporan Query Builder |

---

## Cara Instalasi (Lokal)

1. **Clone repository**
   ```bash
   git clone <url-repository-visora>
   cd visora
   ```

2. **Install dependency PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   - Untuk **MySQL** (menggunakan skema `visora.sql` atau migrasi Laravel):
     Sesuaikan `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE=visora`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`, lalu impor `visora.sql` atau jalankan:
     ```bash
     php artisan migrate
     ```
   - Untuk **SQLite** (pengembangan cepat):
     ```bash
     php artisan migrate
     ```

5. **Build aset frontend & jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Akun Seeder

Jalankan `php artisan db:seed` untuk membuat akun bawaan per role (dari `UserSeeder`):

| Role | Email | Password | Keterangan |
| --- | --- | --- | --- |
| **Admin** | `admin@visora.com` | `Admin12345` | Mengelola master data & penugasan pesanan (T2) |
| **User** | `user@visora.com` | `User12345` | Melakukan pemesanan paket layanan (T1) |
| **Eksekutor** | `eksekutor@visora.com` | `Eksekutor12345` | Menerima/menolak pesanan (T3), update progres (T4), unggah hasil (T5) |

---

## Menjalankan Pengujian (Testing)

Jalankan seluruh pengujian atau pengujian per fitur menggunakan PHPUnit / Artisan:

```bash
php artisan test
```

Atau jalankan pengujian fitur spesifik (contoh untuk M3 & T3):

```bash
php -d extension=pdo_sqlite vendor/phpunit/phpunit/phpunit tests/Feature/AddonLayananTest.php tests/Feature/PenerimaanPesananTest.php
```
