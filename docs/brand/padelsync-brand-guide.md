# PadelSync — panduan logo

Mark: **Sync Court**. Lapangan padel dari atas; bola di titik temu net adalah satu titik sync.

![Lockup PadelSync](../../public/images/brand/padelsync-lockup-horizontal.png)

## File

| File | Pakai untuk |
|---|---|
| `public/images/brand/padelsync-symbol.svg` | mark saja, latar terang |
| `padelsync-symbol-reversed.svg` | mark saja, latar navy/gelap |
| `padelsync-symbol-black.svg` | cetak 1 warna hitam |
| `padelsync-symbol-white.svg` | cetak 1 warna putih |
| `padelsync-symbol-blue.svg` | 1 warna royal blue |
| `padelsync-symbol-square.svg` | avatar/sosial, mark di tengah kanvas persegi |
| `padelsync-lockup-horizontal.svg` | lockup utama, latar terang |
| `padelsync-lockup-horizontal-reversed.svg` | lockup utama, latar navy/gelap |
| `padelsync-lockup-horizontal-{black,white,blue}.svg` | 1 warna |
| `padelsync-lockup-stacked.svg` / `-reversed.svg` | lockup vertikal (signage, kaos, kemasan) |
| `padelsync-wordmark.svg` | wordmark saja (sudah outline) |
| `padelsync-app-icon.svg` | app icon 256 |
| `padelsync-lockup-horizontal.png` / `-reversed.png` | presentasi, dokumen, sosial |
| `icons/` | favicon + icon set web/PWA + `site.webmanifest` + `head-snippet.html` |

Semua SVG sudah memakai path (tidak bergantung font). Wordmark = Figtree ExtraBold 800, di-outline.

## Warna

| Nama | Hex | Peran |
|---|---|---|
| Deep Court Navy | `#0A192F` | mark, teks, tile icon |
| Padel Royal Blue | `#0052CC` | "SYNC" pada lockup terang, aksi utama UI |
| Kinetic Volt Lime | `#C6FF00` | bola, "SYNC" pada lockup gelap, CTA |
| Crisp Alabaster | `#F8FAFC` | latar terang |
| Pure White | `#FFFFFF` | mark terbalik, teks di navy |

Lime hanya dipakai di atas navy atau sebagai isi bola. Jangan taruh teks lime di atas putih.

## Grid

Kanvas 256. Lapangan `x64 y22 w128 h212 r34`, stroke 24. Net di `y128`, bola `r32` di `(128,128)`. Jahitan bola = huruf S dari Sync, stroke 10.

## Varian

- **Terang:** navy + royal blue, bola navy berjahit volt.
- **Gelap:** putih + volt, bola volt solid (jahitan dihapus — jahitan navy di bola volt terbaca seperti tanda larangan).
- **1 warna:** pakai file black/white/blue. Jahitan menyatu dengan bola; itu memang disengaja.

## Ukuran minimum & ruang kosong

| Aset | Digital | Cetak |
|---|---|---|
| Symbol | 32 px | 10 mm |
| Lockup horizontal | 90 px lebar (navbar), 160 px untuk cetak/presentasi | 45 mm |
| Lockup stacked | 120 px lebar | 35 mm |

Ruang kosong minimum di sekeliling mark: 25% tinggi simbol (setara diameter bola). Di bawah 32 px, pakai `icons/`, bukan symbol.

## Pasang di web

1. Copy folder `public/images/brand/icons/` apa adanya.
2. Tambahkan snippet ini di `<head>`:

```html
<link rel="icon" href="/images/brand/icons/favicon.ico" sizes="any">
<link rel="icon" href="/images/brand/icons/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/images/brand/icons/apple-touch-icon.png">
<link rel="manifest" href="/images/brand/icons/site.webmanifest">
<meta name="theme-color" content="#0A192F">
```

Catatan: `public/favicon.ico` yang lama tidak diubah. Ganti hanya kalau sudah siap.

Navbar: pakai `padelsync-lockup-horizontal-reversed.svg` dengan tinggi 28–32 px, ganti teks `PadelSync` yang sekarang.

## Jangan

1. Jangan regangkan atau miringkan.
2. Jangan tambah outline, bayangan, gradien, atau efek 3D.
3. Jangan ubah bola jadi lime dengan jahitan navy.
4. Jangan susun ulang wordmark; pakai SVG yang sudah outline.
5. Jangan pakai lockup terang di atas navy atau foto gelap — pakai versi reversed.
6. Jangan taruh logo di atas foto ramai tanpa scrim/gelap.

## Catatan

- Font UI: Figtree + Instrument Serif (sudah dipakai aplikasi).
- Logo ini belum melalui pengecekan merek. Sebelum dipakai komersial, lakukan pencarian merek di DJKI dan reverse image search.

## Presentasi

Mockup dan slide final ada di [`docs/brand/presentation/`](presentation/).
