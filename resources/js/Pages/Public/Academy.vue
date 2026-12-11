<script setup>
import { computed, reactive } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { programs } from '@/data/academy';

const props = defineProps({
    coaches: { type: Array, default: () => [] },
    sessions: { type: Array, default: () => [] },
});

const week = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

const dayIndex = (value) => (new Date(value).getDay() + 6) % 7;

const coachRows = computed(() =>
    props.coaches.map((coach) => ({
        ...coach,
        initials: coach.name
            .split(' ')
            .filter(Boolean)
            .map((part) => part[0])
            .join('')
            .slice(0, 2)
            .toUpperCase(),
        specialty: coach.specialty || 'Pelatih umum',
        days: week.map((_, index) =>
            props.sessions.some(
                (session) =>
                    session.coach_id === coach.id &&
                    dayIndex(session.starts_at) === index,
            ),
        ),
    })),
);

const upcomingSessions = computed(() => props.sessions.slice(0, 6));

const sessionType = {
    class: 'Kelas',
    americano: 'Americano',
    mexicano: 'Mexicano',
};

const sessionDate = (value) => {
    const date = new Date(value);

    return {
        day: date.toLocaleDateString('id-ID', { day: '2-digit' }),
        month: date.toLocaleDateString('id-ID', { month: 'short' }),
        weekday: date.toLocaleDateString('id-ID', { weekday: 'short' }),
        time: date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
        }),
    };
};

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;

const whatsappNumber = '6281234567890';
const minDate = new Date().toLocaleDateString('sv-SE');
const timeSlots = Array.from(
    { length: 15 },
    (_, i) => `${String(i + 7).padStart(2, '0')}:00`,
);

const form = reactive({
    name: '',
    whatsapp: '',
    program: 'Konsultasi level',
    level: 'Pemula',
    format: 'private',
    players: 3,
    coach: '',
    date: '',
    time: '17:00',
    notes: '',
});

const formats = [
    {
        key: 'private',
        label: 'Privat',
        detail: '1–2 pemain · 60 menit',
        price: 350000,
        unit: 'per sesi',
    },
    {
        key: 'group',
        label: 'Grup kecil',
        detail: '3–4 pemain · 60 menit',
        price: 120000,
        unit: 'per orang',
    },
];

const total = computed(() =>
    form.format === 'group' ? 120000 * Number(form.players) : 350000,
);

const formatLabel = computed(() => {
    const chosen = formats.find((item) => item.key === form.format);
    return form.format === 'group'
        ? `${chosen.label} · ${form.players} pemain`
        : `${chosen.label} · 1–2 pemain`;
});

const pad = (value) => String(value).padStart(2, '0');

const scheduleLabel = computed(() =>
    form.date
        ? `${new Date(form.date + 'T00:00:00').toLocaleDateString('id-ID', {
              weekday: 'short',
              day: 'numeric',
              month: 'short',
          })} · ${form.time}`
        : 'Belum dipilih',
);

function scrollToBooking() {
    document
        .getElementById('booking')
        ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function chooseProgram(name) {
    form.program = name;
    scrollToBooking();
}

function chooseCoach(name) {
    form.coach = name;
    scrollToBooking();
}

function submitBooking() {
    const lines = [
        'Halo PadelSync, saya mau booking sesi latihan.',
        `Nama: ${form.name}`,
        `WhatsApp: ${form.whatsapp}`,
        `Program: ${form.program}`,
        `Level: ${form.level}`,
        `Format: ${formatLabel.value}`,
        `Coach: ${form.coach || 'Rekomendasi admin'}`,
        `Jadwal: ${scheduleLabel.value}`,
        `Estimasi: ${rupiah(total.value)}`,
        form.notes ? `Catatan: ${form.notes}` : null,
    ].filter(Boolean);

    window.open(
        `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`,
        '_blank',
        'noopener,noreferrer',
    );
}

const fieldClass =
    'mt-1 w-full border-0 border-b border-[#0A192F]/30 bg-transparent px-0 py-2 text-[15px] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#0A192F] focus:ring-0';
const labelClass =
    'block font-mono text-[11px] uppercase tracking-[0.16em] text-[#475569]';
const ctaClass =
    'inline-flex items-center gap-2 bg-[#C6FF00] px-6 py-3.5 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]';
const notes = [
    'Datang 10 menit sebelum sesi untuk pemanasan.',
    'Raket dan bola latihan sudah termasuk.',
    'Batal gratis sampai 6 jam sebelum jadwal.',
];
</script>

<template>
    <Head title="Pelatihan & kelas" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Hero -->
            <section class="bg-[#0A192F] text-[#F8FAFC]">
                <div
                    class="mx-auto grid max-w-7xl lg:grid-cols-12"
                >
                    <div
                        class="px-4 pt-10 pb-12 sm:px-6 lg:col-span-7 lg:px-8 lg:pt-14 lg:pb-16"
                    >
                        <nav
                            aria-label="Breadcrumb"
                            class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-[0.16em] text-[#94A3B8]"
                        >
                            <Link
                                href="/"
                                class="transition-colors hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-4 focus-visible:ring-offset-[#0A192F]"
                                >Beranda</Link
                            >
                            <span aria-hidden="true">/</span>
                            <span class="text-[#C6FF00]" aria-current="page"
                                >Pelatihan & kelas</span
                            >
                        </nav>

                        <p
                            class="mt-8 flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#C6FF00]"
                        >
                            <span class="h-px w-8 bg-[#C6FF00]"></span>
                            Musim 2026 · Jakarta Selatan
                        </p>

                        <h1
                            class="mt-5 text-[clamp(2.5rem,5vw,4rem)] font-extrabold uppercase leading-[0.95] tracking-[-0.03em]"
                        >
                            Latih<br />
                            dasarnya<span class="text-[#C6FF00]">.</span>
                        </h1>
                        <p
                            class="mt-3 font-serif text-[clamp(1.4rem,3vw,2.1rem)] italic leading-none text-[#C6FF00]"
                        >
                            kejar levelnya.
                        </p>

                        <p
                            class="mt-6 max-w-md text-[15px] leading-relaxed text-[#CBD5E1]"
                        >
                            Tiga program,
                            {{ props.coaches.length }} pelatih bersertifikat.
                            Dari pemain yang baru pegang raket sampai yang mau
                            menembus bracket turnamen — semua mulai dari
                            evaluasi level.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="#program" :class="ctaClass">
                                Lihat program
                                <span aria-hidden="true">↓</span>
                            </a>
                            <a
                                href="#booking"
                                class="inline-flex items-center gap-2 border border-white/25 px-6 py-3.5 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#F8FAFC] transition-colors hover:border-[#C6FF00] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                            >
                                Booking sesi
                            </a>
                        </div>
                    </div>

                    <div
                        class="border-t border-white/10 px-4 py-8 sm:px-6 lg:col-span-5 lg:flex lg:items-center lg:border-t-0 lg:border-l lg:px-8 lg:py-10"
                    >
                        <figure class="w-full">
                            <img
                                src="/images/academy-coaching.webp"
                                alt="Coach PadelSync mendampingi dua pemain muda di lapangan indoor"
                                width="1600"
                                height="1067"
                                class="block h-auto w-full border border-white/15 object-contain"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-3 flex flex-wrap justify-between gap-2 border-t border-white/15 pt-3 font-mono text-[11px] uppercase tracking-[0.14em] text-[#94A3B8]"
                            >
                                <span>Sesi grup kecil · Court C</span>
                                <span class="lg:hidden">1 : 4 rasio</span>
                                <span class="hidden lg:inline"
                                    >Rasio 1 : 4 · 90 menit</span
                                >
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <dl
                    class="grid grid-cols-2 border-t border-white/10 bg-[#0D2138] lg:grid-cols-4"
                >
                    <div
                        v-for="fact in [
                            { value: '03', label: 'Program aktif' },
                            {
                                value: String(props.coaches.length).padStart(2, '0'),
                                label: 'Pelatih bersertifikat',
                            },
                            { value: '1:4', label: 'Rasio coach–pemain' },
                            { value: '06', label: 'Lapangan tersedia' },
                        ]"
                        :key="fact.label"
                        class="border-b border-white/10 px-5 py-5 sm:px-6 lg:border-b-0 lg:border-r last:border-r-0"
                    >
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.16em] text-[#94A3B8]"
                        >
                            {{ fact.label }}
                        </dt>
                        <dd
                            class="mt-1 text-2xl font-black tabular-nums text-[#F8FAFC]"
                        >
                            {{ fact.value }}
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Programs -->
            <section id="program" class="scroll-mt-20 py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 border-b border-[#E2E8F0] pb-8 lg:grid-cols-[1.35fr_0.65fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                01 — Program pelatihan
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Tiga jalur,<br />
                                satu kurikulum.
                            </h2>
                        </div>
                        <p class="max-w-sm text-[15px] leading-relaxed text-[#475569]">
                            Setiap pemain mulai dari evaluasi level. Coach akan
                            menempatkanmu di program yang paling pas, bukan yang
                            paling mahal.
                        </p>
                    </div>

                    <div class="mt-6 grid gap-6 lg:grid-cols-12">
                        <article
                            v-for="(program, index) in programs"
                            :key="program.code"
                            class="group relative flex flex-col border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-[#0052CC] sm:p-8"
                            :class="
                                index === 0
                                    ? 'lg:col-span-7'
                                    : index === 1
                                      ? 'lg:col-span-5'
                                      : 'lg:col-span-12 lg:grid lg:grid-cols-[1.15fr_0.85fr] lg:gap-x-10'
                            "
                        >
                            <div class="min-w-0">
                                <div
                                    class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2"
                                >
                                    <p
                                        class="whitespace-nowrap font-mono text-[11px] uppercase tracking-[0.16em] text-[#0052CC]"
                                    >
                                        {{ program.code }}
                                        <span class="mx-1.5 text-[#CBD5E1]">/</span>
                                        {{ program.audience }}
                                    </p>
                                    <span
                                        class="ms-auto shrink-0 whitespace-nowrap border border-[#E2E8F0] px-2 py-1 font-mono text-[11px] uppercase tracking-[0.1em] text-[#475569]"
                                    >
                                        {{ program.quota }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-5 text-2xl font-extrabold uppercase leading-none tracking-[-0.02em] sm:text-[1.75rem]"
                                >
                                    {{ program.name }}
                                </h3>
                                <p
                                    class="mt-2 font-serif text-lg italic leading-tight text-[#0052CC]"
                                >
                                    {{ program.tagline }}
                                </p>
                                <p
                                    class="mt-3 max-w-xl text-[15px] leading-relaxed text-[#475569]"
                                >
                                    {{ program.description }}
                                </p>
                            </div>

                            <ul
                                class="mt-6 grid gap-x-6 border-t border-[#E2E8F0] sm:grid-cols-2 lg:mt-0 lg:border-t-0"
                                :class="
                                    index === 2
                                        ? 'lg:col-start-2 lg:row-span-2 lg:grid-cols-1 lg:self-stretch'
                                        : 'lg:self-start'
                                "
                            >
                                <li
                                    v-for="(item, i) in program.syllabus"
                                    :key="item"
                                    class="flex gap-3 border-b border-[#E2E8F0] py-3 text-[14px] leading-snug text-[#334155]"
                                >
                                    <span
                                        class="font-mono text-[11px] tabular-nums text-[#0052CC]"
                                        aria-hidden="true"
                                        >{{ pad(i + 1) }}</span
                                    >
                                    <span>{{ item }}</span>
                                </li>
                            </ul>

                            <div
                                class="mt-auto flex flex-wrap items-end justify-between gap-5 pt-6 lg:mt-0 lg:pt-6"
                                :class="
                                    index === 2
                                        ? 'lg:col-start-1 lg:row-start-2 lg:mt-6 lg:pt-0'
                                        : 'lg:col-span-2'
                                "
                            >
                                <div class="flex flex-wrap gap-x-10 gap-y-3">
                                    <div>
                                        <p
                                            class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                        >
                                            Biaya
                                        </p>
                                        <p
                                            class="mt-0.5 flex items-baseline gap-1.5"
                                        >
                                            <span
                                                class="font-mono text-xl font-bold tabular-nums"
                                                >{{ rupiah(program.price) }}</span
                                            >
                                            <span
                                                class="font-mono text-[11px] uppercase tracking-[0.1em] text-[#64748B]"
                                                >{{ program.unit }}</span
                                            >
                                        </p>
                                    </div>
                                    <div>
                                        <p
                                            class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                        >
                                            Durasi
                                        </p>
                                        <p class="mt-0.5 text-[14px] font-semibold">
                                            {{ program.duration }}
                                        </p>
                                    </div>
                                    <div>
                                        <p
                                            class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                        >
                                            Jadwal
                                        </p>
                                        <p class="mt-0.5 text-[14px] font-semibold">
                                            {{ program.schedule }}
                                        </p>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="inline-flex items-center gap-2 border-b-2 border-[#0052CC] py-1 font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-4"
                                    :aria-label="`Pilih program ${program.name}`"
                                    @click="chooseProgram(program.name)"
                                >
                                    Pilih program
                                    <span aria-hidden="true">→</span>
                                </button>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Coaches -->
            <section class="border-t border-[#E2E8F0] bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                02 — Profil pelatih
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Roster pelatih,<br />
                                spesialisasi jelas.
                            </h2>
                        </div>
                        <div class="lg:pb-1">
                            <p class="max-w-sm text-[15px] leading-relaxed text-[#475569]">
                                Pilih sesuai fokus latihanmu. Ketersediaan
                                mengikuti sesi terjadwal — atau minta rekomendasi
                                admin saat booking.
                            </p>
                            <p
                                class="mt-3 flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                            >
                                <span
                                    class="inline-block h-3 w-3 bg-[#0A192F]"
                                    aria-hidden="true"
                                ></span>
                                Tersedia
                                <span
                                    class="ml-2 inline-block h-3 w-3 border border-[#E2E8F0] bg-[#F8FAFC]"
                                    aria-hidden="true"
                                ></span>
                                Libur
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-[#0F172A]">
                        <article
                            v-for="coach in coachRows"
                            :key="coach.id"
                            class="grid gap-6 border-b border-[#E2E8F0] py-7 last:border-b-0 lg:grid-cols-12 lg:items-center lg:gap-6"
                        >
                            <div class="flex items-center gap-4 lg:col-span-4">
                                <span
                                    class="flex h-14 w-14 shrink-0 items-center justify-center bg-[#0A192F] font-mono text-sm font-bold text-[#C6FF00]"
                                    aria-hidden="true"
                                    >{{ coach.initials }}</span
                                >
                                <div>
                                    <h3
                                        class="text-xl font-extrabold uppercase leading-none tracking-tight"
                                    >
                                        {{ coach.name }}
                                    </h3>
                                    <p
                                        class="mt-1 font-mono text-[11px] uppercase tracking-[0.14em] text-[#0052CC]"
                                    >
                                        {{ coach.specialty }}
                                    </p>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <p class="text-[15px] font-semibold">
                                    {{ rupiah(coach.rate_per_session) }}
                                    <span class="font-normal text-[#64748B]"
                                        >/ sesi</span
                                    >
                                </p>
                                <p
                                    class="mt-1 font-mono text-[11px] uppercase tracking-[0.1em] text-[#64748B]"
                                >
                                    Privat · 1–2 pemain
                                </p>
                            </div>

                            <div class="lg:col-span-3">
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                >
                                    Ketersediaan
                                </p>
                                <div class="mt-2 flex gap-1.5">
                                    <div
                                        v-for="(day, i) in week"
                                        :key="day"
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <span
                                            class="font-mono text-[10px] uppercase tracking-[0.08em] text-[#64748B]"
                                            >{{ day }}</span
                                        >
                                        <span
                                            class="flex h-8 w-8 items-center justify-center border font-mono text-[11px] font-bold leading-none"
                                            :class="
                                                coach.days[i]
                                                    ? 'border-[#0A192F] bg-[#0A192F] text-[#C6FF00]'
                                                    : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#94A3B8]'
                                            "
                                            role="img"
                                            :aria-label="`${day}: ${coach.days[i] ? 'tersedia' : 'libur'}`"
                                        >
                                            {{ coach.days[i] ? '•' : '–' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-2 lg:text-right">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-2 border-b-2 border-[#0052CC] py-1 font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-4"
                                    :aria-label="`Pilih coach ${coach.name}`"
                                    @click="chooseCoach(coach.name)"
                                >
                                    Pilih coach
                                    <span aria-hidden="true">→</span>
                                </button>
                            </div>
                        </article>

                        <p
                            v-if="!coachRows.length"
                            class="border-b border-[#E2E8F0] py-8 text-[15px] text-[#475569]"
                        >
                            Belum ada pelatih aktif. Hubungi resepsionis untuk
                            jadwal latihan.
                        </p>
                    </div>

                    <!-- Upcoming sessions -->
                    <div class="mt-14 border-t border-[#0F172A] pt-8">
                        <div
                            class="flex flex-wrap items-end justify-between gap-4"
                        >
                            <div>
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                                >
                                    Jadwal terdekat
                                </p>
                                <h3
                                    class="mt-2 text-2xl font-black uppercase leading-none tracking-tight"
                                >
                                    Kelas & open play
                                </h3>
                            </div>
                            <a
                                href="#booking"
                                class="inline-flex items-center gap-2 border-b-2 border-[#0052CC] py-1 font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-4"
                            >
                                Booking sesi privat
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>

                        <ul
                            v-if="upcomingSessions.length"
                            class="mt-4 border-t border-[#E2E8F0]"
                        >
                            <li
                                v-for="session in upcomingSessions"
                                :key="session.id"
                                class="grid gap-3 border-b border-[#E2E8F0] py-4 sm:grid-cols-[64px_1fr_auto] sm:items-center sm:gap-6"
                            >
                                <div class="flex items-baseline gap-2 sm:block">
                                    <p
                                        class="text-2xl font-extrabold leading-none tabular-nums"
                                    >
                                        {{ sessionDate(session.starts_at).day }}
                                    </p>
                                    <p
                                        class="font-mono text-[11px] uppercase tracking-[0.1em] text-[#64748B] sm:mt-1"
                                    >
                                        {{ sessionDate(session.starts_at).month }}
                                        ·
                                        {{ sessionDate(session.starts_at).weekday }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[15px] font-bold">
                                        {{ session.title }}
                                    </p>
                                    <p
                                        class="mt-1 font-mono text-[11px] uppercase tracking-[0.1em] text-[#475569]"
                                    >
                                        {{ sessionDate(session.starts_at).time }}
                                        ·
                                        {{ session.coach_name || 'Coach menyusul' }}
                                        ·
                                        {{
                                            sessionType[session.type] ??
                                            session.type
                                        }}
                                    </p>
                                </div>

                                <div
                                    class="flex items-end justify-between gap-5 sm:justify-end sm:text-right"
                                >
                                    <p
                                        class="whitespace-nowrap font-mono text-[15px] font-bold tabular-nums"
                                    >
                                        {{ rupiah(session.price) }}
                                    </p>
                                    <p
                                        class="w-24 font-mono text-[11px] uppercase leading-tight tracking-[0.08em] text-[#64748B]"
                                    >
                                        {{ session.spots_left }} slot tersisa
                                    </p>
                                </div>
                            </li>
                        </ul>

                        <p
                            v-else
                            class="mt-4 border-y border-[#E2E8F0] py-6 text-[15px] text-[#475569]"
                        >
                            Belum ada sesi terjadwal. Booking sesi privat di
                            bawah, admin akan mengatur waktu latihan.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Booking -->
            <section
                id="booking"
                class="scroll-mt-16 bg-[#C6FF00] text-[#0A192F]"
            >
                <div
                    class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div
                        class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em]"
                            >
                                03 — Booking sesi
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Isi formulir,<br />
                                coach yang hubungi.
                            </h2>
                        </div>
                        <p class="max-w-sm text-[15px] leading-relaxed">
                            Pilih format dan waktu. Ringkasan otomatis diisi;
                            kirim lewat WhatsApp dan admin mengonfirmasi dalam
                            1×24 jam.
                        </p>
                    </div>

                    <div class="mt-8 grid gap-5 lg:grid-cols-12">
                        <form
                            id="booking-form"
                            class="bg-white p-6 sm:p-8 lg:col-span-7"
                            @submit.prevent="submitBooking"
                        >
                            <div
                                class="flex flex-wrap items-baseline justify-between gap-3 border-b border-[#E2E8F0] pb-4"
                            >
                                <h3 class="text-lg font-extrabold uppercase leading-none">
                                    Formulir sesi
                                </h3>
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                                >
                                    Privat & grup kecil
                                </p>
                            </div>

                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <div>
                                    <label for="name" :class="labelClass"
                                        >Nama lengkap</label
                                    >
                                    <input
                                        id="name"
                                        v-model.trim="form.name"
                                        type="text"
                                        required
                                        autocomplete="name"
                                        placeholder="Nama kamu"
                                        :class="fieldClass"
                                    />
                                </div>
                                <div>
                                    <label for="whatsapp" :class="labelClass"
                                        >Nomor WhatsApp</label
                                    >
                                    <input
                                        id="whatsapp"
                                        v-model.trim="form.whatsapp"
                                        type="tel"
                                        required
                                        autocomplete="tel"
                                        inputmode="tel"
                                        placeholder="08xx xxxx xxxx"
                                        :class="fieldClass"
                                    />
                                </div>
                            </div>

                            <fieldset class="mt-6">
                                <legend :class="labelClass">Format sesi</legend>
                                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                    <label
                                        v-for="option in formats"
                                        :key="option.key"
                                        class="flex cursor-pointer items-start gap-3 border p-4 transition-colors"
                                        :class="
                                            form.format === option.key
                                                ? 'border-[#0A192F] bg-[#F8FAFC]'
                                                : 'border-[#E2E8F0] bg-white hover:border-[#94A3B8]'
                                        "
                                    >
                                        <input
                                            v-model="form.format"
                                            type="radio"
                                            name="format"
                                            :value="option.key"
                                            class="mt-0.5 accent-[#0A192F]"
                                        />
                                        <span>
                                            <span
                                                class="block text-[14px] font-bold uppercase tracking-wide"
                                                >{{ option.label }}</span
                                            >
                                            <span
                                                class="mt-0.5 block font-mono text-[11px] uppercase tracking-[0.08em] text-[#64748B]"
                                                >{{ option.detail }}</span
                                            >
                                            <span
                                                class="mt-1.5 block font-mono text-[13px] font-bold tabular-nums"
                                            >
                                                {{ rupiah(option.price) }}
                                                <span
                                                    class="font-normal text-[#64748B]"
                                                    >{{ option.unit }}</span
                                                >
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </fieldset>

                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <div v-if="form.format === 'group'">
                                    <label for="players" :class="labelClass"
                                        >Jumlah pemain</label
                                    >
                                    <select
                                        id="players"
                                        v-model="form.players"
                                        :class="fieldClass"
                                    >
                                        <option :value="3">3 pemain</option>
                                        <option :value="4">4 pemain</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="level" :class="labelClass"
                                        >Level saat ini</label
                                    >
                                    <select
                                        id="level"
                                        v-model="form.level"
                                        :class="fieldClass"
                                    >
                                        <option>Pemula</option>
                                        <option>Intermediate</option>
                                        <option>Advanced</option>
                                        <option>Belum tahu</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="coach" :class="labelClass"
                                        >Coach</label
                                    >
                                    <select
                                        id="coach"
                                        v-model="form.coach"
                                        :class="fieldClass"
                                    >
                                        <option value="">Rekomendasi admin</option>
                                        <option
                                            v-for="coach in props.coaches"
                                            :key="coach.id"
                                            :value="coach.name"
                                        >
                                            {{ coach.name }}
                                            <template v-if="coach.specialty">
                                                · {{ coach.specialty }}
                                            </template>
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="date" :class="labelClass"
                                        >Tanggal</label
                                    >
                                    <input
                                        id="date"
                                        v-model="form.date"
                                        type="date"
                                        required
                                        :min="minDate"
                                        :class="fieldClass"
                                    />
                                </div>
                                <div>
                                    <label for="time" :class="labelClass"
                                        >Jam mulai</label
                                    >
                                    <select
                                        id="time"
                                        v-model="form.time"
                                        :class="fieldClass"
                                    >
                                        <option
                                            v-for="slot in timeSlots"
                                            :key="slot"
                                            :value="slot"
                                        >
                                            {{ slot }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="notes" :class="labelClass"
                                    >Catatan (opsional)</label
                                >
                                <textarea
                                    id="notes"
                                    v-model.trim="form.notes"
                                    rows="2"
                                    placeholder="Cedera, kebutuhan khusus, atau fokus latihan"
                                    :class="fieldClass"
                                ></textarea>
                            </div>
                        </form>

                        <aside
                            class="flex flex-col bg-[#0A192F] p-6 text-[#F8FAFC] sm:p-8 lg:col-span-5"
                        >
                            <div
                                class="flex items-baseline justify-between gap-3 border-b border-white/15 pb-3"
                            >
                                <h3 class="text-lg font-extrabold uppercase leading-none">
                                    Ringkasan
                                </h3>
                                <span
                                    class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#C6FF00]"
                                    >Live</span
                                >
                            </div>

                            <dl class="mt-4" aria-live="polite">
                                <div
                                    v-for="row in [
                                        { label: 'Program', value: form.program },
                                        { label: 'Level', value: form.level },
                                        { label: 'Format', value: formatLabel },
                                        {
                                            label: 'Coach',
                                            value: form.coach || 'Rekomendasi admin',
                                        },
                                        {
                                            label: 'Jadwal',
                                            value: scheduleLabel,
                                        },
                                    ]"
                                    :key="row.label"
                                    class="flex items-baseline justify-between gap-4 border-b border-white/10 py-3"
                                >
                                    <dt
                                        class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#94A3B8]"
                                    >
                                        {{ row.label }}
                                    </dt>
                                    <dd class="text-right text-[14px] font-semibold">
                                        {{ row.value }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="mt-5 flex items-end justify-between gap-4">
                                <div>
                                    <p
                                        class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#94A3B8]"
                                    >
                                        Estimasi biaya
                                    </p>
                                    <p
                                        class="mt-1 whitespace-nowrap font-mono text-3xl font-black tabular-nums text-[#C6FF00]"
                                    >
                                        {{ rupiah(total) }}
                                    </p>
                                </div>
                                <p
                                    class="max-w-[150px] text-right font-mono text-[11px] uppercase leading-relaxed tracking-[0.08em] text-[#94A3B8]"
                                >
                                    60 menit · raket & bola termasuk
                                </p>
                            </div>

                            <button
                                type="submit"
                                form="booking-form"
                                class="mt-5 inline-flex w-full items-center justify-center gap-2 bg-[#C6FF00] px-6 py-4 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                            >
                                Kirim via WhatsApp
                                <span aria-hidden="true">→</span>
                            </button>
                            <p
                                class="mt-3 font-mono text-[11px] uppercase leading-relaxed tracking-[0.08em] text-[#94A3B8]"
                            >
                                Slot dikonfirmasi admin · belum ada pembayaran
                                di tahap ini
                            </p>

                            <div class="mt-auto pt-6">
                                <p
                                    class="font-mono text-[11px] uppercase tracking-[0.14em] text-[#94A3B8]"
                                >
                                    Sebelum sesi
                                </p>
                                <ul class="mt-2">
                                    <li
                                        v-for="note in notes"
                                        :key="note"
                                        class="flex gap-2.5 border-t border-white/10 py-2 text-[12px] leading-snug text-[#CBD5E1]"
                                    >
                                        <span
                                            class="font-mono text-[#C6FF00]"
                                            aria-hidden="true"
                                            >+</span
                                        >
                                        <span>{{ note }}</span>
                                    </li>
                                </ul>
                            </div>
                        </aside>
                    </div>
                </div>
            </section>
        </main>

        <PublicFooter />
    </div>
</template>
