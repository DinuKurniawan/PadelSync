<div align="center">

# PadelSync

**Manajemen klub padel — booking lapangan, member, dan admin dalam satu dasbor.**

[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Inertia](https://img.shields.io/badge/Inertia.js-2.x-9553E9)](https://inertiajs.com/)
[![Vue](https://img.shields.io/badge/Vue-3.x-4FC08D?logo=vue.js&logoColor=white)](https://vuejs.org/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)

</div>

---

Aplikasi klub padel berbasis **Laravel + Inertia + Vue 3**, dengan autentikasi email/kata sandi maupun Google OAuth, pembagian peran `admin` dan `customer`, halaman publik (beranda, fasilitas, detail lapangan), serta dua dasbor terpisah yang memakai design system kustom (palet biru–hijau, tipografi Instrument Serif + Figtree, grafik SVG tanpa dependensi tambahan).

## Fitur

| Area | Fitur |
|---|---|
| Autentikasi | Registrasi, login, logout, verifikasi email, lupa/reset kata sandi, konfirmasi kata sandi |
| Google OAuth | Login Google 2.0 dengan state anti-CSRF, verifikasi email, penautan akun via email |
| Peran | `admin` dan `customer` (`App\Enums\UserRole`) |
| Halaman publik | Beranda, daftar fasilitas, dan detail enam lapangan (`Court A`–`Court F`) dengan galeri serta spesifikasi |
| Dasbor admin | Statistik booking, pendapatan, okupansi lapangan, komposisi member (data contoh) |
| Dasbor member | Sesi mendatang, jam bermain, pengeluaran, rasio menang, tren performa (data contoh) |
| UI | Tailwind kustom, navbar/footer publik, sidebar gelap, komponen dasbor bersama (`StatCard`, `TrendChart`, `DonutChart`, `Sparkline`, `Panel`, `Avatar`), bahasa Indonesia |

## Stack

| Komponen | Versi |
|---|---|
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Inertia Laravel | ^2.0 |
| Vue | ^3.4 |
| Tailwind CSS | ^3.2 |
| Vite | ^8.0 |
| Ziggy | ^2.7 |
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
npm install
npm run build
```

Buka `http://localhost:8000`.

### Akun hasil seeding

```bash
php artisan db:seed
```

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@padsync.test` | `password` |
| Customer | `customer@padsync.test` | `password` |

### Konfigurasi Google OAuth

Tambahkan ke `.env`:

```dotenv
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Redirect URI harus terdaftar di Google Cloud Console.

## Struktur Halaman

| Halaman | Komponen | Akses |
|---|---|---|
| Landing | `Pages/Public/Welcome.vue` | Publik |
| Fasilitas | `Pages/Public/Facilities.vue` | Publik |
| Detail lapangan | `Pages/Public/CourtDetail.vue` | Publik |
| Dasbor member | `Pages/User/Dashboard.vue` | `auth`, `verified` |
| Dasbor admin | `Pages/Admin/Dashboard.vue` | `auth`, `verified`, `admin` |
| Profil | `Pages/Profile/Edit.vue` | `auth` |

Layout terautentikasi ada di `Layouts/AuthenticatedLayout.vue`; komponen dasbor di `resources/js/Components/`, navbar/footer publik di `PublicNavbar.vue` dan `PublicFooter.vue`, data fasilitas di `resources/js/data/facilities.js`. Tema warna (`brand` biru, `accent` hijau, `canvas`, `status`) didefinisikan di `tailwind.config.js`; palet terdokumentasi di `docs/color-pallete/`.

## ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string google_id UK "nullable"
        string role "admin | customer, indexed"
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at "nullable"
    }

    SESSIONS {
        string id PK
        bigint user_id FK "nullable, indexed"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        integer last_activity "indexed"
    }

    USERS ||--o{ SESSIONS : "memiliki sesi"
    USERS ||--o| PASSWORD_RESET_TOKENS : "meminta reset (via email)"
```

Tabel infrastruktur framework (bukan domain): `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.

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

    D --> D1{Kredensial valid?}
    D1 -- Tidak --> D2[Tampilkan error] --> D
    D1 -- Ya --> G

    E --> E1[Redirect ke Google + state]
    E1 --> E2[Callback: tukar code jadi token]
    E2 --> E3{State valid dan email terverifikasi?}
    E3 -- Tidak --> E4[Redirect login + pesan error] --> D
    E3 -- Ya --> E5{google_id atau email cocok?}
    E5 -- Akun baru --> E6[Buat user, role customer]
    E5 -- Akun lama --> E7[Tautkan google_id]
    E6 --> G
    E7 --> G

    G --> H{Role user}
    H -- admin --> I[/admin - Dashboard admin/]
    H -- customer --> J[/dashboard - Dashboard member/]

    D -. lupa kata sandi .-> K[Kirim tautan reset]
    K --> L[Form reset dengan token]
    L --> D
```

## Skema Rute

| Method | URI | Middleware | Keterangan |
|---|---|---|---|
| GET | `/` | guest | Landing page |
| GET | `/fasilitas` | guest | Daftar fasilitas klub |
| GET | `/lapangan/{court}` | guest | Detail lapangan (`court-a`–`court-f`) |
| GET | `/dashboard` | `auth`, `verified` | Dasbor member |
| GET | `/admin` | `auth`, `verified`, `admin` | Dasbor admin |
| GET | `/auth/google` | `guest` | Mulai OAuth Google |
| GET | `/auth/google/callback` | `guest` | Callback OAuth Google |
| GET/POST | `/login`, `/register` | `guest` | Autentikasi email |
| GET/POST | `/forgot-password`, `/reset-password/{token}` | `guest` | Reset kata sandi |
| GET/PATCH/DELETE | `/profile` | `auth` | Profil pengguna |

## Pengujian

```bash
php artisan test --compact
```

Cakupan: `tests/Feature/GoogleAuthTest.php` (OAuth), `tests/Feature/AdminAccessTest.php` (otorisasi admin), `tests/Feature/FacilitiesPageTest.php` (halaman fasilitas), dan `tests/Feature/CourtDetailPageTest.php` (detail lapangan + 404 slug tak dikenal).

## Format Kode

```bash
vendor/bin/pint --dirty --format agent
```

---

<div align="center">
<sub>Dibangun dengan Laravel, Inertia, Vue 3, dan Tailwind CSS.</sub>
</div>
