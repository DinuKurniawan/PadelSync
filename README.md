# PadelSync

Aplikasi klub padel berbasis Laravel + Inertia + Vue 3. Saat ini mencakup autentikasi (email/kata sandi dan Google OAuth), peran pengguna, serta area admin.

## Fitur

- Registrasi, login, logout, verifikasi email, lupa/reset kata sandi, konfirmasi kata sandi.
- Login dengan Google OAuth 2.0 (state anti-CSRF, verifikasi email Google, penautan akun berdasarkan email).
- Peran `admin` dan `customer` (`App\Enums\UserRole`).
- Area `/admin` hanya untuk admin, dijaga middleware `admin` (`EnsureUserIsAdmin`).
- Halaman berbahasa Indonesia dengan UI kustom (Tailwind).

## Stack

| Komponen | Versi |
|---|---|
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Inertia Laravel | ^2.0 |
| Vue | ^3.4 |
| Tailwind CSS | ^3.2 |
| Vite | ^8.0 |
| Database | SQLite (default) |
| PHPUnit | ^12.5 |

## Instalasi

```bash
composer run setup
```

Atau manual:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### Konfigurasi Google OAuth

Tambahkan ke `.env`:

```dotenv
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Redirect URI harus terdaftar di Google Cloud Console.

### Menjalankan

```bash
composer run dev
```

### Akun hasil seeding

```bash
php artisan db:seed
```

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@padsync.test` | `password` |
| Customer | `customer@padsync.test` | `password` |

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
| GET | `/dashboard` | `auth`, `verified` | Dashboard member |
| GET | `/admin` | `auth`, `verified`, `admin` | Dashboard admin |
| GET | `/auth/google` | `guest` | Mulai OAuth Google |
| GET | `/auth/google/callback` | `guest` | Callback OAuth Google |
| GET/POST | `/login`, `/register` | `guest` | Autentikasi email |
| GET/POST | `/forgot-password`, `/reset-password/{token}` | `guest` | Reset kata sandi |
| GET/PATCH/DELETE | `/profile` | `auth` | Profil pengguna |

## Pengujian

```bash
php artisan test --compact
```

Cakupan: `tests/Feature/GoogleAuthTest.php` (OAuth) dan `tests/Feature/AdminAccessTest.php` (otorisasi admin).
