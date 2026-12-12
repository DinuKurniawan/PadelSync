<div align="center">

# PadelSync

**Manajemen klub padel — booking, membership, akademi, turnamen, dan operasional klub dalam satu aplikasi.**

[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Inertia](https://img.shields.io/badge/Inertia.js-2.x-9553E9)](https://inertiajs.com/)
[![Vue](https://img.shields.io/badge/Vue-3.x-4FC08D?logo=vue.js&logoColor=white)](https://vuejs.org/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)

</div>

---

Aplikasi klub padel berbasis **Laravel + Inertia + Vue 3** dengan autentikasi email/kata sandi maupun Google OAuth, tiga peran (`admin`, `front-desk`, `customer`), halaman publik (beranda, fasilitas, harga, akademi, tentang, event, detail lapangan), dasbor member, serta konsol admin untuk lapangan, pelanggan, akademi, turnamen, CMS, dan pengaturan klub. Seluruh UI memakai design system kustom: palet biru–hijau, tipografi Inter, Plus Jakarta Sans, Instrument Serif, dan JetBrains Mono, grafik SVG, serta aset brand PadelSync.

## Fitur

| Area | Fitur |
|---|---|
| Autentikasi | Registrasi, login, logout, verifikasi email, lupa/reset kata sandi (respons anti-enumerasi, token 30 menit), konfirmasi kata sandi, pencabutan sesi saat ganti/reset sandi |
| Google OAuth | Login Google 2.0 dengan state anti-CSRF, cek status aktif, proteksi pre-account takeover pada akun belum terverifikasi |
| Keamanan & akses | Peran `admin` (owner), `front-desk`, `customer`; middleware `admin`, `owner`, dan `EnsureUserIsActive` (auto-logout akun nonaktif); rate limit auth & login per akun/IP |
| Halaman publik | Beranda, fasilitas, harga lapangan & add-on, akademi, tentang/FAQ, event, detail enam lapangan |
| CMS | Konten hero, banner, fasilitas, aturan klub, dan FAQ yang dapat diedit dari admin |
| Dasbor member | Tiket booking berikutnya dengan QR, hitung mundur, saldo jam, aksi cepat |
| Booking saya | Jadwal aktif, pembayaran tertunda, reschedule, pembatalan, riwayat (**UI demo**) |
| Membership | Paket langganan/kredit, status & masa aktif, saldo jam, riwayat transaksi, voucher, top-up |
| Match & turnamen | Level pemain, open play/turnamen terdaftar, riwayat pertandingan dan rasio menang |
| Profil | Foto, nomor WhatsApp, tangan dominan, ganti kata sandi, kelola sesi/perangkat, hapus akun |
| Lapangan & tarif | CRUD lapangan, upload foto, tarif off-peak/peak/weekend, override tarif per jam, status perawatan |
| Add-on | CRUD sewa/beli, stok, aktif/nonaktif |
| Pelanggan | Direktori & pencarian, level, suspend, top-up saldo, paket membership, kode promo |
| Akademi | CRUD pelatih, kelas/open play (Americano, Mexicano), kuota pemain, status sesi |
| Turnamen | CRUD turnamen, pendaftaran + waitlist, bracket, input skor dan pemenang |
| Operasional | Jam operasional mingguan, hari libur, akun staf front desk dengan pembatasan akses |
| Jadwal admin | Matriks booking harian/7 hari, walk-in, check-in tiket, reschedule (**UI demo**) |
| Keuangan | Ringkasan pendapatan dan laporan (**UI demo**) |
| UI | Tailwind kustom, sidebar gelap, komponen bersama (`StatCard`, `TrendChart`, `DonutChart`, `Sparkline`, `Panel`, `Avatar`), bahasa Indonesia |

## Stack

| Komponen | Versi |
|---|---|
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Inertia Laravel | ^2.0 |
| Vue | ^3.4 |
| Tailwind CSS | ^3.2 |
| Vite | ^8.0 |
| Ziggy | ^2.0 |
| Database | SQLite (default) |
| PHPUnit | ^12.5 |

## Mulai Cepat

```bash
composer run setup
composer run dev
```

`setup` memasang dependensi, menyalin `.env`, membuat key, menjalankan migrasi, dan build aset. Atau manual:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
```

Buka `http://localhost:8000`.

### Akun hasil seeding

```bash
php artisan db:seed
```

| Peran | Email | Kata sandi | Akses |
|---|---|---|---|
| Admin / Owner | `admin@padsync.test` | `password` | Seluruh konsol admin |
| Customer | `customer@padsync.test` | `password` | Dasbor, booking, membership, match |

Akun **front desk** dibuat dari `Admin → Pengaturan & akses`; akun ini hanya dapat membuka jadwal booking dan diarahkan ke `/admin/bookings` saat login.

### Konfigurasi Google OAuth

Tambahkan ke `.env`:

```dotenv
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Redirect URI harus terdaftar di Google Cloud Console.

## Struktur Halaman

| Halaman | Komponen | Akses | Sumber data |
|---|---|---|---|
| Landing | `Pages/Public/Welcome.vue` | Publik | CMS + preview slot statis |
| Fasilitas | `Pages/Public/Facilities.vue` | Publik | CMS |
| Harga & membership | `Pages/Public/Pricing.vue` | Publik | Tabel `courts`, `add_ons`; paket membership statis |
| Akademi | `Pages/Public/Academy.vue` | Publik | Tabel `coaches`, `academy_sessions` |
| Tentang & FAQ | `Pages/Public/About.vue` | Publik | CMS |
| Event | `Pages/Public/Events.vue` | Publik | Konten statis |
| Detail lapangan | `Pages/Public/CourtDetail.vue` | Publik | Tabel `courts`, `court_rates` |
| Dasbor member | `Pages/User/Dashboard.vue` | `auth`, `verified` | Tabel `bookings`, `users` |
| Booking saya | `Pages/User/Bookings.vue` | `auth`, `verified` | UI demo |
| Membership & saldo | `Pages/User/Membership.vue` | `auth`, `verified` | Tabel `membership_plans`, `promos`, `wallet_transactions` |
| Match & turnamen | `Pages/User/Matches.vue` | `auth`, `verified` | Tabel `academy_sessions`, `tournaments`, bracket |
| Profil | `Pages/Profile/Edit.vue` | `auth` | Tabel `users`, `sessions` |
| Dasbor admin | `Pages/Admin/Dashboard.vue` | `admin` | UI demo |
| Booking & jadwal | `Pages/Admin/Bookings.vue` | `admin` | UI demo |
| Lapangan & tarif | `Pages/Admin/Courts/Index.vue` | `owner` | Tabel `courts`, `court_rates`, `add_ons` |
| Pelanggan & member | `Pages/Admin/Customers.vue` | `owner` | Tabel `users`, `membership_plans`, `promos`, `wallet_transactions` |
| Akademi & event | `Pages/Admin/Academy.vue` | `owner` | Tabel `coaches`, `academy_sessions`, `tournaments` |
| Konten website | `Pages/Admin/Cms.vue` | `owner` | Tabel `site_contents` |
| Pengaturan & akses | `Pages/Admin/Settings.vue` | `owner` | Tabel `operating_hours`, `holidays`, `users` |
| Keuangan | `Pages/Admin/Finance.vue` | `owner` | UI demo |

Layout terautentikasi ada di `Layouts/AuthenticatedLayout.vue`; navbar/footer publik di `PublicNavbar.vue` dan `PublicFooter.vue`. Tema warna (`brand`, `accent`, `canvas`, `status`), tipografi (`Inter`, `Plus Jakarta Sans`, `Instrument Serif`, `JetBrains Mono`), dan skala tipografi UI didefinisikan di `tailwind.config.js` serta `resources/css/app.css`.

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string phone "nullable"
        string photo_path "nullable"
        string dominant_hand "nullable"
        string google_id UK "nullable"
        string role "admin | front-desk | customer"
        string level "beginner | bronze | silver | gold"
        boolean is_active
        bigint membership_plan_id FK "nullable"
        timestamp membership_expires_at "nullable"
        decimal wallet_balance "saldo jam"
        timestamp email_verified_at "nullable"
        string password
        timestamp created_at
        timestamp updated_at
    }

    MEMBERSHIP_PLANS {
        bigint id PK
        string name
        string type "subscription | credit"
        unsignedInteger price
        unsignedSmallInteger duration_days "nullable"
        decimal credit_hours "nullable"
        unsignedTinyInteger discount_percent
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    COURTS {
        bigint id PK
        string name
        string slug UK
        string type "indoor | semi-outdoor | outdoor"
        string status "available | maintenance"
        string image "nullable"
        text description "nullable"
        unsignedInteger price_offpeak
        unsignedInteger price_peak
        unsignedInteger price_weekend
        unsignedSmallInteger sort_order
        timestamp created_at
        timestamp updated_at
    }

    COURT_RATES {
        bigint id PK
        bigint court_id FK
        string day_type "weekday | weekend"
        time start_time
        time end_time
        unsignedInteger price
        timestamp created_at
        timestamp updated_at
    }

    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint court_id FK
        string code UK
        string status "pending | booked | checked-in | cancelled"
        dateTime starts_at
        dateTime ends_at
        timestamp created_at
        timestamp updated_at
    }

    ADD_ONS {
        bigint id PK
        string name
        string category "rental | purchase"
        unsignedInteger price
        string unit
        unsignedInteger stock
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    COACHES {
        bigint id PK
        string name
        string email "nullable"
        string phone "nullable"
        string specialty "nullable"
        unsignedInteger rate_per_session
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    ACADEMY_SESSIONS {
        bigint id PK
        bigint coach_id FK "nullable"
        string title
        string type "class | americano | mexicano"
        dateTime starts_at
        dateTime ends_at "nullable"
        unsignedSmallInteger max_participants
        unsignedInteger price
        string status "scheduled | completed | cancelled"
        timestamp created_at
        timestamp updated_at
    }

    ACADEMY_SESSION_USER {
        bigint id PK
        bigint academy_session_id FK
        bigint user_id FK
        timestamp created_at
        timestamp updated_at
    }

    TOURNAMENTS {
        bigint id PK
        string name
        string level "beginner | intermediate | advanced | open"
        dateTime starts_at
        unsignedInteger entry_fee
        unsignedSmallInteger max_participants
        string status "draft | open | ongoing | completed"
        json bracket "nullable"
        timestamp created_at
        timestamp updated_at
    }

    TOURNAMENT_REGISTRATIONS {
        bigint id PK
        bigint tournament_id FK
        bigint user_id FK
        string status "pending | confirmed | waitlisted | cancelled"
        timestamp created_at
        timestamp updated_at
    }

    PROMOS {
        bigint id PK
        string name
        string code UK
        string discount_type "percentage | fixed"
        unsignedInteger value
        timestamp starts_at "nullable"
        timestamp ends_at "nullable"
        unsignedInteger max_uses "nullable"
        unsignedInteger used_count
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    WALLET_TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        decimal amount "jam"
        string description
        timestamp created_at
        timestamp updated_at
    }

    SITE_CONTENTS {
        bigint id PK
        string key UK
        json value
        timestamp created_at
        timestamp updated_at
    }

    OPERATING_HOURS {
        bigint id PK
        unsignedTinyInteger day UK "1-7"
        boolean is_closed
        time opens_at "nullable"
        time closes_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    HOLIDAYS {
        bigint id PK
        date date UK
        string name
        timestamp created_at
        timestamp updated_at
    }

    SESSIONS {
        string id PK
        bigint user_id FK "nullable"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        integer last_activity
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at "nullable"
    }

    MEMBERSHIP_PLANS ||--o{ USERS : "dipakai pelanggan"
    COURTS ||--o{ COURT_RATES : "tarif per jam"
    COURTS ||--o{ BOOKINGS : "dipesan"
    USERS ||--o{ BOOKINGS : "memesan"
    COACHES ||--o{ ACADEMY_SESSIONS : "melatih"
    ACADEMY_SESSIONS ||--o{ ACADEMY_SESSION_USER : "peserta"
    USERS ||--o{ ACADEMY_SESSION_USER : "mengikuti"
    TOURNAMENTS ||--o{ TOURNAMENT_REGISTRATIONS : "pendaftaran"
    USERS ||--o{ TOURNAMENT_REGISTRATIONS : "mendaftar"
    USERS ||--o{ WALLET_TRANSACTIONS : "transaksi saldo"
    USERS ||--o{ SESSIONS : "login aktif"
    USERS ||--o| PASSWORD_RESET_TOKENS : "reset via email"
```

Tabel infrastruktur framework (bukan domain): `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. `PROMOS`, `SITE_CONTENTS`, `OPERATING_HOURS`, `HOLIDAYS`, dan `ADD_ONS` berdiri sendiri tanpa relasi langsung.

## Alur Autentikasi

```mermaid
flowchart TD
    A[Pengunjung] --> B{Punya akun?}
    B -- Belum --> C[Registrasi email]
    B -- Sudah --> D[Login email + kata sandi]
    B -- Sudah --> E[Lanjut dengan Google]

    C --> C1[Kirim email verifikasi]
    C1 --> F[Verifikasi email]
    F --> G[Login]

    D --> D1{Kredensial valid & akun aktif?}
    D1 -- Tidak --> D2[Tampilkan error] --> D
    D1 -- Ya --> G

    E --> E1[Redirect ke Google + state]
    E1 --> E2[Callback: tukar code jadi token]
    E2 --> E3{State valid, email terverifikasi & aktif?}
    E3 -- Tidak --> E4[Redirect login + pesan error] --> D
    E3 -- Ya --> E5{google_id atau email terverifikasi cocok?}
    E5 -- Akun baru --> E6[Buat user, role customer]
    E5 -- Akun lama --> E7[Tautkan google_id]
    E5 -- Lokal belum verifikasi --> E4
    E6 --> G
    E7 --> G

    G --> H{Role user}
    H -- admin --> I[/admin - Dasbor admin/]
    H -- front-desk --> J[/admin/bookings - Jadwal/]
    H -- customer --> K[/dashboard - Dasbor member/]

    D -. lupa kata sandi .-> L[Kirim tautan reset]
    L --> M[Form reset dengan token]
    M --> D
```

## Skema Rute

### Publik & autentikasi

| Method | URI | Middleware | Keterangan |
|---|---|---|---|
| GET | `/` | — | Landing page |
| GET | `/fasilitas` | — | Fasilitas klub |
| GET | `/lapangan/{court:slug}` | — | Detail lapangan |
| GET | `/harga` | — | Tarif lapangan, add-on, membership |
| GET | `/akademi` | — | Pelatih dan sesi akademi |
| GET | `/tentang` | — | Tentang klub, aturan, FAQ |
| GET | `/event` | — | Turnamen dan komunitas |
| GET | `/auth/google`, `/auth/google/callback` | `guest`, `throttle:20,1` | OAuth Google |
| GET/POST | `/login`, `/register` | `guest` (`POST /register`: `throttle:6,1`) | Autentikasi email |
| GET/POST | `/forgot-password`, `/reset-password/{token}`, `/reset-password` | `guest` (`POST`: `throttle:5,1`) | Reset kata sandi |
| GET/POST | `/verify-email`, `/verify-email/{id}/{hash}`, `/email/verification-notification` | `auth` | Verifikasi & kirim ulang email |
| GET/POST | `/confirm-password`, `POST /logout` | `auth` | Konfirmasi sandi & logout |

### Member

| Method | URI | Middleware | Keterangan |
|---|---|---|---|
| GET | `/dashboard` | `auth`, `verified` | Dasbor member |
| GET | `/bookings` | `auth`, `verified` | Booking saya (UI demo) |
| GET | `/membership` | `auth`, `verified` | Membership, saldo, voucher |
| GET | `/matches` | `auth`, `verified` | Match, open play, turnamen |
| GET/PATCH/DELETE | `/profile` | `auth` | Profil, foto, sesi, hapus akun |
| PUT | `/password` | `auth` | Ganti kata sandi |
| DELETE | `/profile/sessions`, `/profile/sessions/{sessionId}` | `auth` | Keluarkan perangkat |

### Admin

| Method | URI | Middleware | Keterangan |
|---|---|---|---|
| GET | `/admin` | `auth`, `verified`, `admin` | Dasbor admin; front desk dialihkan ke `/admin/bookings` |
| GET | `/admin/bookings` | `auth`, `verified`, `admin` | Jadwal booking (UI demo) |
| GET/POST/PUT/PATCH/DELETE | `/admin/courts`, `/admin/courts/{court}`, `/admin/courts/{court}/status` | `admin`, `owner` | Lapangan dan tarif |
| GET/POST/PUT/PATCH/DELETE | `/admin/add-ons`, `/admin/add-ons/{addOn}` | `admin`, `owner` | Add-on |
| GET/PUT | `/admin/cms`, `/admin/cms/{section}` | `admin`, `owner` | CMS hero/banner/fasilitas/aturan/FAQ |
| GET/POST/PATCH | `/admin/customers` (termasuk `plans`, `promos`, `top-up`, `membership`, `level`, `status`) | `admin`, `owner` | Pelanggan dan membership |
| GET/POST/PATCH/DELETE | `/admin/academy`, `/admin/coaches`, `/admin/academy-sessions`, `/admin/tournaments` | `admin`, `owner` | Akademi dan turnamen |
| GET | `/admin/finance` | `admin`, `owner` | Keuangan (UI demo) |
| GET/PUT/POST/DELETE | `/admin/settings`, `/admin/settings/hours`, `/admin/settings/holidays`, `/admin/settings/staff` | `admin`, `owner` | Operasional dan akses staf |

Middleware global `EnsureUserIsActive` otomatis mengeluarkan pengguna yang dinonaktifkan. Middleware `admin` mengizinkan `admin` dan `front-desk`; middleware `owner` hanya mengizinkan `admin`.

## Status Implementasi

| Status | Modul |
|---|---|
| Data tersimpan di database | Autentikasi/OAuth, lapangan & tarif, add-on, pelanggan, membership & promo, saldo jam, akademi & pelatih, sesi & peserta, turnamen & bracket, CMS, jam operasional, hari libur, staf, profil |
| UI demo (data statis di Vue) | Dasbor admin, booking & jadwal admin, booking saya, keuangan, preview slot di landing, halaman event |

Modul demo sudah memuat alur interaksi lengkap di sisi klien (filter hari, check-in tiket, reschedule, pembayaran, dsb.) dan siap dihubungkan ke controller serta tabel `bookings`.

## Pengujian

```bash
php artisan test --compact
```

Cakupan utama: autentikasi Google, otorisasi peran, dasbor member, membership, match, profil dan sesi perangkat, lapangan/tarif/add-on, pelanggan dan promo, akademi dan turnamen (kuota, waitlist, bracket, skor), CMS, jam operasional, hari libur, serta staf.

## Format Kode

```bash
vendor/bin/pint --dirty --format agent
```

## Aset Brand & Dokumentasi

| Lokasi | Isi |
|---|---|
| `design_system_specification_padel_booking_web_app.md` | Spesifikasi design system, tipografi, komponen, dan token UI |
| `docs/brand/padelsync-brand-guide.md` | Panduan logo, warna, grid, varian, ukuran minimum |
| `public/images/brand/` | Symbol, lockup, wordmark, app icon, favicon/PWA set |
| `docs/color-pallete/` | Palet halaman publik dan autentikasi |
| `resources/js/data/site-content.js` | Nilai default konten CMS |
| `resources/js/data/facilities.js` | Data fasilitas statis |
| `resources/js/data/events.js` | Data open play, turnamen, dan leaderboard statis |

---

<div align="center">
<sub>Dibangun dengan Laravel, Inertia, Vue 3, dan Tailwind CSS.</sub>
</div>
