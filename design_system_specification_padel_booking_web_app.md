# Design System Specification: Padel Club Booking Platform

Dokumen ini mendefinisikan standar visual (*Design Tokens*), palet warna lintas halaman (**Publik, Login, dan Dashboard**), serta hierarki tipografi untuk menjaga konsistensi antarmuka pengguna (UI) dan pengalaman pengguna (UX) di seluruh ekosistem aplikasi.

---

## 1. Filosofi Desain: "One Identity, Three Roles"
Aplikasi menggunakan **satu palet warna induk** namun menyesuaikan proporsi permukaan (*surface*) berdasarkan konteks dan psikologi pengguna di tiap area:
1. **Halaman Publik:** *High-Energy & Conversion-Driven* (kontras tinggi, dominan gelap/terang yang ekspresif dengan aksen neon).
2. **Halaman Login:** *Focused & Trustworthy* (minimalis, bersih, minim distraksi visual).
3. **Dashboard (Admin & Customer):** *High-Readability & Low-Eye-Strain* (dominan permukaan netral lembut dengan pemisahan tegas antara warna dekorasi dan warna status jadwal).

---

## 2. Color Palette Architecture

### A. Core Brand & Semantic Tokens (Global)
Warna inti yang menjadi identitas merek di seluruh platform:

| Token Name | Color Name | HEX Code | RGB | Usage |
| :--- | :--- | :--- | :--- | :--- |
| `--brand-navy` | Deep Court Navy | `#0A192F` | `rgb(10, 25, 47)` | Hero overlay, footer, teks di atas aksen terang |
| `--brand-slate` | Obsidian Slate | `#0F172A` | `rgb(15, 23, 42)` | Sidebar dashboard, judul utama, teks gelap |
| `--brand-primary` | Padel Royal Blue | `#0052CC` | `rgb(0, 82, 204)` | Tombol utama formal, tab aktif, ikon, grafik |
| `--brand-primary-hover` | Deep Royal Blue | `#003E99` | `rgb(0, 62, 153)` | Kondisi *hover* untuk `--brand-primary` |
| `--brand-accent` | Kinetic Volt Lime | `#C6FF00` | `rgb(198, 255, 0)` | Tombol CTA utama (*Book Now*), sorotan promo |
| `--brand-accent-hover` | Electric Lime | `#B2E600` | `rgb(178, 230, 0)` | Kondisi *hover* untuk `--brand-accent` |

---

### B. Skema 1: Halaman Publik (Landing Page & Booking Engine)
**Komposisi Visual:** 60% Neutral/Dark Canvas, 30% Brand Blue/Navy, 10% Volt Lime CTA.

| Element / Role | Token / Name | HEX Code | Notes & Accessibility |
| :--- | :--- | :--- | :--- |
| **Page Background (Light)** | Crisp Alabaster | `#F8FAFC` | Latar belakang seksi informasi & jadwal |
| **Hero / Dark Section** | Midnight Court | `#0B0D0E` | Latar belakang *Full-Bleed Hero* & tema *Dark Editorial* |
| **Card / Slot Surface** | Pure White | `#FFFFFF` | Kartu lapangan, paket harga (border `#E2E8F0`) |
| **Primary CTA Button** | Kinetic Volt Lime | `#C6FF00` | **Wajib** menggunakan teks `#0A192F` (Kontras WCAG AAA) |
| **Secondary CTA / Tab** | Padel Royal Blue | `#0052CC` | Teks `#FFFFFF` |
| **Primary Text (Light BG)** | Slate Ink | `#0F172A` | Judul dan harga sewa |
| **Muted Text** | Cool Slate | `#64748B` | Deskripsi fasilitas, syarat & ketentuan |

---

### C. Skema 2: Halaman Login & Registrasi
**Komposisi Visual:** 85% Netral Bersih, 15% Warna Merek Utama (menghindari penggunaan warna neon agar terkesan aman dan formal).

| Element / Role | Token / Name | HEX Code | Notes |
| :--- | :--- | :--- | :--- |
| **Screen Background** | Cool Mist Gray | `#F1F5F9` | Latar belakang luar *card* form |
| **Split-Screen Overlay** | Deep Court Navy | `#0A192F` | Overlay 85% opacity di atas foto lapangan (sisi kiri) |
| **Form Card Surface** | Pure White | `#FFFFFF` | Kontainer form autentikasi (`box-shadow: 0 4px 20px rgba(0,0,0,0.05)`) |
| **Input Border (Default)** | Soft Slate | `#CBD5E1` | Garis tepi kotak input teks/password |
| **Input Border (Focus)** | Padel Royal Blue | `#0052CC` | Garis tepi aktif saat pengguna mengetik |
| **Submit Button** | Padel Royal Blue | `#0052CC` | Teks `#FFFFFF` |
| **Text Link** | Royal Link Blue | `#2563EB` | Tautan *"Lupa Password"* dan *"Daftar Akun"* |

---

### D. Skema 3: Dashboard (Admin & Customer Portal)
**Komposisi Visual:** 90% Neutral Canvas, 5% Brand Primary, 5% Semantic Status Colors.

#### 1. Struktur Permukaan (Surfaces)
| Element / Role | Token / Name | HEX Code | Notes |
| :--- | :--- | :--- | :--- |
| **Sidebar Navigation** | Obsidian Slate | `#0F172A` | Navigasi kiri tetap gelap untuk kontras struktural |
| **Sidebar Active Item** | Padel Royal Blue | `#0052CC` | Sorotan menu aktif dengan teks `#FFFFFF` |
| **Workspace Background** | Neutral Canvas | `#F4F6F9` | Latar belakang area kerja utama agar nyaman di mata |
| **Widget / Table Surface** | Pure White | `#FFFFFF` | Kartu KPI, tabel transaksi, matriks kalender |
| **Divider / Table Border** | Subtle Gray | `#E2E8F0` | Garis pemisah baris tabel dan pembatas kartu |

#### 2. Semantic Status Colors (Matriks Jadwal & Transaksi)
Digunakan pada kalender *booking* lapangan agar status slot terbaca secara instan:

| Status | Background HEX | Text / Border HEX | Keterangan Status |
| :--- | :--- | :--- | :--- |
| **Available (Tersedia)** | `#DCFCE7` | `#166534` | Slot kosong, siap dipesan |
| **Pending / DP** | `#FEF3C7` | `#92400E` | Menunggu pelunasan / pembayaran *gateway* |
| **Booked / Confirmed** | `#DBEAFE` | `#1E40AF` | Terpesan penuh & lunas |
| **Cancelled / Issue** | `#FEE2E2` | `#991B1B` | Dibatalkan atau gagal bayar |
| **Maintenance / Closed** | `#F1F5F9` | `#64748B` | Lapangan ditutup sementara (teks dicoret) |

---

## 3. Typography System

Sistem tipografi memadukan karakter **Sporty & Bold** untuk judul pemasaran dengan **Geometric/Neo-Grotesque yang presisi** untuk keterbacaan angka jadwal, harga, dan tabel data.

### A. Font Families (Google Fonts)

1. **Display / Heading Font (Halaman Publik):** **`Plus Jakarta Sans`** atau **`Barlow Condensed`**
   * *Karakter:* Tegas, modern, dan energik. Sangat cocok untuk *headline* bertumpuk (*stacked uppercase*) di bagian *Hero Section*.
   * *Fallback:* `system-ui, -apple-system, sans-serif`
2. **UI & Body Font (Publik, Login, Dashboard):** **`Inter`** atau **`Plus Jakarta Sans`**
   * *Karakter:* Tingkat keterbacaan tinggi pada ukuran kecil (`12px–14px`), memiliki jarak antar huruf (*tracking*) yang seimbang untuk formulir dan tabel.
   * *Fallback:* `Segoe UI, Roboto, Helvetica, Arial, sans-serif`
3. **Monospace / Tabular Numbers (Jadwal, Harga & Kode Booking):** **`JetBrains Mono`** atau fitur CSS `font-variant-numeric: tabular-nums` pada `Inter`.
   * *Tujuan:* Memastikan deretan jam (`08:00 - 09:00`) dan nominal harga (`Rp 250.000`) sejajar lurus secara vertikal di dalam tabel.

---

### B. Type Scale & Hierarchy (Ukuran & Ketebalan Font)

#### 1. Skala Halaman Publik (Marketing & Landing Page)
| Role | Tag / Class | Font Family | Size (Desktop / Mobile) | Line Height | Font Weight | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Hero Display** | `H1 / .hero-title` | Plus Jakarta Sans | `64px` (4rem) / `40px` | `1.05` | `800` (ExtraBold) | `-0.03em` |
| **Section Title** | `H2 / .section-title` | Plus Jakarta Sans | `36px` (2.25rem) / `28px` | `1.20` | `700` (Bold) | `-0.02em` |
| **Card / Court Title** | `H3 / .card-title` | Plus Jakarta Sans | `22px` (1.375rem) / `20px` | `1.30` | `700` (Bold) | `-0.01em` |
| **Body Lead** | `.text-lead` | Inter | `18px` (1.125rem) / `16px` | `1.60` | `400` (Regular) | `0em` |
| **Body Default** | `p / .text-body` | Inter | `16px` (1rem) / `15px` | `1.60` | `400` (Regular) | `0em` |
| **Button / CTA** | `.btn-primary` | Plus Jakarta Sans | `15px` (0.9375rem) | `1.00` | `700` (Bold) | `0.02em` |

#### 2. Skala Halaman Login & Dashboard (App UI)
Ukuran font dibuat lebih ringkas (*compact*) untuk memaksimalkan kepadatan informasi pada layar kerja:

| Role | Tag / Class | Font Family | Size | Line Height | Font Weight | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Page Header** | `H1 / .page-title` | Plus Jakarta Sans | `24px` (1.5rem) | `1.25` | `700` (Bold) | `-0.02em` |
| **Widget / Card Header**| `H2 / .widget-title` | Plus Jakarta Sans | `16px` (1rem) | `1.40` | `600` (SemiBold) | `-0.01em` |
| **KPI Metric Value** | `.kpi-number` | Plus Jakarta Sans | `28px` (1.75rem) | `1.15` | `700` (Bold) | `-0.02em` |
| **Form Input & Body** | `.ui-text` | Inter | `14px` (0.875rem) | `1.50` | `400` (Regular) | `0em` |
| **Table Cell / Slot** | `.table-cell` | Inter | `13px` (0.8125rem) | `1.40` | `500` (Medium) | `0em` |
| **Table Header** | `th / .table-head` | Inter | `12px` (0.75rem) | `1.30` | `600` (SemiBold) | `0.04em` (Uppercase) |
| **Badge / Status Pill**| `.badge-status` | Inter | `11px` (0.6875rem) | `1.00` | `600` (SemiBold) | `0.03em` |

---

## 4. Layout & Component Guardrails

1. **Border Radius (Kelengkungan Sudut):**
   * **Halaman Publik:** `12px` hingga `16px` untuk *card* fasilitas dan foto lapangan (memberikan kesan modern & dinamis).
   * **Halaman Login & Dashboard:** `8px` untuk *card* dan *modal*, serta `6px` untuk tombol dan kotak *input* (memberikan kesan rapi dan fungsional).
2. **Aturan Kontras Volt Lime (`#C6FF00`):**
   * Dilarang menggunakan teks putih (`#FFFFFF`) di atas latar belakang `#C6FF00`. Wajib menggunakan `#0A192F` atau `#0F172A`.
   * Di dalam **Dashboard Admin**, warna `#C6FF00` dibatasi hanya untuk 1 tombol aksi primer per halaman (misalnya tombol `+ Walk-in Booking`).
3. **Tabular Figures:**
   * Semua kolom harga, jam mulai/selesai, dan statistik pendapatan di Dashboard wajib mengaktifkan properti CSS `font-variant-numeric: tabular-nums;`.

---

## 5. CSS Variables Implementation (`tokens.css`)

```css
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

:root {
  /* Typography */
  --font-display: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

  /* Core Brand Colors */
  --color-navy-900: #0A192F;
  --color-slate-900: #0F172A;
  --color-blue-600: #0052CC;
  --color-blue-700: #003E99;
  --color-volt-400: #C6FF00;
  --color-volt-500: #B2E600;

  /* Surfaces */
  --bg-public-light: #F8FAFC;
  --bg-public-dark: #0B0D0E;
  --bg-login: #F1F5F9;
  --bg-dashboard: #F4F6F9;
  --surface-white: #FFFFFF;
  --border-color: #E2E8F0;

  /* Text Colors */
  --text-primary: #0F172A;
  --text-secondary: #475569;
  --text-muted: #64748B;
  --text-inverse: #FFFFFF;

  /* Semantic Status (Booking Matrix) */
  --status-available-bg: #DCFCE7;
  --status-available-text: #166534;
  --status-pending-bg: #FEF3C7;
  --status-pending-text: #92400E;
  --status-booked-bg: #DBEAFE;
  --status-booked-text: #1E40AF;
  --status-cancelled-bg: #FEE2E2;
  --status-cancelled-text: #991B1B;
  --status-closed-bg: #F1F5F9;
  --status-closed-text: #64748B;

  /* Radii */
  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 16px;
  --radius-full: 9999px;
}

/* Utility for tabular numbers in schedules & pricing */
.tabular-nums {
  font-variant-numeric: tabular-nums;
}
```