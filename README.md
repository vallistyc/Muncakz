# Open Trip Mendaki

Aplikasi web manajemen open trip pendakian gunung berbasis Laravel. Pengelola dapat mengelola gunung, trip, alat, booking, pembayaran, sewa alat, pembatalan, dan melihat laporan. Pendaki dapat menjelajah katalog, booking trip, mengunggah bukti pembayaran, dan menyewa alat pendakian.

Live: https://&lt;nama-service&gt;.onrender.com _(diisi setelah deploy — Fase 10)_

---

## Anggota dan Pembagian Peran

| Nama | NIM | Peran | Master / Transaksi | Bagian yang Dikerjakan |
|---|---|---|---|---|
| _(nama kamu)_ | _(NIM)_ | Mengerjakan seluruh bagian (individu) | M1 M2 M3, T1 sampai T5 | Semua lapisan: migration, model, controller, view, test, Docker, deploy |

---

## ERD

![ERD](docs/erd.png)

> ERD dibuat di [dbdiagram.io](https://dbdiagram.io) menggunakan DBML dari brief 10.2. Export PNG ke `docs/erd.png`.

---

## Matriks Hak Akses

| Halaman / Aksi | Guest | Pendaki | Pengelola |
|---|---|---|---|
| `/` Beranda | ✅ | ✅ | ✅ |
| `/trips` Katalog trip | ✅ | ✅ | ✅ |
| `/trips/{trip}` Detail trip | ✅ | ✅ | ✅ |
| `/gunung` Daftar gunung | ✅ | ✅ | ✅ |
| `/alat` Katalog alat | ✅ | ✅ | ✅ |
| `/login`, `/register` | ✅ | ✅ | ✅ |
| `/pendaki/dashboard` | ❌ → login | ✅ | ❌ 403 |
| `/pendaki/bookings` Booking saya | ❌ → login | ✅ | ❌ 403 |
| `/pendaki/rentals` Sewa saya | ❌ → login | ✅ | ❌ 403 |
| `/pengelola/dashboard` | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/mountains` CRUD gunung | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/trips` CRUD trip | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/gears` CRUD alat | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/bookings` Semua booking | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/payments` Verifikasi bayar | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/rentals` Kelola sewa | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/cancellations` Pembatalan | ❌ → login | ❌ 403 | ✅ |
| `/pengelola/reports` Laporan | ❌ → login | ❌ 403 | ✅ |

---

## Data Master dan Transaksi

### Master (M)

| Kode | Nama | Siapa Kelola |
|---|---|---|
| M1 | Gunung | Pengelola |
| M2 | Trip | Pengelola |
| M3 | Alat Pendakian | Pengelola |

### Transaksi (T)

| Kode | Nama | Aktor |
|---|---|---|
| T1 | Booking Trip | Pendaki membuat, Pengelola lihat |
| T2 | Pembayaran & Verifikasi | Pendaki upload, Pengelola verifikasi |
| T3 | Sewa Alat | Pendaki ajukan, Pengelola setujui/tolak |
| T4 | Pengembalian Alat | Pengelola catat |
| T5 | Pembatalan Booking | Pendaki ajukan, Pengelola proses |

---

## Instalasi Lokal

**Syarat:** PHP 8.3+, Composer, Node 20+, PostgreSQL 16

```bash
# 1. Clone repo
git clone <url-repo> open-trip
cd open-trip

# 2. Install dependencies
composer install
npm install

# 3. Konfigurasi env
cp .env.example .env
# Isi: DB_HOST, DB_PORT, DB_DATABASE=open_trip, DB_USERNAME, DB_PASSWORD
php artisan key:generate

# 4. Buat database lalu migrate
createdb open_trip   # atau lewat pgAdmin
php artisan migrate:fresh --seed

# 5. Link storage
php artisan storage:link

# 6. Build assets dan jalankan
npm run build
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000)

---

## Menjalankan dengan Docker

_(Diisi setelah Fase 8)_

```bash
docker compose up -d
```

---

## Akun Seeder

| Peran | Email | Password |
|---|---|---|
| Pengelola | pengelola@opentrip.test | password |
| Pendaki | pendaki@opentrip.test | password |
| Pendaki | pendaki2@opentrip.test | password |

---

## Menjalankan Test

```bash
# Butuh database open_trip_test (atau gunakan SQLite in-memory bawaan)
php artisan test

# Jalankan satu test saja
php artisan test --filter=BookingTest
```

---

## Screenshots

Screenshots tersimpan di `docs/screens/`. Ambil dari:
- Halaman katalog trip (`/trips`)
- Form booking (`/pendaki/bookings/create`)
- Antrean verifikasi pembayaran (`/pengelola/payments`)
- Laporan bulanan (`/pengelola/reports`)
