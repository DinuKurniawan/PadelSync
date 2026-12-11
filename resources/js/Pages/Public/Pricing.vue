<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.user));
const bookingUrl = computed(() =>
    isLoggedIn.value ? route('dashboard') : route('register'),
);

const props = defineProps({
    courts: { type: Array, default: () => [] },
    addOns: { type: Array, default: () => [] },
});

const waUrl = (text) =>
    `https://wa.me/6281234567890?text=${encodeURIComponent(text)}`;

const whatsappUrl = waUrl(
    'Halo PadelSync, saya mau tanya paket keanggotaan.',
);

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;

const typePresentation = {
    indoor: { name: 'Indoor AC', note: 'Turf WPT · LED 400 lux · 6 m' },
    'semi-outdoor': {
        name: 'Semi-Outdoor',
        note: 'Kanopi · kipas · LED 350 lux',
    },
    outdoor: { name: 'Outdoor', note: 'Floodlight 400 lux · taman' },
};

const rateRows = computed(() => {
    const groups = new Map();

    for (const court of props.courts) {
        const key = [
            court.type,
            court.price_offpeak,
            court.price_peak,
            court.price_weekend,
        ].join('|');

        if (!groups.has(key)) {
            groups.set(key, {
                codes: [],
                ...(typePresentation[court.type] ?? {
                    name: court.type,
                    note: '',
                }),
                offpeak: court.price_offpeak,
                peak: court.price_peak,
                weekend: court.price_weekend,
            });
        }

        groups
            .get(key)
            .codes.push(court.name.replace(/^Court\s*/i, '').trim());
    }

    return [...groups.values()].map(({ codes, ...row }) => ({
        ...row,
        code: codes.join('–'),
    }));
});

const memberships = [
    {
        number: '01',
        eyebrow: 'Wallet / top-up',
        name: 'Paket 10 jam',
        price: 1530000,
        unit: 'sekali bayar',
        wasPrice: 1800000,
        accent: true,
        cta: 'Ambil paket 10 jam',
        description:
            'Bayar di muka untuk sepuluh jam off-peak di lapangan indoor. Saldo dipakai kapan saja, tidak hangus dalam 12 bulan.',
        benefits: [
            'Potongan 15% dari tarif off-peak',
            'Prioritas booking H-14',
            'Berlaku di semua tipe lapangan',
            'Saldo bisa dibagi ke teman main',
        ],
    },
    {
        number: '02',
        eyebrow: 'Langganan bulanan',
        name: 'Club Member',
        price: 1450000,
        unit: 'per bulan',
        wasPrice: null,
        accent: false,
        cta: 'Gabung club member',
        description:
            'Untuk yang main rutin tiap minggu. Kuota jam off-peak, diskon prime time, dan akses lebih awal ke jadwal.',
        benefits: [
            '4 jam off-peak setiap bulan',
            'Diskon 10% untuk prime time',
            'Prioritas booking H-14',
            '2× sewa raket gratis per bulan',
            'Klinik coaching bulanan',
        ],
    },
];

const corporate = [
    {
        label: 'Setengah hari',
        detail: '4 jam · Senin–Jumat',
        price: 6500000,
    },
    {
        label: 'Sehari penuh',
        detail: '8 jam · Senin–Jumat',
        price: 11000000,
    },
    {
        label: 'Akhir pekan',
        detail: 'Sabtu–Minggu · 4 jam',
        price: 7800000,
    },
];

const corporateIncludes = [
    'Seluruh 6 lapangan',
    'Cafe & lounge 40 kursi',
    'Papan skor & sound system',
    '2 coach pendamping',
    'Parkir 80 slot',
    'Area ganti & shower',
];

const faqs = [
    {
        question: 'Apakah saldo wallet bisa hangus?',
        answer: 'Saldo berlaku 12 bulan sejak top-up dan tidak hangus selama ada aktivitas booking dalam periode tersebut. Sisa saldo bisa dicek di dashboard akun.',
    },
    {
        question: 'Bisakah membership dipakai bergantian?',
        answer: 'Paket wallet bisa dibagi ke teman main. Membership bulanan terikat ke satu akun, tetapi setiap booking tetap boleh membawa tiga pemain lain.',
    },
    {
        question: 'Harga sudah termasuk pajak?',
        answer: 'Semua tarif yang tampil sudah termasuk pajak dan biaya layanan. Sewa raket, bola, dan coach dihitung terpisah kecuali disebut termasuk.',
    },
    {
        question: 'Bagaimana cara bayar?',
        answer: 'Transfer bank, QRIS, atau kartu debit/kredit di resepsionis. Untuk corporate, kami kirim invoice resmi dan faktur pajak bila dibutuhkan.',
    },
];

const timeBands = [
    {
        label: 'Off-peak',
        time: '07.00 – 16.00',
        detail: 'Senin – Jumat',
        tone: 'offpeak',
    },
    {
        label: 'Prime time',
        time: '16.00 – 23.00',
        detail: 'Senin – Jumat',
        tone: 'prime',
    },
    {
        label: 'Weekend',
        time: 'Seharian',
        detail: 'Sabtu, Minggu & libur nasional',
        tone: 'weekend',
    },
];
</script>

<template>
    <Head title="Harga & keanggotaan" />

    <div class="pricing-shell min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Masthead -->
            <div class="border-b border-[#E2E8F0]">
                <div
                    class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-3 font-mono text-[11px] uppercase tracking-[0.16em] text-[#475569] sm:px-6 lg:px-8"
                >
                    <span class="flex items-center gap-2">
                        <span
                            class="inline-block h-1.5 w-1.5 bg-[#0052CC]"
                            aria-hidden="true"
                        ></span>
                        PadelSync / Rate card
                        <span class="text-[#0F172A]">Nº 03</span>
                    </span>
                    <span class="hidden sm:inline"
                        >Berlaku 2026 · harga termasuk pajak</span
                    >
                </div>
            </div>

            <!-- Hero -->
            <section
                class="mx-auto max-w-7xl px-4 pt-8 pb-12 sm:px-6 lg:px-8 lg:pt-12"
            >
                <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <nav
                            aria-label="Breadcrumb"
                            class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-[0.14em] text-[#475569]"
                        >
                            <Link
                                href="/"
                                class="underline decoration-[#E2E8F0] decoration-2 underline-offset-4 transition-colors hover:text-[#0052CC] hover:decoration-[#0052CC]"
                                >Beranda</Link
                            >
                            <span aria-hidden="true">/</span>
                            <span class="text-[#0F172A]">Harga & keanggotaan</span>
                        </nav>

                        <p
                            class="mt-8 flex items-center gap-3 font-mono text-[11px] font-semibold uppercase tracking-[0.22em] text-[#0052CC]"
                        >
                            <span class="h-px w-8 bg-[#0052CC]"></span>
                            Tarif transparan
                        </p>

                        <h1
                            class="mt-4 font-black uppercase leading-[0.95] tracking-[-0.03em] text-[clamp(2.25rem,5vw,4rem)]"
                        >
                            Harga &amp;<br />
                            keanggotaan<span class="text-[#0052CC]">.</span>
                        </h1>

                        <p
                            class="mt-6 max-w-xl text-[15px] leading-relaxed text-[#334155] sm:text-base"
                        >
                            Satu tarif per jam, tanpa biaya kejutan. Harga lebih
                            ringan di jam sepi, dan makin murah kalau kamu main
                            rutin lewat wallet atau membership bulanan.
                        </p>
                    </div>

                    <div class="lg:col-span-5">
                        <figure
                            class="w-full max-w-[420px] border border-[#E2E8F0] bg-white p-2 lg:ml-auto"
                        >
                            <img
                                src="/images/court-semi-outdoor.avif"
                                alt="Lapangan padel semi-outdoor PadelSync dengan turf biru dan dinding kaca"
                                width="960"
                                height="636"
                                class="block h-auto w-full"
                                loading="eager"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-2 flex flex-wrap justify-between gap-2 border-t border-[#E2E8F0] pt-2 font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                            >
                                <span>Fig. 01 — Semi-outdoor, sore hari</span>
                                <span>6 lapangan · 1 standar</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </section>

            <!-- Time bands -->
            <section class="border-y border-[#E2E8F0] bg-white">
                <div
                    class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8"
                >
                    <div
                        class="grid gap-3 md:grid-cols-[auto_1fr] md:items-center md:gap-6"
                    >
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#64748B]"
                        >
                            Peta waktu tarif
                        </p>
                        <div class="grid gap-2.5 sm:grid-cols-3">
                            <div
                                v-for="band in timeBands"
                                :key="band.label"
                                class="flex items-baseline justify-between gap-3 border px-3.5 py-3"
                                :class="
                                    band.tone === 'offpeak'
                                        ? 'border-[#0052CC]/25 bg-[#EFF4FF]'
                                        : band.tone === 'prime'
                                          ? 'border-[#0A192F] bg-[#0A192F] text-[#F8FAFC]'
                                          : 'border-[#E2E8F0] bg-[#F8FAFC]'
                                "
                            >
                                <div>
                                    <p
                                        class="font-mono text-[11px] font-semibold uppercase tracking-[0.14em]"
                                        :class="
                                            band.tone === 'prime'
                                                ? 'text-[#C6FF00]'
                                                : ''
                                        "
                                    >
                                        {{ band.label }}
                                    </p>
                                    <p
                                        class="mt-0.5 font-mono text-[11px] uppercase tracking-[0.1em]"
                                        :class="
                                            band.tone === 'prime'
                                                ? 'text-white/55'
                                                : 'text-[#64748B]'
                                        "
                                    >
                                        {{ band.detail }}
                                    </p>
                                </div>
                                <p
                                    class="whitespace-nowrap font-mono text-[12px] font-bold tabular-nums"
                                >
                                    {{ band.time }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Rate card -->
            <section class="bg-[#F8FAFC] py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 border-b border-[#E2E8F0] pb-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                01 — Matriks tarif
                            </p>
                            <h2
                                class="mt-2 text-3xl font-extrabold uppercase leading-[0.92] tracking-tight sm:text-4xl"
                            >
                                Harga sewa per jam
                            </h2>
                        </div>
                        <p class="max-w-sm text-[15px] leading-relaxed text-[#475569] lg:pb-1">
                            Harga per lapangan per jam untuk empat pemain. Durasi
                            minimum satu jam, kelipatan 30 menit setelahnya.
                        </p>
                    </div>

                    <p
                        v-if="!rateRows.length"
                        class="mt-8 border border-dashed border-[#E2E8F0] bg-white px-4 py-8 text-center font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                    >
                        Tarif lapangan belum tersedia.
                    </p>

                    <div v-else class="mt-8">
                        <div class="grid gap-3 md:hidden">
                            <article
                                v-for="row in rateRows"
                                :key="row.name"
                                class="border border-[#E2E8F0] bg-white p-4"
                            >
                                <p
                                    class="font-mono text-[11px] tracking-[0.14em] text-[#0052CC]"
                                >
                                    {{ row.code }}
                                </p>
                                <h3
                                    class="mt-1 text-lg font-extrabold uppercase leading-tight tracking-tight"
                                >
                                    {{ row.name }}
                                </h3>
                                <p
                                    class="mt-0.5 font-mono text-[11px] uppercase tracking-[0.1em] text-[#64748B]"
                                >
                                    {{ row.note }}
                                </p>

                                <dl
                                    class="mt-3 divide-y divide-[#E2E8F0] border-t border-[#E2E8F0]"
                                >
                                    <div
                                        class="flex items-baseline justify-between gap-3 py-3"
                                    >
                                        <dt
                                            class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                                        >
                                            Off-peak · Sen–Jum 07–16
                                        </dt>
                                        <dd
                                            class="whitespace-nowrap font-mono text-[14px] font-bold tabular-nums"
                                        >
                                            {{ rupiah(row.offpeak) }}
                                        </dd>
                                    </div>
                                    <div
                                        class="-mx-4 flex items-baseline justify-between gap-3 border-y border-[#0A192F] bg-[#0A192F] px-4 py-3 text-[#C6FF00]"
                                    >
                                        <dt
                                            class="font-mono text-[11px] uppercase tracking-[0.12em]"
                                        >
                                            Prime time · 16–23
                                        </dt>
                                        <dd
                                            class="whitespace-nowrap font-mono text-[14px] font-bold tabular-nums"
                                        >
                                            {{ rupiah(row.peak) }}
                                        </dd>
                                    </div>
                                    <div
                                        class="flex items-baseline justify-between gap-3 py-3"
                                    >
                                        <dt
                                            class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                                        >
                                            Weekend · Sab–Min
                                        </dt>
                                        <dd
                                            class="whitespace-nowrap font-mono text-[14px] font-bold tabular-nums"
                                        >
                                            {{ rupiah(row.weekend) }}
                                        </dd>
                                    </div>
                                </dl>
                            </article>
                        </div>

                        <div class="hidden md:block">
                            <table class="w-full border-collapse text-left">
                                <caption class="sr-only">
                                    Matriks tarif sewa lapangan PadelSync per jam
                                    berdasarkan tipe lapangan dan waktu bermain
                                </caption>
                                <thead>
                                    <tr
                                        class="border-b border-[#0A192F] font-mono text-[11px] uppercase tracking-[0.14em]"
                                    >
                                        <th scope="col" class="py-3 pr-4 text-[#475569]">
                                            Lapangan
                                        </th>
                                        <th scope="col" class="px-4 py-3">
                                            <span class="block text-[#0052CC]"
                                                >Off-peak</span
                                            >
                                            <span
                                                class="mt-1 block font-normal text-[#64748B]"
                                                >Senin–Jumat · 07–16</span
                                            >
                                        </th>
                                        <th
                                            scope="col"
                                            class="bg-[#0A192F] px-4 py-3 text-[#F8FAFC]"
                                        >
                                            <span class="block text-[#C6FF00]"
                                                >Prime time</span
                                            >
                                            <span
                                                class="mt-1 block font-normal text-white/55"
                                                >Senin–Jumat · 16–23</span
                                            >
                                        </th>
                                        <th scope="col" class="px-4 py-3">
                                            <span class="block text-[#0F172A]"
                                                >Weekend</span
                                            >
                                            <span
                                                class="mt-1 block font-normal text-[#64748B]"
                                                >Sab–Min · libur nasional</span
                                            >
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="row in rateRows"
                                        :key="row.name"
                                        class="border-b border-[#E2E8F0]"
                                    >
                                        <th
                                            scope="row"
                                            class="py-4 pr-4 align-middle"
                                        >
                                            <span
                                                class="font-mono text-[11px] tracking-[0.14em] text-[#0052CC]"
                                                >{{ row.code }}</span
                                            >
                                            <span
                                                class="mt-0.5 block text-lg font-extrabold uppercase leading-tight tracking-tight"
                                                >{{ row.name }}</span
                                            >
                                            <span
                                                class="mt-0.5 block font-mono text-[11px] uppercase tracking-[0.1em] text-[#64748B]"
                                                >{{ row.note }}</span
                                            >
                                        </th>
                                        <td
                                            class="px-4 py-4 align-middle font-mono text-[15px] font-bold tabular-nums"
                                        >
                                            {{ rupiah(row.offpeak) }}
                                        </td>
                                        <td
                                            class="bg-[#0A192F] px-4 py-4 align-middle font-mono text-[15px] font-bold tabular-nums text-[#C6FF00]"
                                        >
                                            {{ rupiah(row.peak) }}
                                        </td>
                                        <td
                                            class="px-4 py-4 align-middle font-mono text-[15px] font-bold tabular-nums"
                                        >
                                            {{ rupiah(row.weekend) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div
                        class="mt-6 flex flex-col gap-4 border-t border-dashed border-[#0A192F]/25 pt-4 sm:flex-row sm:items-start sm:justify-between"
                    >
                        <div class="flex flex-wrap gap-x-6 gap-y-2">
                            <p
                                v-for="addon in props.addOns"
                                :key="addon.name"
                                class="font-mono text-[11px] uppercase tracking-[0.1em] text-[#475569]"
                            >
                                {{ addon.name }}
                                <span class="mx-1 text-[#94A3B8]">·</span>
                                <span class="font-bold text-[#0F172A]">
                                    {{
                                        addon.stock > 0
                                            ? addon.price
                                                ? rupiah(addon.price)
                                                : 'Termasuk'
                                            : 'Habis'
                                    }}
                                </span>
                                <span class="text-[#94A3B8]">{{ addon.unit }}</span>
                            </p>
                        </div>
                        <a
                            :href="bookingUrl"
                            class="inline-flex shrink-0 items-center gap-2 border-b-2 border-[#0052CC] pb-1 text-[13px] font-bold uppercase tracking-wide text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F]"
                        >
                            Cek slot kosong
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Membership -->
            <section class="border-t border-[#E2E8F0] bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 border-b border-[#E2E8F0] pb-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                02 — Keanggotaan
                            </p>
                            <h2
                                class="mt-2 text-3xl font-extrabold uppercase leading-[0.92] tracking-tight sm:text-4xl"
                            >
                                Main rutin,<br />
                                bayar lebih ringan.
                            </h2>
                        </div>
                        <p class="max-w-sm text-[15px] leading-relaxed text-[#475569] lg:pb-1">
                            Dua cara jadi member: isi saldo sekali, atau
                            berlangganan bulanan. Keduanya membuka prioritas
                            booking H-14.
                        </p>
                    </div>

                    <div class="mt-8 grid gap-5 lg:grid-cols-2">
                        <article
                            v-for="plan in memberships"
                            :key="plan.number"
                            class="flex flex-col border border-t-4 border-[#E2E8F0] bg-[#F8FAFC] p-6 sm:p-7"
                            :class="
                                plan.accent
                                    ? 'border-t-[#C6FF00] bg-white'
                                    : 'border-t-[#0A192F]'
                            "
                        >
                            <div
                                class="flex flex-wrap items-start justify-between gap-2"
                            >
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.16em] text-[#0052CC]"
                                >
                                    {{ plan.number }} — {{ plan.eyebrow }}
                                </p>
                                <span
                                    v-if="plan.accent"
                                    class="bg-[#C6FF00] px-2 py-1 font-mono text-[11px] font-bold uppercase tracking-[0.12em] text-[#0A192F]"
                                >
                                    Hemat 15%
                                </span>
                            </div>

                            <h3
                                class="mt-3 text-2xl font-extrabold uppercase leading-tight tracking-tight"
                            >
                                {{ plan.name }}
                            </h3>
                            <p
                                class="mt-2 text-[14px] leading-relaxed text-[#475569]"
                            >
                                {{ plan.description }}
                            </p>

                            <div
                                class="mt-5 flex flex-wrap items-baseline gap-x-2 gap-y-1 border-y border-[#E2E8F0] py-4"
                            >
                                <p
                                    class="font-mono text-3xl font-bold tabular-nums tracking-tight"
                                >
                                    {{ rupiah(plan.price) }}
                                </p>
                                <p
                                    v-if="plan.wasPrice"
                                    class="font-mono text-[13px] text-[#94A3B8] line-through"
                                >
                                    {{ rupiah(plan.wasPrice) }}
                                </p>
                                <p
                                    class="mt-0.5 w-full font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                >
                                    {{ plan.unit }}
                                </p>
                            </div>

                            <ul class="mt-4 space-y-2">
                                <li
                                    v-for="benefit in plan.benefits"
                                    :key="benefit"
                                    class="flex gap-2.5 text-[14px] leading-snug text-[#334155]"
                                >
                                    <span
                                        class="font-mono text-[#0052CC]"
                                        aria-hidden="true"
                                        >+</span
                                    >
                                    <span>{{ benefit }}</span>
                                </li>
                            </ul>

                            <div class="mt-auto pt-5">
                                <a
                                    :href="
                                        waUrl(
                                            `Halo PadelSync, saya mau ambil paket ${plan.name}.`,
                                        )
                                    "
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-between gap-3 border border-[#0A192F] px-4 py-3.5 font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                                >
                                    <span>{{ plan.cta }}</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    </div>

                    <div
                        class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <p
                            class="font-mono text-[11px] uppercase leading-relaxed tracking-[0.1em] text-[#64748B]"
                        >
                            Syarat & ketentuan berlaku · saldo tidak dapat
                            diuangkan kembali
                        </p>
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 text-[13px] font-bold uppercase tracking-wide text-[#0052CC] hover:underline"
                        >
                            Tanya paket member
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Corporate -->
            <section class="bg-[#0A192F] text-[#F8FAFC]">
                <div
                    class="mx-auto grid max-w-7xl gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-12 lg:px-8"
                >
                    <div class="lg:col-span-6">
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#C6FF00]"
                        >
                            03 — Corporate & private event
                        </p>
                        <h2
                            class="mt-3 text-3xl font-extrabold uppercase leading-[0.9] tracking-tight sm:text-5xl"
                        >
                            Sewa seluruh<br />
                            kompleks.
                        </h2>
                        <p
                            class="mt-4 max-w-md text-[15px] leading-relaxed text-[#CBD5E1]"
                        >
                            Enam lapangan, cafe, dan lounge jadi milik acaramu
                            selama satu blok waktu. Cocok untuk turnamen kantor,
                            gathering komunitas, atau sesi privat.
                        </p>

                        <dl class="mt-8 border-t border-white/15">
                            <div
                                v-for="item in corporate"
                                :key="item.label"
                                class="flex items-baseline justify-between gap-4 border-b border-white/10 py-3"
                            >
                                <div>
                                    <dt class="text-[15px] font-semibold">
                                        {{ item.label }}
                                    </dt>
                                    <dd
                                        class="font-mono text-[11px] uppercase tracking-[0.1em] text-white/45"
                                    >
                                        {{ item.detail }}
                                    </dd>
                                </div>
                                <dd
                                    class="whitespace-nowrap font-mono text-[14px] font-bold tabular-nums text-[#C6FF00]"
                                >
                                    {{ rupiah(item.price) }}
                                </dd>
                            </div>
                        </dl>

                        <ul class="mt-6 grid grid-cols-1 gap-x-6 sm:grid-cols-2">
                            <li
                                v-for="include in corporateIncludes"
                                :key="include"
                                class="flex gap-2.5 border-b border-white/10 py-2.5 text-[13px] text-[#E2E8F0]"
                            >
                                <span
                                    class="font-mono text-[#C6FF00]"
                                    aria-hidden="true"
                                    >+</span
                                >
                                <span>{{ include }}</span>
                            </li>
                        </ul>

                        <a
                            :href="whatsappUrl"
                            class="mt-8 inline-flex items-center gap-3 bg-[#C6FF00] px-6 py-3.5 font-mono text-[12px] font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                        >
                            Ajukan tanggal acara
                            <span aria-hidden="true">→</span>
                        </a>
                        <p
                            class="mt-3 font-mono text-[11px] uppercase tracking-[0.1em] text-white/40"
                        >
                            Balasan maksimal 1×24 jam · invoice resmi tersedia
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <figure
                            class="mx-auto w-full max-w-[440px] border border-white/15 bg-[#0D2138] p-2 lg:ml-auto"
                        >
                            <img
                                src="/images/facility-cafe.avif"
                                alt="Cafe dan lounge PadelSync dengan meja kayu dan lampu gantung, siap untuk acara komunitas"
                                width="1400"
                                height="933"
                                class="block h-auto w-full"
                                loading="lazy"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-2 border-t border-white/10 pt-2 font-mono text-[11px] uppercase tracking-[0.12em] text-white/45"
                            >
                                Fig. 02 — Cafe & lounge, kapasitas 40 kursi
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </section>

            <!-- FAQ -->
            <section class="bg-[#F8FAFC] py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 border-b border-[#E2E8F0] pb-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                Sebelum bayar
                            </p>
                            <h2
                                class="mt-2 text-3xl font-extrabold uppercase leading-[0.92] tracking-tight sm:text-4xl"
                            >
                                Pertanyaan tarif
                            </h2>
                        </div>
                        <p class="max-w-sm text-[15px] leading-relaxed text-[#475569] lg:pb-1">
                            Masih ada yang belum jelas? Resepsionis buka 07.00 –
                            23.00 setiap hari.
                        </p>
                    </div>

                    <div class="mt-4 grid gap-x-8 md:grid-cols-2">
                        <details
                            v-for="faq in faqs"
                            :key="faq.question"
                            class="group border-b border-[#E2E8F0] py-4"
                        >
                            <summary
                                class="flex cursor-pointer list-none items-baseline justify-between gap-4 text-left text-[15px] font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 [&::-webkit-details-marker]:hidden"
                            >
                                <span>{{ faq.question }}</span>
                                <span
                                    class="shrink-0 font-mono text-[16px] text-[#0052CC] transition-transform group-open:rotate-45"
                                    aria-hidden="true"
                                    >+</span
                                >
                            </summary>
                            <p
                                class="mt-3 max-w-lg text-[14px] leading-relaxed text-[#475569]"
                            >
                                {{ faq.answer }}
                            </p>
                        </details>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bg-[#C6FF00] text-[#0A192F]">
                <div
                    class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8"
                >
                    <div>
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.22em]"
                        >
                            Mulai dari satu jam
                        </p>
                        <h2
                            class="mt-2 text-4xl font-black uppercase leading-[0.88] tracking-tight sm:text-6xl"
                        >
                            Pilih jam,<br />
                            langsung main.
                        </h2>
                        <p class="mt-4 max-w-md text-[15px] leading-relaxed">
                            Tarif sudah final di layar booking. Tanpa biaya
                            administrasi tambahan saat bayar.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a
                            :href="bookingUrl"
                            class="bg-[#0A192F] px-6 py-3 font-mono text-[12px] uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                        >
                            Pesan lapangan
                        </a>
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="border border-[#0A192F] px-6 py-3 font-mono text-[12px] uppercase tracking-[0.16em] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                        >
                            WhatsApp admin
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <PublicFooter />
    </div>
</template>

<style>
.pricing-shell {
    font-family:
        'Inter',
        ui-sans-serif,
        system-ui,
        -apple-system,
        'Segoe UI',
        Roboto,
        sans-serif;
    text-rendering: optimizeLegibility;
    -webkit-font-smoothing: antialiased;
}

.pricing-shell h1,
.pricing-shell h2,
.pricing-shell h3 {
    font-family:
        'Plus Jakarta Sans',
        'Inter',
        ui-sans-serif,
        system-ui,
        sans-serif;
}
</style>
