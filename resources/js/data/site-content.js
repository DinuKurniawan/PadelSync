import { facilities } from './facilities';

// Defaults for CMS-managed sections. Stored content in site_contents overrides these.
export const defaultHero = {
    eyebrow: 'Jakarta / Indonesia',
    line1: 'Play.',
    line2: 'Compete.',
    line3: 'Connect.',
    description:
        'Klub padel premium dengan enam lapangan standar turnamen, coaching bersertifikat, dan komunitas yang main setiap hari. Satu tempat untuk semuanya.',
    image: 'https://images.pexels.com/photos/17299530/pexels-photo-17299530.jpeg?auto=compress&cs=tinysrgb&w=1920',
};

export const defaultBanner = {
    enabled: true,
    text: 'Promo off-peak: 40% lebih murah setiap Senin–Jumat, 09.00–15.00.',
    href: '/harga',
};

export const defaultFacilities = facilities.map(
    ({ code, name, tagline, description }) => ({
        code,
        name,
        tagline,
        description,
    }),
);

export const defaultRules = [
    {
        title: 'Sepatu non-marking soles',
        tag: 'Wajib',
        detail: 'Wajib di semua lapangan. Sepatu lari atau sneakers harian bisa meninggalkan residu karet yang merusak turf — resepsionis menyediakan sewa sepatu bila perlu.',
    },
    {
        title: 'Pembatalan & reschedule',
        tag: 'Kebijakan',
        detail: 'Batal atau pindah jadwal gratis sampai 6 jam sebelum slot. Lewat dari itu, 50% nilai booking hangus. Reschedule pertama gratis; berikutnya dikenakan biaya admin 10%.',
    },
    {
        title: 'Keterlambatan',
        tag: 'Waktu',
        detail: 'Slot dihitung per jam dan tidak diperpanjang. Datang 10 menit lebih awal. Lewat 15 menit di prime time, lapangan bisa dilepas ke waiting list.',
    },
    {
        title: 'Kapasitas lapangan',
        tag: 'Maks. 4 pemain',
        detail: 'Satu lapangan untuk maksimal empat pemain. Pergantian pemain di tengah sesi diperbolehkan, tetapi jumlah di dalam lapangan tetap empat.',
    },
    {
        title: 'Makan & minum',
        tag: 'Kafe',
        detail: 'Air minum boleh dibawa ke sisi lapangan. Makanan dan minuman manis hanya di area kafe agar permukaan turf tetap bersih.',
    },
];

export const defaultFaqs = [
    {
        topic: 'Pembayaran',
        question: 'Metode pembayaran apa saja yang diterima?',
        answer: 'QRIS (semua e-wallet dan mobile banking), Virtual Account BCA, BNI, Mandiri, dan BRI, serta kartu kredit Visa dan Mastercard. Slot aktif setelah pembayaran terkonfirmasi.',
    },
    {
        topic: 'Pembayaran',
        question: 'Bisa bayar tunai di lokasi?',
        answer: 'Tidak. Booking lapangan dibayar online. Resepsionis hanya menerima QRIS untuk add-on seperti sewa raket atau sepatu.',
    },
    {
        topic: 'Pembayaran',
        question: 'Harga sudah termasuk pajak?',
        answer: 'Ya. Tarif yang tampil sudah termasuk pajak dan fasilitas dasar: handuk, loker, dan bola.',
    },
    {
        topic: 'Jadwal & cuaca',
        question: 'Bagaimana kalau hujan saat main di lapangan outdoor?',
        answer: 'Admin menghubungi maksimal 60 menit sebelum slot bila hujan deras membuat permainan tidak aman. Kamu bisa memilih reschedule gratis atau kredit 100% ke saldo akun. Lapangan indoor dan semi-outdoor tetap berjalan seperti biasa.',
    },
    {
        topic: 'Jadwal & cuaca',
        question: 'Bagaimana cara reschedule booking?',
        answer: 'Buka dashboard, pilih Booking, lalu Ubah jadwal. Gratis satu kali sampai 6 jam sebelum slot. Setelah itu dikenakan biaya admin 10% dari nilai booking.',
    },
    {
        topic: 'Jadwal & cuaca',
        question: 'Bisa batalkan booking?',
        answer: 'Pembatalan gratis sampai 6 jam sebelum jadwal. Antara 6 jam dan waktu main, 50% nilai booking dikembalikan sebagai kredit. No-show tanpa kabar hangus.',
    },
    {
        topic: 'Sebelum datang',
        question: 'Berapa lama sebelum sesi sebaiknya datang?',
        answer: '10 menit. Cukup untuk ganti, ambil handuk dan loker, serta sewa raket bila tidak membawa.',
    },
    {
        topic: 'Sebelum datang',
        question: 'Apakah raket dan bola disediakan?',
        answer: 'Bola termasuk di setiap booking. Raket bisa disewa Rp 50.000 per sesi di resepsionis, atau bawa raket sendiri.',
    },
    {
        topic: 'Sebelum datang',
        question: 'Apakah ada kelas untuk pemula?',
        answer: 'Ada. Program Rookie di akademi dirancang untuk pemain yang baru mulai, lengkap dengan evaluasi level di sesi pertama.',
    },
];
