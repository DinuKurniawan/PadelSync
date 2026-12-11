<script setup>
import Modal from '@/Components/Modal.vue';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    courtData: {
        type: Object,
        required: true,
    },
    otherCourts: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.user));

const clubPhotos = {
    indoor: [
        {
            src: 'https://images.pexels.com/photos/35248286/pexels-photo-35248286.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Pemain padel memukul bola di lapangan indoor dengan dinding kaca dan lampu LED',
            caption: 'Rally malam di bawah lampu LED.',
        },
        {
            src: 'https://images.pexels.com/photos/32896991/pexels-photo-32896991.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Raket padel dan bola di permukaan lapangan biru',
            caption: 'Sewa raket dan bola tersedia di resepsionis.',
        },
    ],
    semi: [
        {
            src: 'https://images.pexels.com/photos/35248286/pexels-photo-35248286.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Pemain padel memukul bola di lapangan beratap dengan dinding kaca',
            caption: 'Latihan sore di lapangan beratap.',
        },
        {
            src: 'https://images.pexels.com/photos/40327768/pexels-photo-40327768.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Interior kafe modern dengan meja dan lampu gantung',
            caption: 'Cafe dan lounge untuk jeda antar sesi.',
        },
    ],
    outdoor: [
        {
            src: 'https://images.pexels.com/photos/40775997/pexels-photo-40775997.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Bola padel dan bayangan tajam di permukaan turf biru',
            caption: 'Bola dan bayangan di turf biru.',
        },
        {
            src: 'https://images.pexels.com/photos/40327768/pexels-photo-40327768.jpeg?auto=compress&cs=tinysrgb&w=1200',
            alt: 'Interior kafe modern dengan meja dan lampu gantung',
            caption: 'Cafe dan lounge untuk jeda antar sesi.',
        },
    ],
};

const indoorDescription =
    'Lapangan indoor ber-AC dengan turf bersertifikat WPT dan cahaya merata dari delapan lampu LED. Suhu dan pantulan bola stabil, jadi permainan terasa sama cepatnya pagi atau malam.';
const semiDescription =
    'Berada di bawah kanopi dengan sirkulasi terbuka. Teduh saat matahari tinggi dan tetap kering saat hujan ringan, dengan pandangan langsung ke lapangan sekitar.';
const outdoorDescription =
    'Lapangan terbuka dengan floodlight 400 lux yang menyala sejak sore. Angin dan langit jadi bagian permainan — favorit untuk sesi matahari terbenam.';

const typeMeta = {
    indoor: {
        typeLabel: 'Indoor AC',
        description: indoorDescription,
        climate: 'AC penuh',
        lighting: 'LED 400 lux',
        ceiling: '6 m',
        photosKey: 'indoor',
        imageAlt:
            'Lapangan padel indoor dengan turf biru, dinding kaca, dan bean bag di area tunggu',
        imageCaption:
            'Turf biru, kaca penuh, AC sepanjang hari.',
    },
    'semi-outdoor': {
        typeLabel: 'Semi-Outdoor',
        description: semiDescription,
        climate: 'Kanopi & kipas',
        lighting: 'LED 350 lux',
        ceiling: '6 m',
        photosKey: 'semi',
        imageAlt:
            'Lapangan padel semi-outdoor beratap kanopi dengan turf biru',
        imageCaption:
            'Kanopi terbuka dengan sirkulasi udara.',
    },
    outdoor: {
        typeLabel: 'Outdoor',
        description: outdoorDescription,
        climate: 'Area terbuka & angin',
        lighting: 'Floodlight 400 lux',
        ceiling: 'Terbuka',
        photosKey: 'outdoor',
        imageAlt:
            'Lapangan padel outdoor dikelilingi taman dengan turf biru',
        imageCaption: 'Turf biru di bawah langit terbuka.',
    },
};

const court = computed(() => {
    const record = props.courtData;
    const meta = typeMeta[record.type] ?? typeMeta.indoor;

    return {
        ...meta,
        name: record.name,
        slug: record.slug,
        index: String(record.sort_order ?? 1).padStart(2, '0'),
        type: meta.typeLabel,
        image: record.image || '/images/court-indoor.avif',
        description: record.description || meta.description,
        status: record.status,
        price: {
            offpeak: record.price_offpeak,
            peak: record.price_peak,
            weekend: record.price_weekend,
        },
        rates: record.rates ?? [],
    };
});

const courtLetter = computed(() => court.value.name.replace('Court', '').trim());

const pad2 = (value) => String(value).padStart(2, '0');

const gallery = computed(() => [
    {
        src: court.value.image,
        alt: court.value.imageAlt,
        caption: court.value.imageCaption,
    },
    ...clubPhotos[court.value.photosKey],
]);

const activeImage = ref(null);

const facilities = computed(() => [
    'Ruang ganti & shower',
    'Loker & handuk',
    court.value.climate,
    'Wi-Fi',
    'Sewa raket & bola',
    'Cafe & lounge',
    'Parkir gratis',
    'Akses kursi roda',
]);

const specs = computed(() => [
    { label: 'Ukuran', value: '10 × 20 m' },
    { label: 'Permukaan', value: 'Turf WPT-certified' },
    { label: 'Dinding', value: 'Kaca tempered 12 mm' },
    { label: 'Rangka', value: 'Baja galvanis' },
    { label: 'Pencahayaan', value: court.value.lighting },
    { label: 'Tinggi ruang', value: court.value.ceiling },
    { label: 'Kapasitas', value: '4 pemain' },
    { label: 'Akses', value: 'Ramah kursi roda' },
]);

const rules = [
    {
        question: 'Apakah sewa raket sudah termasuk?',
        answer: 'Belum. Sewa raket dan bola Rp 50.000 per sesi dan bisa ditambahkan saat check-in di resepsionis. Bawa peralatan sendiri juga tidak masalah.',
    },
    {
        question: 'Bagaimana kebijakan pembatalan?',
        answer: 'Pembatalan gratis sampai 12 jam sebelum jadwal. Lewat dari itu, 50% biaya sesi tetap ditagihkan. Perubahan jadwal mengikuti ketersediaan slot.',
    },
    {
        question: 'Kapan sebaiknya datang?',
        answer: 'Datang 15 menit lebih awal untuk check-in, ganti, dan pemanasan. Waktu sesi tetap dihitung sesuai jadwal yang dipesan.',
    },
    {
        question: 'Sepatu apa yang dipakai?',
        answer: 'Sepatu olahraga non-marking agar turf tetap terjaga. Jika lupa, sewa sepatu tersedia di resepsionis.',
    },
];

const dates = Array.from({ length: 7 }, (_, offset) => {
    const date = new Date();
    date.setDate(date.getDate() + offset);

    const iso = [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');

    return {
        iso,
        weekday: date.toLocaleDateString('id-ID', { weekday: 'short' }),
        day: date.getDate(),
        month: date.toLocaleDateString('id-ID', { month: 'short' }),
        isToday: offset === 0,
    };
});

const selectedDate = ref(dates[0].iso);
const selectedTime = ref(null);

const slotGroups = [
    { label: 'Pagi', times: ['07:00', '08:30', '10:00', '11:30'] },
    { label: 'Siang', times: ['13:00', '14:30', '16:00'] },
    { label: 'Sore & malam', times: ['17:30', '19:00', '20:30', '22:00'] },
];

const allTimes = slotGroups.flatMap((group) => group.times);

const dateIndex = computed(() =>
    dates.findIndex((date) => date.iso === selectedDate.value),
);

const selectedDateLabel = computed(() => {
    const date = dates.find((item) => item.iso === selectedDate.value);

    return date ? `${date.weekday}, ${date.day} ${date.month}` : '';
});

const isWeekend = computed(() => {
    const day = new Date(`${selectedDate.value}T00:00:00`).getDay();

    return day === 0 || day === 6;
});

const isFull = (time) =>
    (dateIndex.value * 3 + allTimes.indexOf(time) * 2) % 7 === 0;

const isUnavailable = (time) => isUnderMaintenance.value || isFull(time);

const freeSlotCount = computed(() =>
    isUnderMaintenance.value
        ? 0
        : allTimes.filter((time) => !isFull(time)).length,
);

const priceFor = (time) => {
    const dayType = isWeekend.value ? 'weekend' : 'weekday';
    const override = court.value.rates.find((rate) => {
        const start = String(rate.start_time).slice(0, 5);
        const end = String(rate.end_time).slice(0, 5);

        return rate.day_type === dayType && time >= start && time < end;
    });

    if (override) {
        return Number(override.price);
    }

    if (isWeekend.value) {
        return court.value.price.weekend;
    }

    return Number(time.slice(0, 2)) >= 16
        ? court.value.price.peak
        : court.value.price.offpeak;
};

const selectedPrice = computed(() =>
    selectedTime.value ? priceFor(selectedTime.value) : null,
);

const canBook = computed(
    () => Boolean(selectedTime.value) && !isUnderMaintenance.value,
);

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;

const bookingAction = computed(() =>
    isLoggedIn.value ? route('dashboard') : route('login'),
);
const otherCourts = computed(() =>
    props.otherCourts.map((record) => {
        const meta = typeMeta[record.type] ?? typeMeta.indoor;

        return {
            slug: record.slug,
            index: String(record.sort_order ?? 1).padStart(2, '0'),
            name: record.name,
            type: meta.typeLabel,
            ceiling: meta.ceiling,
            price: {
                offpeak: record.price_offpeak,
                peak: record.price_peak,
                weekend: record.price_weekend,
            },
        };
    }),
);

const isUnderMaintenance = computed(() => court.value.status === 'maintenance');

const selectDate = (iso) => {
    selectedDate.value = iso;
    selectedTime.value = null;
};
</script>

<template>
    <Head :title="`${court.name} — ${court.type}`" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Masthead -->
            <div class="border-b border-[#E2E8F0]">
                <div
                    class="mx-auto flex max-w-none flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2.5 font-mono text-[9px] uppercase tracking-[0.16em] text-[#475569] sm:px-6 lg:px-8"
                >
                    <span class="flex items-center gap-2">
                        <span
                            class="inline-block h-1.5 w-1.5 bg-[#0052CC]"
                            aria-hidden="true"
                        ></span>
                        PadelSync / Court Dossier
                        <span class="text-[#0F172A]">Nº {{ court.index }}</span>
                    </span>
                    <span class="hidden sm:inline"
                        >Jakarta · 06 lapangan · 07.00–23.00</span
                    >
                </div>
            </div>

            <!-- Maintenance notice -->
            <div
                v-if="isUnderMaintenance"
                class="border-b border-[#92400E]/30 bg-[#FEF3C7]"
            >
                <div
                    class="mx-auto flex max-w-none flex-wrap items-baseline gap-x-3 gap-y-1 px-4 py-2.5 font-mono text-[10px] uppercase tracking-[0.12em] text-[#92400E] sm:px-6 lg:px-8"
                >
                    <span class="font-bold">Perawatan</span>
                    <span
                        >Lapangan ini ditutup sementara. Jadwal booking dibuka
                        kembali setelah perawatan selesai.</span
                    >
                </div>
            </div>

            <!-- Hero -->
            <section
                class="mx-auto max-w-none px-4 pt-7 pb-10 sm:px-6 lg:px-8 lg:pt-10"
            >
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
                    <div class="lg:col-span-8">
                        <nav
                            aria-label="Breadcrumb"
                            class="flex flex-wrap items-center gap-2 font-mono text-[9px] uppercase tracking-[0.14em] text-[#475569]"
                        >
                            <Link
                                href="/"
                                class="underline decoration-[#E2E8F0] decoration-2 underline-offset-4 transition-colors hover:text-[#0052CC] hover:decoration-[#0052CC]"
                                >Beranda</Link
                            >
                            <span aria-hidden="true">/</span>
                            <Link
                                href="/#lapangan"
                                class="underline decoration-[#E2E8F0] decoration-2 underline-offset-4 transition-colors hover:text-[#0052CC] hover:decoration-[#0052CC]"
                                >Lapangan</Link
                            >
                            <span aria-hidden="true">/</span>
                            <span class="text-[#0F172A]">{{ court.name }}</span>
                        </nav>

                        <p
                            class="mt-8 font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-[#0052CC]"
                        >
                            Lapangan {{ court.index }} — {{ court.type }}
                        </p>

                        <h1
                            class="mt-3 font-black uppercase leading-[0.78] tracking-[-0.055em] text-[clamp(3.75rem,12.5vw,10.5rem)]"
                        >
                            Court<br />
                            <span
                                class="mt-1 flex items-end justify-between gap-4 bg-[#0A192F] py-1 pr-2 pl-2 sm:py-2 sm:pr-3 sm:pl-3"
                            >
                                <span class="block leading-none text-[#C6FF00]">{{
                                    courtLetter
                                }}</span>
                                <span
                                    class="mb-1 shrink-0 font-mono text-[8px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:mb-2 sm:text-[9px]"
                                    >{{ court.index }} / 06</span
                                >
                            </span>
                        </h1>

                        <p
                            class="mt-7 max-w-2xl text-lg leading-relaxed text-[#334155] sm:text-xl"
                        >
                            {{ court.description }}
                        </p>

                        <dl
                            class="mt-8 grid grid-cols-2 border-t border-[#E2E8F0] sm:grid-cols-4"
                        >
                            <div
                                class="border-b border-[#E2E8F0] py-3 pr-4 sm:border-b-0 sm:py-4"
                            >
                                <dt
                                    class="font-mono text-[8px] uppercase tracking-[0.16em] text-[#475569]"
                                >
                                    Dimensi
                                </dt>
                                <dd
                                    class="mt-1 font-mono text-[13px] font-semibold"
                                >
                                    10 × 20 m
                                </dd>
                            </div>
                            <div
                                class="border-b border-l border-[#E2E8F0] py-3 pl-4 sm:border-b-0 sm:py-4"
                            >
                                <dt
                                    class="font-mono text-[8px] uppercase tracking-[0.16em] text-[#475569]"
                                >
                                    Cahaya
                                </dt>
                                <dd
                                    class="mt-1 font-mono text-[13px] font-semibold"
                                >
                                    {{ court.lighting }}
                                </dd>
                            </div>
                            <div class="border-l-0 py-3 pr-4 sm:py-4 sm:pl-4">
                                <dt
                                    class="font-mono text-[8px] uppercase tracking-[0.16em] text-[#475569]"
                                >
                                    Iklim
                                </dt>
                                <dd
                                    class="mt-1 font-mono text-[13px] font-semibold"
                                >
                                    {{ court.climate }}
                                </dd>
                            </div>
                            <div
                                class="border-l border-[#E2E8F0] py-3 pl-4 sm:py-4"
                            >
                                <dt
                                    class="font-mono text-[8px] uppercase tracking-[0.16em] text-[#475569]"
                                >
                                    Kapasitas
                                </dt>
                                <dd
                                    class="mt-1 font-mono text-[13px] font-semibold"
                                >
                                    4 pemain
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Booking docket -->
                    <aside class="lg:col-span-4" aria-labelledby="reservasi">
                        <div class="border border-[#E2E8F0] bg-white">
                            <div
                                class="flex items-center justify-between gap-3 bg-[#0A192F] px-4 py-3"
                            >
                                <h2
                                    id="reservasi"
                                    class="font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-[#C6FF00]"
                                >
                                    Reservasi
                                </h2>
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.12em] text-white/60"
                                >
                                    {{
                                        isUnderMaintenance
                                            ? 'Perawatan'
                                            : `${freeSlotCount} slot`
                                    }}
                                </p>
                            </div>

                            <div class="p-4">
                                <div
                                    class="flex items-baseline justify-between gap-3 border-b border-[#E2E8F0] pb-2"
                                >
                                    <p
                                        class="font-mono text-[9px] font-semibold uppercase tracking-[0.14em]"
                                    >
                                        01 — Tanggal
                                    </p>
                                    <p
                                        class="font-mono text-[9px] text-[#0052CC]"
                                    >
                                        {{ selectedDateLabel }}
                                    </p>
                                </div>

                                <div class="mt-2 grid grid-cols-7 gap-1">
                                    <button
                                        v-for="date in dates"
                                        :key="date.iso"
                                        type="button"
                                        :aria-pressed="
                                            selectedDate === date.iso
                                        "
                                        :aria-label="`${date.weekday} ${date.day} ${date.month}`"
                                        class="flex min-h-11 flex-col items-center justify-center border py-1.5 font-mono transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-1"
                                        :class="
                                            selectedDate === date.iso
                                                ? 'border-[#0A192F] bg-[#0A192F] text-[#C6FF00]'
                                                : 'border-[#E2E8F0] bg-white text-[#0F172A] hover:border-[#0A192F]/40 hover:bg-[#F8FAFC]'
                                        "
                                        @click="selectDate(date.iso)"
                                    >
                                        <span
                                            class="text-[8px] uppercase tracking-[0.08em] opacity-70"
                                            >{{ date.weekday }}</span
                                        >
                                        <span
                                            class="text-[13px] font-bold leading-tight"
                                            >{{ date.day }}</span
                                        >
                                    </button>
                                </div>

                                <div
                                    v-for="group in slotGroups"
                                    :key="group.label"
                                    class="mt-4"
                                >
                                    <p
                                        class="font-mono text-[8px] uppercase tracking-[0.18em] text-[#475569]"
                                    >
                                        {{ group.label }}
                                    </p>
                                    <div class="mt-1.5 grid grid-cols-2 gap-1.5">
                                        <button
                                            v-for="time in group.times"
                                            :key="time"
                                            type="button"
                                            :disabled="isUnavailable(time)"
                                            :aria-pressed="selectedTime === time"
                                            :aria-label="`${time}. ${isUnavailable(time) ? (isUnderMaintenance ? 'Perawatan' : 'Penuh') : rupiah(priceFor(time))}`"
                                            class="flex min-h-11 items-center justify-between gap-2 border px-2.5 py-1.5 text-left font-mono transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC]"
                                            :class="
                                                isUnavailable(time)
                                                    ? 'cursor-not-allowed border-[#E2E8F0] bg-[#F8FAFC] text-[#64748B]'
                                                    : selectedTime === time
                                                      ? 'border-[#0A192F] bg-[#C6FF00] text-[#0A192F] hover:border-[#0A192F]'
                                                      : 'border-[#E2E8F0] bg-white text-[#0F172A] hover:border-[#0A192F]/40'
                                            "
                                            @click="selectedTime = time"
                                        >
                                            <span
                                                class="text-[11px] font-bold"
                                                :class="
                                                    isUnavailable(time)
                                                        ? 'line-through'
                                                        : ''
                                                "
                                                >{{ time }}</span
                                            >
                                            <span class="text-[8px] opacity-80">
                                                {{
                                                    isUnavailable(time)
                                                        ? isUnderMaintenance
                                                            ? 'Tutup'
                                                            : 'Penuh'
                                                        : rupiah(priceFor(time))
                                                }}
                                            </span>
                                        </button>
                                    </div>
                                </div>

                                <div
                                    class="mt-4 border-t border-dashed border-[#0A192F]/30 pt-3"
                                >
                                    <div
                                        class="flex items-baseline justify-between gap-3"
                                    >
                                        <p
                                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#475569]"
                                        >
                                            Total / sesi
                                        </p>
                                        <p
                                            class="font-mono font-bold tracking-tight tabular-nums"
                                            :class="
                                                selectedPrice
                                                    ? 'text-2xl'
                                                    : 'text-[10px] uppercase tracking-[0.12em] text-[#64748B]'
                                            "
                                        >
                                            {{
                                                selectedPrice
                                                    ? rupiah(selectedPrice)
                                                    : 'Belum dipilih'
                                            }}
                                        </p>
                                    </div>

                                    <a
                                        :href="
                                            canBook ? bookingAction : undefined
                                        "
                                        :aria-disabled="!canBook"
                                        :tabindex="canBook ? 0 : -1"
                                        class="mt-3 flex min-h-12 w-full items-center justify-between gap-3 px-4 py-3 font-mono text-[11px] font-bold uppercase tracking-[0.14em] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC]"
                                        :class="
                                            canBook
                                                ? 'bg-[#C6FF00] text-[#0A192F] hover:bg-[#d4ff33]'
                                                : 'cursor-not-allowed border border-dashed border-[#0A192F]/35 text-[#64748B]'
                                        "
                                        @click="
                                            !canBook && $event.preventDefault()
                                        "
                                    >
                                        <span>{{
                                            canBook
                                                ? 'Kunci slot ini'
                                                : isUnderMaintenance
                                                  ? 'Sedang perawatan'
                                                  : 'Pilih jam dulu'
                                        }}</span>
                                        <span aria-hidden="true">→</span>
                                    </a>

                                    <p
                                        class="mt-3 border-t border-[#E2E8F0] pt-2 font-mono text-[8px] leading-relaxed uppercase tracking-[0.1em] text-[#475569]"
                                    >
                                        Bayar di tempat · Batal gratis 12 jam
                                        sebelum sesi.
                                        <a
                                            href="https://wa.me/6281234567890?text=Halo%20PadelSync%2C%20saya%20mau%20tanya%20soal%20lapangan."
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-[#0052CC] underline decoration-1 underline-offset-2 hover:text-[#0A192F]"
                                            >Tanya admin</a
                                        >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- Main photograph -->
            <section
                class="mx-auto max-w-none px-4 pb-12 sm:px-6 lg:px-8"
                aria-labelledby="foto-utama"
            >
                <h2 id="foto-utama" class="sr-only">Foto utama {{ court.name }}</h2>
                <figure class="relative">
                    <div class="relative border border-[#E2E8F0] p-1.5">
                        <span
                            class="pointer-events-none absolute -top-px -left-px h-4 w-4 border-t-2 border-l-2 border-[#0A192F]"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="pointer-events-none absolute -top-px -right-px h-4 w-4 border-t-2 border-r-2 border-[#0A192F]"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="pointer-events-none absolute -bottom-px -left-px h-4 w-4 border-b-2 border-l-2 border-[#0A192F]"
                            aria-hidden="true"
                        ></span>
                        <span
                            class="pointer-events-none absolute -right-px -bottom-px h-4 w-4 border-r-2 border-b-2 border-[#0A192F]"
                            aria-hidden="true"
                        ></span>

                        <button
                            type="button"
                            class="group block w-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                            aria-label="Perbesar foto utama"
                            @click="activeImage = gallery[0]"
                        >
                            <img
                                :src="court.image"
                                :alt="court.imageAlt"
                                width="960"
                                height="636"
                                loading="eager"
                                decoding="async"
                                class="block h-auto w-full transition-opacity group-hover:opacity-95"
                            />
                        </button>

                        <div
                            class="pointer-events-none absolute top-5 right-5 hidden rotate-2 border-2 border-[#0A192F] bg-white/95 px-3 py-1.5 sm:block"
                            aria-hidden="true"
                        >
                            <p
                                class="font-mono text-[8px] font-bold uppercase tracking-[0.16em]"
                            >
                                Turf WPT
                            </p>
                            <p
                                class="font-mono text-[7px] uppercase tracking-[0.14em] text-[#0052CC]"
                            >
                                Cert. 12 mm glass
                            </p>
                        </div>
                    </div>

                    <figcaption
                        class="mt-2 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 font-mono text-[9px] uppercase tracking-[0.12em] text-[#475569]"
                    >
                        <span
                            ><span class="text-[#0F172A]">Fig. 01</span> —
                            {{ court.imageCaption }}</span
                        >
                        <span>Klik untuk memperbesar</span>
                    </figcaption>
                </figure>
            </section>

            <!-- Technical band -->
            <section
                class="bg-[#0A192F] py-10 text-white sm:py-12"
                aria-labelledby="spesifikasi"
            >
                <div class="mx-auto max-w-none px-4 sm:px-6 lg:px-8">
                    <div
                        class="flex flex-wrap items-end justify-between gap-3 border-b border-white/20 pb-3"
                    >
                        <h2
                            id="spesifikasi"
                            class="font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-[#C6FF00]"
                        >
                            02 — Spesifikasi teknis
                        </h2>
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-white/60"
                        >
                            Lembar {{ court.index }} · rev. 2026
                        </p>
                    </div>

                    <div
                        class="mt-8 grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-4"
                    >
                        <div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.16em] text-white/60"
                            >
                                Panjang
                            </p>
                            <p class="mt-1 flex items-baseline gap-1">
                                <span
                                    class="text-4xl font-black tracking-tight tabular-nums sm:text-5xl"
                                    >20</span
                                >
                                <span
                                    class="font-mono text-[10px] uppercase text-[#C6FF00]"
                                    >m</span
                                >
                            </p>
                        </div>
                        <div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.16em] text-white/60"
                            >
                                Lebar
                            </p>
                            <p class="mt-1 flex items-baseline gap-1">
                                <span
                                    class="text-4xl font-black tracking-tight tabular-nums sm:text-5xl"
                                    >10</span
                                >
                                <span
                                    class="font-mono text-[10px] uppercase text-[#C6FF00]"
                                    >m</span
                                >
                            </p>
                        </div>
                        <div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.16em] text-white/60"
                            >
                                Tinggi ruang
                            </p>
                            <p class="mt-1 flex items-baseline gap-1">
                                <span
                                    class="text-4xl font-black tracking-tight tabular-nums sm:text-5xl"
                                    >{{
                                        /\d/.test(court.ceiling)
                                            ? court.ceiling.replace(' m', '')
                                            : court.ceiling
                                    }}</span
                                >
                                <span
                                    v-if="/\d/.test(court.ceiling)"
                                    class="font-mono text-[10px] uppercase text-[#C6FF00]"
                                    >m</span
                                >
                            </p>
                        </div>
                        <div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.16em] text-white/60"
                            >
                                Cahaya
                            </p>
                            <p class="mt-1 flex items-baseline gap-1">
                                <span
                                    class="text-4xl font-black tracking-tight tabular-nums sm:text-5xl"
                                    >{{
                                        court.lighting.match(/\d+/)?.[0] ?? '—'
                                    }}</span
                                >
                                <span
                                    class="font-mono text-[10px] uppercase text-[#C6FF00]"
                                    >lux</span
                                >
                            </p>
                        </div>
                    </div>

                    <dl
                        class="mt-10 grid grid-cols-1 gap-x-10 border-t border-white/20 pt-2 sm:grid-cols-2"
                    >
                        <div
                            v-for="spec in specs"
                            :key="spec.label"
                            class="flex items-baseline justify-between gap-4 border-b border-white/10 py-2.5"
                        >
                            <dt
                                class="font-mono text-[9px] uppercase tracking-[0.14em] text-white/60"
                            >
                                {{ spec.label }}
                            </dt>
                            <dd
                                class="text-right font-mono text-[11px] font-medium text-white"
                            >
                                {{ spec.value }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>

            <!-- Plan + facilities -->
            <section
                class="mx-auto max-w-none px-4 py-12 sm:px-6 lg:px-8"
                aria-labelledby="denah"
            >
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <div
                            class="flex flex-wrap items-end justify-between gap-3 border-b border-[#E2E8F0] pb-3"
                        >
                            <div>
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#475569]"
                                >
                                    03 — Tata letak
                                </p>
                                <h2
                                    id="denah"
                                    class="mt-1 text-2xl font-black tracking-tight"
                                >
                                    Denah lapangan
                                </h2>
                            </div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.14em] text-[#475569]"
                            >
                                Skala 1 : 200 · skematik
                            </p>
                        </div>

                        <div
                            class="mt-6 flex max-w-[440px] justify-center border border-[#E2E8F0] bg-white px-4 py-6 sm:px-8"
                        >
                            <svg
                                class="h-auto w-full max-w-[340px] text-[#0052CC]"
                                viewBox="0 0 260 420"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                role="img"
                                aria-label="Denah lapangan padel 10 kali 20 meter dengan net di tengah dan zona servis"
                            >
                                <rect
                                    x="42"
                                    y="40"
                                    width="176"
                                    height="340"
                                    stroke-width="2"
                                />
                                <line x1="42" y1="210" x2="218" y2="210" stroke-width="2.5" />
                                <line
                                    x1="42"
                                    y1="126"
                                    x2="218"
                                    y2="126"
                                    stroke-dasharray="4 3"
                                />
                                <line
                                    x1="42"
                                    y1="294"
                                    x2="218"
                                    y2="294"
                                    stroke-dasharray="4 3"
                                />
                                <line x1="130" y1="126" x2="130" y2="294" />
                                <circle cx="42" cy="40" r="2.5" fill="currentColor" stroke="none" />
                                <circle cx="218" cy="40" r="2.5" fill="currentColor" stroke="none" />
                                <circle cx="42" cy="380" r="2.5" fill="currentColor" stroke="none" />
                                <circle cx="218" cy="380" r="2.5" fill="currentColor" stroke="none" />
                                <text
                                    x="130"
                                    y="318"
                                    text-anchor="middle"
                                    class="font-mono"
                                    font-size="7"
                                    fill="currentColor"
                                    stroke="none"
                                    letter-spacing="1.5"
                                >
                                    ZONA SERVIS
                                </text>
                                <text
                                    x="130"
                                    y="230"
                                    text-anchor="middle"
                                    class="font-mono"
                                    font-size="7"
                                    fill="currentColor"
                                    stroke="none"
                                    letter-spacing="1.5"
                                >
                                    NET
                                </text>
                                <line x1="30" y1="40" x2="30" y2="380" stroke="#0A192F" stroke-width="0.75" />
                                <line x1="27" y1="40" x2="33" y2="40" stroke="#0A192F" stroke-width="0.75" />
                                <line x1="27" y1="380" x2="33" y2="380" stroke="#0A192F" stroke-width="0.75" />
                                <text
                                    x="22"
                                    y="214"
                                    text-anchor="middle"
                                    font-size="8"
                                    fill="#0F172A"
                                    stroke="none"
                                    class="font-mono"
                                    transform="rotate(-90 22 214)"
                                >
                                    20,00 m
                                </text>
                                <line x1="42" y1="398" x2="218" y2="398" stroke="#0A192F" stroke-width="0.75" />
                                <line x1="42" y1="395" x2="42" y2="401" stroke="#0A192F" stroke-width="0.75" />
                                <line x1="218" y1="395" x2="218" y2="401" stroke="#0A192F" stroke-width="0.75" />
                                <text
                                    x="130"
                                    y="412"
                                    text-anchor="middle"
                                    font-size="8"
                                    fill="#0F172A"
                                    stroke="none"
                                    class="font-mono"
                                >
                                    10,00 m
                                </text>
                            </svg>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div
                            class="flex flex-wrap items-end justify-between gap-3 border-b border-[#E2E8F0] pb-3"
                        >
                            <div>
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#475569]"
                                >
                                    Termasuk
                                </p>
                                <h2
                                    id="fasilitas"
                                    class="mt-1 text-2xl font-black tracking-tight"
                                >
                                    Fasilitas
                                </h2>
                            </div>
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.14em] text-[#475569]"
                            >
                                {{ facilities.length }} item
                            </p>
                        </div>

                        <ul
                            class="mt-2 grid grid-cols-1 border-t border-transparent sm:grid-cols-2 sm:gap-x-6"
                        >
                            <li
                                v-for="(facility, index) in facilities"
                                :key="facility"
                                class="flex items-baseline gap-3 border-b border-[#E2E8F0] py-2.5"
                            >
                                <span
                                    class="font-mono text-[9px] tabular-nums text-[#0052CC]"
                                    aria-hidden="true"
                                    >{{ pad2(index + 1) }}</span
                                >
                                <span class="text-[13px] font-medium">{{
                                    facility
                                }}</span>
                            </li>
                        </ul>

                        <div
                            class="mt-6 border-l-2 border-[#0052CC] bg-white py-3 pl-4"
                        >
                            <p
                                class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#475569]"
                            >
                                Catatan lapangan
                            </p>
                            <p
                                class="mt-1 max-w-sm text-[13px] leading-relaxed text-[#334155]"
                            >
                                Sepatu non-marking wajib. Datang 15 menit lebih
                                awal untuk check-in dan pemanasan.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Photo essay -->
            <section
                class="mx-auto max-w-none px-4 pb-12 sm:px-6 lg:px-8"
                aria-labelledby="foto-lapangan"
            >
                <div
                    class="flex flex-wrap items-end justify-between gap-3 border-t border-[#0A192F]/15 pt-6"
                >
                    <div>
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#475569]"
                        >
                            04 — Galeri
                        </p>
                        <h2
                            id="foto-lapangan"
                            class="mt-1 text-2xl font-black tracking-tight"
                        >
                            Dari dekat
                        </h2>
                    </div>
                    <p
                        class="font-mono text-[8px] uppercase tracking-[0.14em] text-[#475569]"
                    >
                        Klik untuk memperbesar
                    </p>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 sm:gap-8">
                    <figure v-if="gallery[1]">
                        <button
                            type="button"
                            class="group block w-full cursor-zoom-in border border-[#E2E8F0] p-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                            :aria-label="`Perbesar foto: ${gallery[1].caption}`"
                            @click="activeImage = gallery[1]"
                        >
                            <img
                                :src="gallery[1].src"
                                :alt="gallery[1].alt"
                                loading="eager"
                                decoding="async"
                                class="block h-auto w-full transition-opacity group-hover:opacity-95"
                            />
                        </button>
                        <figcaption
                            class="mt-2 flex items-baseline justify-between gap-4 font-mono text-[8px] uppercase tracking-[0.12em] text-[#475569]"
                        >
                            <span
                                ><span class="text-[#0F172A]">Fig. 02</span>
                                — {{ gallery[1].caption }}</span
                            >
                            <span class="shrink-0" aria-hidden="true">↗</span>
                        </figcaption>
                    </figure>

                    <figure v-if="gallery[2]" class="sm:mt-14">
                        <button
                            type="button"
                            class="group block w-full cursor-zoom-in border border-[#E2E8F0] p-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                            :aria-label="`Perbesar foto: ${gallery[2].caption}`"
                            @click="activeImage = gallery[2]"
                        >
                            <img
                                :src="gallery[2].src"
                                :alt="gallery[2].alt"
                                loading="eager"
                                decoding="async"
                                class="block h-auto w-full transition-opacity group-hover:opacity-95"
                            />
                        </button>
                        <figcaption
                            class="mt-2 flex items-baseline justify-between gap-4 font-mono text-[8px] uppercase tracking-[0.12em] text-[#475569]"
                        >
                            <span
                                ><span class="text-[#0F172A]">Fig. 03</span>
                                — {{ gallery[2].caption }}</span
                            >
                            <span class="shrink-0" aria-hidden="true">↗</span>
                        </figcaption>
                    </figure>
                </div>
            </section>

            <!-- FAQ -->
            <section
                class="mx-auto max-w-none px-4 pb-12 sm:px-6 lg:px-8"
                aria-labelledby="faq"
            >
                <div class="grid gap-8 border-t border-[#0A192F]/15 pt-6 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#475569]"
                        >
                            05 — Sebelum datang
                        </p>
                        <h2
                            id="faq"
                            class="mt-1 text-2xl font-black tracking-tight"
                        >
                            Pertanyaan
                        </h2>
                        <p
                            class="mt-3 max-w-xs text-[13px] leading-relaxed text-[#334155]"
                        >
                            Empat hal yang paling sering ditanyakan pemain baru.
                        </p>
                    </div>

                    <div class="lg:col-span-8">
                        <div
                            v-for="(item, index) in rules"
                            :key="item.question"
                            class="border-b border-[#E2E8F0]"
                        >
                            <details class="group">
                                <summary
                                    class="flex cursor-pointer list-none items-baseline gap-4 py-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] [&::-webkit-details-marker]:hidden"
                                >
                                    <span
                                        class="font-mono text-[9px] tabular-nums text-[#0052CC]"
                                        aria-hidden="true"
                                        >{{ pad2(index + 1) }}</span
                                    >
                                    <span
                                        class="flex-1 text-[15px] font-semibold"
                                        >{{ item.question }}</span
                                    >
                                    <span
                                        class="relative mt-1 h-3 w-3 shrink-0 text-[#0052CC] transition-transform group-open:rotate-45"
                                        aria-hidden="true"
                                    >
                                        <span
                                            class="absolute top-1/2 left-0 h-0.5 w-3 -translate-y-1/2 bg-current"
                                        ></span>
                                        <span
                                            class="absolute top-0 left-1/2 h-3 w-0.5 -translate-x-1/2 bg-current"
                                        ></span>
                                    </span>
                                </summary>
                                <p
                                    class="max-w-2xl pb-4 pl-7 text-[14px] leading-relaxed text-[#334155]"
                                >
                                    {{ item.answer }}
                                </p>
                            </details>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Other courts -->
            <section
                class="mx-auto max-w-none px-4 pb-16 sm:px-6 lg:px-8"
                aria-labelledby="lapangan-lain"
            >
                <div
                    class="flex flex-wrap items-end justify-between gap-3 border-t border-[#0A192F]/15 pt-6"
                >
                    <div>
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#475569]"
                        >
                            06 — Indeks
                        </p>
                        <h2
                            id="lapangan-lain"
                            class="mt-1 text-2xl font-black tracking-tight"
                        >
                            Lapangan lain
                        </h2>
                    </div>
                    <Link
                        href="/#lapangan"
                        class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#0052CC] underline decoration-1 underline-offset-4 hover:text-[#0A192F]"
                        >Lihat semua</Link
                    >
                </div>

                <div class="mt-4 border-t border-[#E2E8F0]">
                    <Link
                        v-for="other in otherCourts"
                        :key="other.slug"
                        :href="route('courts.show', other.slug)"
                        class="group grid grid-cols-[2.5rem_1fr_auto] items-center gap-x-4 gap-y-1 border-b border-[#E2E8F0] py-4 transition-colors hover:bg-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] sm:grid-cols-[3.5rem_1fr_auto] sm:gap-x-6"
                    >
                        <span
                            class="font-mono text-lg font-bold tabular-nums text-[#0052CC] transition-colors group-hover:text-[#0A192F] sm:text-2xl"
                            >{{ other.index }}</span
                        >
                        <span class="min-w-0">
                            <span
                                class="block truncate text-base font-bold tracking-tight sm:text-lg"
                                >{{ other.name }}</span
                            >
                            <span
                                class="block font-mono text-[8px] uppercase tracking-[0.14em] text-[#475569] group-hover:text-[#0A192F]"
                                >{{ other.type }} · {{ other.ceiling }}</span
                            >
                        </span>
                        <span class="flex items-center gap-4 sm:gap-6">
                            <span class="text-right">
                                <span
                                    class="block font-mono text-[8px] uppercase tracking-[0.12em] text-[#475569] group-hover:text-[#0A192F]"
                                    >Mulai</span
                                >
                                <span
                                    class="block font-mono text-[12px] font-semibold tabular-nums"
                                    >{{ rupiah(other.price.offpeak) }}</span
                                >
                            </span>
                            <span
                                class="grid h-9 w-9 shrink-0 place-items-center border border-[#0A192F]/25 font-mono transition-colors group-hover:border-[#0A192F] group-hover:bg-[#0A192F] group-hover:text-[#C6FF00]"
                                aria-hidden="true"
                                >→</span
                            >
                        </span>
                    </Link>
                </div>
            </section>
        </main>

        <PublicFooter />

        <Modal
            :show="activeImage !== null"
            max-width="2xl"
            @close="activeImage = null"
        >
            <div class="bg-[#0A192F] p-3 text-white sm:p-5">
                <div
                    class="flex items-center justify-between gap-4 border-b border-white/20 px-1 pb-3"
                >
                    <p
                        class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#C6FF00]"
                    >
                        Fig. — {{ activeImage?.caption }}
                    </p>
                    <button
                        type="button"
                        aria-label="Tutup foto"
                        class="p-1.5 text-white/60 transition-colors hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                        @click="activeImage = null"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <img
                    v-if="activeImage"
                    :src="activeImage.src"
                    :alt="activeImage.alt"
                    class="mx-auto mt-4 block max-h-[72vh] w-auto max-w-full object-contain"
                />
                <p
                    v-if="activeImage"
                    class="mt-4 border-t border-white/20 px-1 pt-3 text-center font-mono text-[9px] uppercase leading-relaxed tracking-[0.14em] text-white/60"
                >
                    {{ activeImage.caption }}
                </p>
            </div>
        </Modal>
    </div>
</template>
