# Open Trip Mendaki

Prototype aplikasi web Laravel untuk mengelola trip pendakian, booking peserta, pembayaran, penyewaan alat, pengembalian, dan pembatalan. Project ini dibuat untuk demonstrasi/UAS; akun dan transaksi seeder adalah data palsu, bukan layanan pemesanan atau pembayaran sungguhan.

**Status:** Fase 1-8 sudah dibangun dan diuji lokal (Docker health, migrasi, seeder, dan test suite). Finalisasi GitHub Fase 9 masih berlangsung.

## Pembagian kontribusi

| Nama | NIM | Peran | Master / Transaksi | Bagian yang dikerjakan |
|---|---|---|---|---|
| Ivaldhio Hadi Setyasa | 434251121 | Ketua | M1, T1 | Repository, autentikasi, RBAC, seeder akun |
| Muhammad Rayhan Argenza | 434251129 | Anggota | M2, T2 | Layout Blade, halaman Guest, dashboard |
| Rivaldy Excel Putra Aditya | 434251140 | Anggota | M3, T3 | Pengujian, README, ERD, Docker (opsional) |
| Davientyo Arifius Putra | 434251115 | Anggota | T4, T5 | Laporan Query Builder, review pull request |

Sesuaikan format kontribusi dengan ketentuan dosen sebelum pengumpulan.

## ERD

![Diagram ERD Open Trip Mendaki](docs/erd.png)

Sumber diagram: [docs/erd.mmd](docs/erd.mmd) (Mermaid) dan [docs/erd.dbml](docs/erd.dbml) (DBML).

## Tangkapan layar

- [Katalog trip](docs/screens/trips-catalog.png)
- [Dashboard Pendaki](docs/screens/pendaki-dashboard.png)
- [Form booking](docs/screens/booking-form.png)
- [Dashboard Pengelola](docs/screens/pengelola-dashboard.png)
- [Antrean verifikasi pembayaran](docs/screens/payment-verification.png)
- [Laporan](docs/screens/reports.png)

## Hak akses

| Fitur | Guest | Pendaki | Pengelola |
|---|---:|---:|---:|
| Katalog trip, gunung, dan alat | Lihat | Lihat | Lihat |
| Booking dan pembayaran | - | Booking milik sendiri | Verifikasi |
| Penyewaan dan pengembalian alat | - | Ajukan/sewa milik sendiri | Setujui, tolak, catat kembali |
| Pembatalan | - | Ajukan pembatalan booking sendiri | Setujui atau tolak |
| Data master (gunung, trip, alat) | - | - | CRUD |
| Dashboard dan laporan | - | Dashboard sendiri | Dashboard dan rekap |

## Fitur utama

- **M1 Gunung**, **M2 Trip**, dan **M3 Alat**: CRUD terproteksi peran, pencarian/filter, serta proteksi penghapusan data yang sudah dipakai.
- **T1 Booking**: data booking dan peserta dibuat dalam transaksi; kapasitas trip dikunci dan diperbarui bersama.
- **T2 Pembayaran**: unggah bukti pembayaran, antrean verifikasi, dan perubahan status booking setelah keputusan pengelola.
- **T3 Sewa alat**: stok baru berkurang setelah pengelola menyetujui; permohonan ditolak jika stok tidak mencukupi.
- **T4 Pengembalian**: stok kembali setelah dicatat; sistem menghitung keterlambatan dan total denda.
- **T5 Pembatalan**: refund dihitung dari pembayaran diterima dan jarak hari keberangkatan; kuota dilepas saat disetujui.
- Dashboard ringkas dan laporan Query Builder: pendapatan per gunung, okupansi trip, serta alat terlaris.

## Teknologi

- PHP 8.3+ untuk runtime; PHP 8.4+ untuk dependency development lokal dan pengujian
- Laravel 13, Composer
- PostgreSQL 16 (constraint migration dan test menggunakan PostgreSQL)
- Node.js 20+, npm, Vite, Tailwind CSS, Alpine.js

## Instalasi lokal

1. Siapkan PostgreSQL dan buat database `open_trip` serta `open_trip_test`.
2. Salin `.env.example` menjadi `.env`, lalu isi koneksi PostgreSQL lokal pada `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. Jalankan:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm install
   npm run build
   php artisan serve
   ```

4. Buka `http://127.0.0.1:8000`.

> `php artisan migrate:fresh --seed` menghapus tabel aplikasi sebelum membuat ulang skema dan data demo. Gunakan hanya pada database lokal yang memang disiapkan untuk project ini.

## Menjalankan dengan Docker

Alternatif ini menjalankan Laravel, Nginx, PHP-FPM, dan PostgreSQL 16 melalui Docker Compose.

1. Salin template konfigurasi dan buat application key:

   ```powershell
   Copy-Item .env.docker.example .env.docker
   php artisan key:generate --show
   ```

   Salin nilai `base64:...` yang ditampilkan ke `APP_KEY` di `.env.docker`. File `.env.docker` diabaikan Git; jangan commit atau membagikan file ini.

2. Build dan jalankan stack:

   ```powershell
   docker compose up --build -d
   docker compose logs -f app
   ```

   Container menjalankan migrasi dan seeder demo saat startup. Setelah log menunjukkan server siap, buka `http://localhost:8080`.

3. Untuk menghentikan stack:

   ```powershell
   docker compose down
   ```

   Perintah tersebut mempertahankan data database. `docker compose down -v` juga menghapus volume database dan seluruh datanya.

`DB_PASSWORD` bawaan pada template hanya untuk demo lokal (`local-dev-only`); ganti kredensial sebelum membuka layanan ke jaringan.

### Pemecahan masalah Docker

- **Entrypoint tidak ditemukan:** pastikan `docker/entrypoint.sh` berakhiran LF, lalu jalankan `docker compose build --no-cache`.
- **Halaman tanpa CSS:** cek keberhasilan build dan keberadaan `public/build/manifest.json` dengan `docker compose exec app ls public/build`.
- **419 saat login lokal:** pastikan `SESSION_SECURE_COOKIE=false` pada `.env.docker`.
- **`could not find driver`:** pastikan image dibangun dengan ekstensi `pdo_pgsql`.
- **Bukti pembayaran 404:** entrypoint membuat symbolic link storage; periksa log startup dan `php artisan storage:link`.

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Pengelola | `pengelola@opentrip.test` | `password` |
| Pendaki | `pendaki@opentrip.test` | `password` |
| Pendaki | `pendaki2@opentrip.test` | `password` |

Data transaksi memakai bukti pembayaran ilustrasi; jangan gunakan kredensial atau data pembayaran sungguhan.

## Menjalankan test

Test fitur memakai PostgreSQL database terpisah bernama `open_trip_test`. Pastikan database dan nilai koneksi pada `.env` dapat diakses, lalu jalankan:

```powershell
php artisan test
vendor/bin/pint --test
npm run build
```

GitHub Actions menjalankan formatting, test, dan build asset menggunakan PostgreSQL 16.
