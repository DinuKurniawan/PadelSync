<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { facilities } from '@/data/facilities';
import { defaultBanner, defaultHero } from '@/data/site-content';

const props = defineProps({
    content: { type: Object, default: () => ({}) },
});

const hero = computed(() => ({ ...defaultHero, ...(props.content.hero ?? {}) }));
const promoBanner = computed(() => ({
    ...defaultBanner,
    ...(props.content.banner ?? {}),
}));

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.user));
const bookingUrl = computed(() =>
    isLoggedIn.value ? route('dashboard') : route('register'),
);

const today = new Date().toLocaleDateString('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
});

const todayInput = ref(new Date().toLocaleDateString('en-CA'));

// shortcut: static preview data, wire to courts/slots tables once booking backend exists
const courts = [
    {
        slug: 'court-a',
        name: 'Court A',
        type: 'Indoor AC',
        image: '/images/court-indoor.avif',
        slots: [
            { time: '16:00', free: true },
            { time: '17:00', free: false },
            { time: '18:00', free: true },
        ],
    },
    {
        slug: 'court-b',
        name: 'Court B',
        type: 'Indoor AC',
        image: '/images/court-indoor.avif',
        slots: [
            { time: '16:00', free: false },
            { time: '17:00', free: true },
            { time: '18:00', free: true },
        ],
    },
    {
        slug: 'court-c',
        name: 'Court C',
        type: 'Semi-Outdoor',
        image: '/images/court-semi-outdoor.avif',
        slots: [
            { time: '16:00', free: true },
            { time: '17:00', free: true },
            { time: '18:00', free: false },
        ],
    },
    {
        slug: 'court-d',
        name: 'Court D',
        type: 'Semi-Outdoor',
        image: '/images/court-semi-outdoor.avif',
        slots: [
            { time: '16:00', free: true },
            { time: '17:00', free: false },
            { time: '18:00', free: false },
        ],
    },
    {
        slug: 'court-e',
        name: 'Court E',
        type: 'Outdoor',
        image: '/images/court-outdoor.avif',
        slots: [
            { time: '16:00', free: false },
            { time: '17:00', free: true },
            { time: '18:00', free: true },
        ],
    },
    {
        slug: 'court-f',
        name: 'Court F',
        type: 'Outdoor',
        image: '/images/court-outdoor.avif',
        slots: [
            { time: '16:00', free: true },
            { time: '17:00', free: true },
            { time: '18:00', free: true },
        ],
    },
];

const activeFacility = ref(0);
const facility = computed(() => facilities[activeFacility.value]);

const promos = [
    {
        eyebrow: 'OFF-PEAK HOURS',
        title: '40% lebih murah',
        description:
            'Setiap Senin–Jumat, pukul 09.00–15.00. Harga lebih ringan, lapangan tetap standar turnamen.',
        accent: 'navy',
        cta: 'Klaim promo off-peak',
    },
    {
        eyebrow: 'BUNDLE RAKET',
        title: 'Raket & bola gratis',
        description:
            'Booking minimal 2 jam, dapat sewa 2 raket padel dan 1 tube bola tanpa biaya tambahan.',
        accent: 'lime',
        cta: 'Pesan paket bundling',
    },
];

const hours = [
    { day: 'Senin – Jumat', time: '07.00 – 23.00' },
    { day: 'Sabtu – Minggu', time: '06.00 – 23.00' },
];

// shortcut: placeholder club contact, replace with real club profile data
const contact = {
    address: 'PadelSync Arena, Jl. Sport Center No. 12, Jakarta Selatan',
    whatsapp: 'https://wa.me/6281234567890?text=Halo%20PadelSync%2C%20saya%20mau%20booking%20lapangan.',
    phone: '+62 812-3456-7890',
    maps: 'https://www.google.com/maps?q=Padel%20Club%20Jakarta&output=embed',
    mapsUrl: 'https://www.google.com/maps?q=Padel+Club+Jakarta',
};

function scrollToAvailability() {
    document
        .getElementById('lapangan')
        ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>

<template>
    <Head title="Klub Padel Premium di Jakarta" />

    <div class="home-shell min-h-screen scroll-smooth bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <a
            v-if="promoBanner.enabled"
            :href="promoBanner.href"
            class="flex items-center justify-center gap-2 bg-[#C6FF00] px-4 py-2.5 text-center text-[12px] font-bold text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0A192F]"
        >
            <span>{{ promoBanner.text }}</span>
            <span aria-hidden="true" class="hidden sm:inline">→</span>
        </a>

        <!-- Hero -->
        <section
            class="relative flex min-h-[520px] items-center overflow-hidden bg-[#0A192F] text-[#F8FAFC] sm:min-h-[560px] lg:min-h-[600px]"
        >
            <picture class="pointer-events-none absolute inset-0 block">
                <img
                    :src="hero.image"
                    alt="Lapangan padel biru PadelSync dengan raket dan bola"
                    class="h-full w-full object-cover object-center"
                    loading="eager"
                    fetchpriority="high"
                />
            </picture>

            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0A192F]/75 via-[#0A192F]/40 to-transparent"
                aria-hidden="true"
            ></div>
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-80 bg-gradient-to-t from-[#0A192F] via-[#0A192F]/70 to-transparent"
                aria-hidden="true"
            ></div>
            <div
                class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-[#0A192F]/90 to-transparent"
                aria-hidden="true"
            ></div>

            <div
                class="relative mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20"
            >
                <div class="max-w-2xl">
                    <p
                        class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.28em] text-[#C6FF00]"
                    >
                        <span class="h-px w-8 bg-[#C6FF00]"></span>
                        {{ hero.eyebrow }}
                    </p>

                    <h1
                        class="mt-5 text-[clamp(2.5rem,5vw,4rem)] font-extrabold uppercase leading-[0.95] tracking-[-0.03em]"
                    >
                        {{ hero.line1 }}<br />
                        {{ hero.line2 }}<br />
                        <span class="text-[#C6FF00]">{{ hero.line3 }}</span>
                    </h1>

                    <p
                        class="mt-6 max-w-lg text-base leading-relaxed text-[#CBD5E1] sm:text-lg"
                    >
                        {{ hero.description }}
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <a
                            :href="bookingUrl"
                            class="group inline-flex items-center gap-3 bg-[#C6FF00] px-6 py-4 text-[15px] font-bold uppercase tracking-wide text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                        >
                            Pesan lapangan
                            <svg
                                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 12h16m0 0l-6-6m6 6l-6 6"
                                />
                            </svg>
                        </a>

                        <a
                            href="#fasilitas"
                            class="inline-flex items-center gap-2 border border-white/25 px-6 py-4 text-[15px] font-semibold text-[#F8FAFC] transition-colors hover:border-[#C6FF00] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                        >
                            Lihat fasilitas
                        </a>
                    </div>

                    <dl
                        class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-white/10 pt-6"
                    >
                        <div>
                            <dt
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#94A3B8]"
                            >
                                Lapangan
                            </dt>
                            <dd class="mt-1 text-2xl font-extrabold">6</dd>
                        </div>
                        <div>
                            <dt
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#94A3B8]"
                            >
                                Jam buka
                            </dt>
                            <dd class="mt-1 text-2xl font-extrabold">
                                07–23
                            </dd>
                        </div>
                        <div>
                            <dt
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#94A3B8]"
                            >
                                Coaching
                            </dt>
                            <dd class="mt-1 text-2xl font-extrabold">Pro</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Quick booking -->
        <div class="relative z-10 mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
            <form
                class="grid gap-4 border border-[#E2E8F0] bg-white p-5 shadow-[0_18px_40px_-24px_rgba(10,25,47,0.4)] sm:p-6 md:grid-cols-[1fr_1fr_1fr_auto]"
                @submit.prevent="scrollToAvailability"
            >
                <div>
                    <label
                        for="booking-date"
                        class="block font-mono text-[11px] uppercase tracking-[0.16em] text-[#64748B]"
                        >Tanggal</label
                    >
                    <input
                        id="booking-date"
                        v-model="todayInput"
                        type="date"
                        required
                        class="mt-2 w-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2.5 text-[15px] font-semibold text-[#0F172A] focus:border-[#0052CC] focus:ring-[#0052CC]"
                    />
                </div>

                <div>
                    <label
                        for="booking-time"
                        class="block font-mono text-[11px] uppercase tracking-[0.16em] text-[#64748B]"
                        >Jam bermain</label
                    >
                    <select
                        id="booking-time"
                        class="mt-2 w-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2.5 text-[15px] font-semibold text-[#0F172A] focus:border-[#0052CC] focus:ring-[#0052CC]"
                    >
                        <option>16:00</option>
                        <option>17:00</option>
                        <option>18:00</option>
                        <option>19:00</option>
                        <option>20:00</option>
                    </select>
                </div>

                <div>
                    <label
                        for="booking-type"
                        class="block font-mono text-[11px] uppercase tracking-[0.16em] text-[#64748B]"
                        >Tipe lapangan</label
                    >
                    <select
                        id="booking-type"
                        class="mt-2 w-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2.5 text-[15px] font-semibold text-[#0F172A] focus:border-[#0052CC] focus:ring-[#0052CC]"
                    >
                        <option>Indoor AC</option>
                        <option>Semi-Outdoor</option>
                        <option>Outdoor</option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="self-end bg-[#0052CC] px-6 py-3 text-[15px] font-bold uppercase tracking-wide text-white transition-colors hover:bg-[#0047B3] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                >
                    Cek ketersediaan
                </button>
            </form>
        </div>

        <!-- Live availability -->
        <section id="lapangan" class="scroll-mt-24 bg-[#F8FAFC] py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E8F0] pb-6"
                >
                    <div>
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                        >
                            Live availability
                        </p>
                        <h2
                            class="mt-2 text-[28px] font-extrabold uppercase leading-tight tracking-tight sm:text-[36px]"
                        >
                            Ketersediaan hari ini
                        </h2>
                        <p class="mt-2 text-[15px] text-[#64748B]">
                            {{ today }} · diperbarui setiap beberapa menit
                        </p>
                    </div>

                    <div
                        class="flex items-center gap-4 font-mono text-[11px] uppercase tracking-wider text-[#64748B]"
                    >
                        <span class="flex items-center gap-1.5">
                            <span
                                class="h-2 w-2 rounded-full bg-[#0052CC]"
                            ></span>
                            Tersedia
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span
                                class="h-2 w-2 rounded-full bg-[#CBD5E1]"
                            ></span>
                            Penuh
                        </span>
                    </div>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    <Link
                        v-for="court in courts"
                        :key="court.name"
                        :href="route('courts.show', court.slug)"
                        class="group overflow-hidden border border-[#E2E8F0] bg-white transition-shadow hover:shadow-[0_18px_40px_-28px_rgba(0,82,204,0.5)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC]"
                    >
                        <img
                            :src="court.image"
                            :alt="`Lapangan ${court.name} - ${court.type}`"
                            width="1280"
                            height="853"
                            loading="lazy"
                            decoding="async"
                            class="block h-40 w-full border-b border-[#E2E8F0] bg-[#F1F5F9] object-contain sm:h-44"
                        />

                        <div class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-extrabold">
                                        {{ court.name }}
                                    </h3>
                                    <p
                                        class="mt-0.5 font-mono text-[11px] uppercase tracking-[0.16em] text-[#64748B]"
                                    >
                                        {{ court.type }}
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 bg-[#EFF4FF] px-2 py-1 font-mono text-[11px] font-semibold uppercase tracking-wider text-[#0052CC]"
                                >
                                    Open
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div
                                    v-for="slot in court.slots"
                                    :key="slot.time"
                                    class="border px-2 py-2 text-center"
                                    :class="
                                        slot.free
                                            ? 'border-[#0052CC]/30 bg-[#F0F5FF] text-[#0052CC]'
                                            : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#94A3B8]'
                                    "
                                >
                                    <p class="text-sm font-bold">
                                        {{ slot.time }}
                                    </p>
                                    <p class="font-mono text-[11px] uppercase">
                                        {{ slot.free ? 'Kosong' : 'Penuh' }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="mt-4 flex items-center justify-between border-t border-[#E2E8F0] pt-3 font-mono text-[11px] uppercase tracking-[0.14em] text-[#0052CC]"
                            >
                                <span>Lihat detail</span>
                                <svg
                                    class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 12h16m0 0l-6-6m6 6l-6 6"
                                    />
                                </svg>
                            </div>
                        </div>
                    </Link>
                </div>

                <p class="mt-3 text-right font-mono text-[11px] text-[#64748B]">
                    Foto lapangan: Wikimedia Commons (CC0 / CC BY-SA 4.0)
                </p>

                <div class="mt-8 flex justify-end">
                    <a
                        :href="bookingUrl"
                        class="inline-flex items-center gap-2 border-b-2 border-[#0052CC] pb-1 text-[15px] font-bold uppercase tracking-wide text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                    >
                        Booking sekarang
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 12h16m0 0l-6-6m6 6l-6 6"
                            />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Facilities -->
        <section
            id="fasilitas"
            class="scroll-mt-24 bg-[#0A192F] py-20 text-[#F8FAFC] sm:py-24"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="grid gap-8 border-b border-white/15 pb-8 lg:grid-cols-[1.35fr_1fr] lg:items-end"
                >
                    <div>
                        <p
                            class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#C6FF00]"
                        >
                            <span class="h-px w-8 bg-[#C6FF00]"></span>
                            Play the club
                        </p>
                        <h2
                            class="mt-4 text-4xl font-extrabold uppercase leading-[0.9] tracking-tight sm:text-6xl"
                        >
                            Fasilitas<br />
                            standar <span class="text-[#C6FF00]">klub.</span>
                        </h2>
                    </div>
                    <div class="lg:pb-2">
                        <p class="max-w-sm text-[15px] leading-relaxed text-[#94A3B8]">
                            Semua yang kamu butuhkan untuk main, berkembang, dan
                            bertanding. Dalam satu kompleks, dihubungkan selasar
                            tunggal.
                        </p>
                        <p
                            class="mt-4 font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Buka setiap hari · 07.00 – 23.00
                        </p>
                        <Link
                            href="/fasilitas"
                            class="mt-5 inline-flex items-center gap-2 border-b border-[#C6FF00] pb-1 font-mono text-[11px] uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:text-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                        >
                            Lihat detail fasilitas
                            <span aria-hidden="true">→</span>
                        </Link>
                    </div>
                </div>

                <dl class="grid grid-cols-2 border-b border-white/15 sm:grid-cols-4">
                    <div class="py-5 pr-4 sm:px-5">
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Fasilitas
                        </dt>
                        <dd class="mt-1 flex items-baseline gap-1.5">
                            <span class="text-4xl font-black tabular-nums">06</span>
                            <span class="font-mono text-[11px] uppercase text-[#C6FF00]"
                                >item</span
                            >
                        </dd>
                    </div>
                    <div
                        class="border-l border-white/10 py-5 pl-4 sm:px-5"
                    >
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Loker
                        </dt>
                        <dd class="mt-1 flex items-baseline gap-1.5">
                            <span class="text-4xl font-black tabular-nums">24</span>
                            <span class="font-mono text-[11px] uppercase text-[#C6FF00]"
                                >unit</span
                            >
                        </dd>
                    </div>
                    <div
                        class="border-t border-white/10 py-5 pr-4 sm:border-l sm:border-t-0 sm:px-5"
                    >
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Shower
                        </dt>
                        <dd class="mt-1 flex items-baseline gap-1.5">
                            <span class="text-4xl font-black tabular-nums">06</span>
                            <span class="font-mono text-[11px] uppercase text-[#C6FF00]"
                                >air panas</span
                            >
                        </dd>
                    </div>
                    <div
                        class="border-l border-t border-white/10 py-5 pl-4 sm:border-t-0 sm:px-5"
                    >
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Parkir
                        </dt>
                        <dd class="mt-1 flex items-baseline gap-1.5">
                            <span class="text-4xl font-black tabular-nums">80</span>
                            <span class="font-mono text-[11px] uppercase text-[#C6FF00]"
                                >slot</span
                            >
                        </dd>
                    </div>
                </dl>

                <div class="mt-10 grid gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <ul class="border-t border-white/15">
                            <li
                                v-for="(item, index) in facilities"
                                :key="item.code"
                            >
                                <button
                                    type="button"
                                    class="group flex w-full items-center gap-4 border-b border-white/15 px-2 py-4 text-left transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#C6FF00]"
                                    :class="
                                        activeFacility === index
                                            ? 'bg-[#C6FF00] text-[#0A192F]'
                                            : 'text-[#F8FAFC] hover:bg-white/5'
                                    "
                                    :aria-pressed="activeFacility === index"
                                    @click="activeFacility = index"
                                >
                                    <span
                                        class="w-6 shrink-0 font-mono text-[11px] tabular-nums"
                                        :class="
                                            activeFacility === index
                                                ? 'text-[#0A192F]/60'
                                                : 'text-[#C6FF00]'
                                        "
                                        aria-hidden="true"
                                        >{{ item.code }}</span
                                    >
                                    <span class="min-w-0 flex-1">
                                        <span
                                            class="block text-lg font-extrabold uppercase tracking-tight"
                                            >{{ item.name }}</span
                                        >
                                        <span
                                            class="mt-0.5 block truncate font-mono text-[11px] uppercase tracking-[0.16em]"
                                            :class="
                                                activeFacility === index
                                                    ? 'text-[#0A192F]/65'
                                                    : 'text-[#94A3B8]'
                                            "
                                            >{{ item.tagline }}</span
                                        >
                                    </span>
                                    <span
                                        class="shrink-0 font-mono text-[12px]"
                                        :class="
                                            activeFacility === index
                                                ? 'text-[#0A192F]'
                                                : 'text-white/30 group-hover:text-white/60'
                                        "
                                        aria-hidden="true"
                                        >{{ activeFacility === index ? '●' : '+' }}</span
                                    >
                                </button>
                            </li>
                        </ul>

                        <p
                            class="mt-5 max-w-md font-mono text-[11px] uppercase leading-relaxed tracking-[0.12em] text-white/60"
                        >
                            Pilih fasilitas untuk lihat detailnya. Semua area
                            bisa diakses dari selasar utama, termasuk kursi roda.
                        </p>

                        <div class="mt-8">
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                            >
                                Alur kunjungan · rata-rata 15 menit
                            </p>
                            <ol class="mt-2 border-t border-white/15">
                                <li
                                    v-for="step in [
                                        {
                                            time: '2 mnt',
                                            title: 'Check-in di resepsionis',
                                            detail: 'Sebut nama booking, ambil handuk dan kunci loker.',
                                        },
                                        {
                                            time: '5 mnt',
                                            title: 'Ganti & simpan tas',
                                            detail: 'Loker berkeypad di sisi selasar, shower di sebelahnya.',
                                        },
                                        {
                                            time: '8 mnt',
                                            title: 'Pemanasan di court',
                                            detail: 'Area stretching dan bola latihan ada sebelum pintu lapangan.',
                                        },
                                    ]"
                                    :key="step.title"
                                    class="flex items-baseline gap-4 border-b border-white/15 py-3"
                                >
                                    <span
                                        class="w-10 shrink-0 font-mono text-[11px] text-[#C6FF00]"
                                        >{{ step.time }}</span
                                    >
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[15px] font-semibold">
                                            {{ step.title }}
                                        </p>
                                        <p
                                            class="mt-0.5 font-mono text-[11px] uppercase leading-relaxed tracking-[0.1em] text-white/60"
                                        >
                                            {{ step.detail }}
                                        </p>
                                    </div>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="border border-white/15 bg-[#0D2138]">
                            <div
                                class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-2.5 font-mono text-[11px] uppercase tracking-[0.18em]"
                            >
                                <span class="text-white/60"
                                    >Fasilitas {{ facility.code }}</span
                                >
                                <span class="text-[#C6FF00]">Termasuk booking</span>
                            </div>

                            <figure>
                                <div class="bg-[#0A192F]">
                                    <img
                                        :key="facility.code"
                                        :src="facility.image"
                                        :alt="facility.alt"
                                        :width="facility.width"
                                        :height="facility.height"
                                        class="block h-56 w-full object-contain sm:h-64"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </div>
                                <figcaption
                                    class="border-y border-white/10 px-4 py-2 font-mono text-[10px] uppercase tracking-[0.12em] text-white/60"
                                >
                                    Fig. {{ facility.code }} — {{ facility.alt }}
                                </figcaption>
                            </figure>

                            <div class="p-5" aria-live="polite">
                                <h3
                                    class="text-2xl font-extrabold uppercase tracking-tight"
                                >
                                    {{ facility.name }}
                                </h3>
                                <p
                                    class="mt-2 text-[15px] leading-relaxed text-[#CBD5E1]"
                                >
                                    {{ facility.description }}
                                </p>

                                <dl class="mt-5 border-t border-white/10">
                                    <div
                                        v-for="spec in facility.specs"
                                        :key="spec.label"
                                        class="flex items-baseline justify-between gap-4 border-b border-white/10 py-2.5"
                                    >
                                        <dt
                                            class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/50"
                                        >
                                            {{ spec.label }}
                                        </dt>
                                        <dd
                                            class="text-right font-mono text-[11px] text-white"
                                        >
                                            {{ spec.value }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Complex plan + included list -->
                <div
                    class="mt-14 grid gap-10 border-t border-white/15 pt-10 lg:grid-cols-12 lg:gap-12"
                >
                    <div class="lg:col-span-7">
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Denah kompleks · skematik
                        </p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">
                            Satu selasar, semua dekat.
                        </h3>

                        <div
                            class="mt-5 border border-white/15 bg-[#0D2138] p-4 sm:p-6"
                        >
                            <svg
                                viewBox="0 0 640 380"
                                class="h-auto w-full"
                                role="img"
                                aria-label="Denah kompleks: enam lapangan di sisi barat, resepsionis, pro shop, loker, dan kafe di sisi timur, parkir di selatan, masuk dari tengah"
                            >
                                <rect
                                    x="1"
                                    y="1"
                                    width="638"
                                    height="378"
                                    fill="none"
                                    stroke="#FFFFFF"
                                    stroke-opacity="0.18"
                                />

                                <text
                                    x="24"
                                    y="20"
                                    class="font-mono"
                                    font-size="8"
                                    fill="#FFFFFF"
                                    fill-opacity="0.4"
                                    letter-spacing="1.5"
                                >
                                    LAPANGAN A–F
                                </text>

                                <g
                                    fill="#C6FF00"
                                    fill-opacity="0.04"
                                    stroke="#C6FF00"
                                    stroke-opacity="0.55"
                                >
                                    <rect x="24" y="28" width="112" height="96" />
                                    <rect x="150" y="28" width="112" height="96" />
                                    <rect x="276" y="28" width="112" height="96" />
                                    <rect x="24" y="138" width="112" height="96" />
                                    <rect x="150" y="138" width="112" height="96" />
                                    <rect x="276" y="138" width="112" height="96" />
                                </g>

                                <g
                                    stroke="#C6FF00"
                                    stroke-opacity="0.35"
                                    stroke-dasharray="3 3"
                                >
                                    <line x1="24" y1="76" x2="136" y2="76" />
                                    <line x1="150" y1="76" x2="262" y2="76" />
                                    <line x1="276" y1="76" x2="388" y2="76" />
                                    <line x1="24" y1="186" x2="136" y2="186" />
                                    <line x1="150" y1="186" x2="262" y2="186" />
                                    <line x1="276" y1="186" x2="388" y2="186" />
                                </g>

                                <g
                                    class="font-mono"
                                    font-size="10"
                                    fill="#C6FF00"
                                    letter-spacing="2"
                                >
                                    <text x="36" y="48">A</text>
                                    <text x="162" y="48">B</text>
                                    <text x="288" y="48">C</text>
                                    <text x="36" y="158">D</text>
                                    <text x="162" y="158">E</text>
                                    <text x="288" y="158">F</text>
                                </g>

                                <g
                                    fill="#FFFFFF"
                                    fill-opacity="0.03"
                                    stroke="#FFFFFF"
                                    stroke-opacity="0.25"
                                >
                                    <rect x="404" y="28" width="212" height="64" />
                                    <rect x="404" y="100" width="212" height="52" />
                                    <rect x="404" y="160" width="212" height="66" />
                                    <rect x="404" y="234" width="212" height="90" />
                                    <rect x="24" y="250" width="364" height="74" />
                                </g>

                                <g
                                    class="font-mono"
                                    font-size="8"
                                    fill="#FFFFFF"
                                    fill-opacity="0.72"
                                    letter-spacing="1.2"
                                >
                                    <text x="416" y="52">RESEPSIONIS</text>
                                    <text x="416" y="66" fill-opacity="0.35"
                                        >CHECK-IN · RENTAL</text
                                    >
                                    <text x="416" y="122">PRO SHOP</text>
                                    <text x="416" y="136" fill-opacity="0.35"
                                        >RAKET · BOLA · SEPATU</text
                                    >
                                    <text x="416" y="182">LOCKER + SHOWER</text>
                                    <text x="416" y="196" fill-opacity="0.35"
                                        >24 LOKER · 6 SHOWER</text
                                    >
                                    <text x="416" y="256">CAFE &amp; LOUNGE</text>
                                    <text x="416" y="270" fill-opacity="0.35"
                                        >40 KURSI · 07.00–23.00</text
                                    >
                                    <text x="36" y="270">PARKIR · 80 SLOT</text>
                                </g>

                                <g
                                    stroke="#FFFFFF"
                                    stroke-opacity="0.18"
                                    stroke-width="1"
                                >
                                    <line x1="56" y1="286" x2="96" y2="286" />
                                    <line x1="116" y1="286" x2="156" y2="286" />
                                    <line x1="176" y1="286" x2="216" y2="286" />
                                    <line x1="236" y1="286" x2="276" y2="286" />
                                    <line x1="296" y1="286" x2="336" y2="286" />
                                    <line x1="56" y1="308" x2="96" y2="308" />
                                    <line x1="116" y1="308" x2="156" y2="308" />
                                    <line x1="176" y1="308" x2="216" y2="308" />
                                    <line x1="236" y1="308" x2="276" y2="308" />
                                    <line x1="296" y1="308" x2="336" y2="308" />
                                </g>

                                <g
                                    stroke="#C6FF00"
                                    stroke-opacity="0.7"
                                    stroke-width="1"
                                >
                                    <line x1="206" y1="356" x2="206" y2="330" />
                                    <line x1="200" y1="336" x2="206" y2="330" />
                                    <line x1="212" y1="336" x2="206" y2="330" />
                                </g>
                                <text
                                    x="206"
                                    y="372"
                                    text-anchor="middle"
                                    class="font-mono"
                                    font-size="8"
                                    fill="#C6FF00"
                                    letter-spacing="1.5"
                                >
                                    MASUK
                                </text>

                                <text
                                    x="420"
                                    y="346"
                                    class="font-mono"
                                    font-size="8"
                                    fill="#FFFFFF"
                                    fill-opacity="0.35"
                                    letter-spacing="1.2"
                                >
                                    SELASAR UTAMA
                                </text>
                            </svg>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.18em] text-white/50"
                        >
                            Sudah termasuk
                        </p>
                        <h3 class="mt-1 text-2xl font-black tracking-tight">
                            Tanpa biaya tambahan.
                        </h3>

                        <ul
                            class="mt-5 grid grid-cols-1 border-t border-white/15 sm:grid-cols-2 sm:gap-x-8"
                        >
                            <li
                                v-for="(item, index) in [
                                    'Handuk bersih',
                                    'Loker berkeypad',
                                    'Wi-Fi seluruh area',
                                    'Air minum isi ulang',
                                    'Parkir gratis',
                                    'Bola latihan',
                                    'Shower air panas',
                                    'Akses kursi roda',
                                ]"
                                :key="item"
                                class="flex items-baseline gap-3 border-b border-white/15 py-2.5"
                            >
                                <span
                                    class="font-mono text-[11px] tabular-nums text-[#C6FF00]"
                                    aria-hidden="true"
                                    >{{ String(index + 1).padStart(2, '0') }}</span
                                >
                                <span class="text-[15px] text-[#E2E8F0]">{{
                                    item
                                }}</span>
                            </li>
                        </ul>

                        <div class="mt-6 border-l-2 border-[#C6FF00] pl-4">
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/50"
                            >
                                Butuh sesuatu?
                            </p>
                            <p class="mt-1 max-w-sm text-[15px] leading-relaxed text-[#CBD5E1]">
                                Resepsionis buka 07.00–23.00 dan bisa membantu
                                sewa alat, jadwal coach, atau kehilangan barang.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promo -->
        <section
            id="harga"
            class="scroll-mt-24 bg-[#F8FAFC] py-20 sm:py-24"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div>
                    <p
                        class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                    >
                        Promo & paket
                    </p>
                    <h2
                        class="mt-2 text-[28px] font-extrabold uppercase leading-tight tracking-tight sm:text-[36px]"
                    >
                        Main lebih sering, bayar lebih sedikit
                    </h2>
                </div>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <article
                        v-for="promo in promos"
                        :key="promo.title"
                        class="relative flex flex-col justify-between overflow-hidden p-8 sm:p-10"
                        :class="
                            promo.accent === 'navy'
                                ? 'bg-[#0A192F] text-[#F8FAFC]'
                                : 'border border-[#C6FF00] bg-[#C6FF00] text-[#0A192F]'
                        "
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.22em]"
                                :class="
                                    promo.accent === 'navy'
                                        ? 'text-[#C6FF00]'
                                        : 'text-[#0A192F]/70'
                                "
                            >
                                {{ promo.eyebrow }}
                            </p>
                            <h3
                                class="mt-3 max-w-sm text-[28px] font-extrabold uppercase leading-tight tracking-tight sm:text-4xl"
                            >
                                {{ promo.title }}
                            </h3>
                            <p
                                class="mt-3 max-w-md text-[15px] leading-relaxed"
                                :class="
                                    promo.accent === 'navy'
                                        ? 'text-[#CBD5E1]'
                                        : 'text-[#0A192F]/80'
                                "
                            >
                                {{ promo.description }}
                            </p>
                        </div>

                        <div
                            class="mt-8 flex items-center justify-between gap-4 border-t pt-5"
                            :class="
                                promo.accent === 'navy'
                                    ? 'border-white/15'
                                    : 'border-[#0A192F]/20'
                            "
                        >
                            <span
                                class="font-mono text-[11px] uppercase tracking-[0.18em] opacity-70"
                                >Syarat & ketentuan berlaku</span
                            >
                            <a
                                :href="bookingUrl"
                                class="inline-flex items-center gap-2 text-[15px] font-bold uppercase tracking-wide underline decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2"
                                :class="
                                    promo.accent === 'navy'
                                        ? 'focus-visible:ring-[#C6FF00] focus-visible:ring-offset-[#0A192F]'
                                        : 'focus-visible:ring-[#0A192F] focus-visible:ring-offset-[#C6FF00]'
                                "
                            >
                                {{ promo.cta }}
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Location & contact -->
        <section
            id="tentang"
            class="scroll-mt-24 border-t border-[#E2E8F0] bg-[#F8FAFC] py-20 sm:py-24"
        >
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#0052CC]"
                        >
                            Lokasi & kontak
                        </p>
                        <h2
                            class="mt-2 text-[28px] font-extrabold uppercase leading-tight tracking-tight sm:text-[36px]"
                        >
                            Mampir, main, atau tanya dulu
                        </h2>

                        <dl class="mt-8 space-y-6">
                            <div class="flex gap-4">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#EFF4FF] text-[#0052CC]"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"
                                        />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </span>
                                <div>
                                    <dt
                                        class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#64748B]"
                                    >
                                        Alamat
                                    </dt>
                                    <dd class="mt-1 text-[15px] font-semibold">
                                        {{ contact.address }}
                                    </dd>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#EFF4FF] text-[#0052CC]"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="9" />
                                        <path
                                            stroke-linecap="round"
                                            d="M12 7v5l3 2"
                                        />
                                    </svg>
                                </span>
                                <div>
                                    <dt
                                        class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#64748B]"
                                    >
                                        Jam operasional
                                    </dt>
                                    <dd
                                        v-for="row in hours"
                                        :key="row.day"
                                        class="mt-1 text-[15px] font-semibold"
                                    >
                                        {{ row.day }} ·
                                        <span class="font-normal text-[#475569]">{{
                                            row.time
                                        }}</span>
                                    </dd>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#EFF4FF] text-[#0052CC]"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M21 15.5a2 2 0 01-2 2c-7.7 0-14-6.3-14-14a2 2 0 012-2h2.5a1 1 0 011 .86l.5 3a1 1 0 01-.4 1L9 7.9a12 12 0 006.1 6.1l1.5-1.6a1 1 0 011-.4l3 .5a1 1 0 01.86 1z"
                                        />
                                    </svg>
                                </span>
                                <div>
                                    <dt
                                        class="font-mono text-[11px] uppercase tracking-[0.18em] text-[#64748B]"
                                    >
                                        Reservasi
                                    </dt>
                                    <dd class="mt-1 text-[15px] font-semibold">
                                        {{ contact.phone }}
                                    </dd>
                                </div>
                            </div>
                        </dl>

                        <a
                            :href="contact.whatsapp"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-8 inline-flex items-center gap-3 bg-[#0052CC] px-6 py-4 text-[15px] font-bold uppercase tracking-wide text-white transition-colors hover:bg-[#0047B3] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2"
                        >
                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                aria-hidden="true"
                            >
                                <path
                                    d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18a8 8 0 01-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1112 20zm4.5-5.7c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 01-1.9-1.2 7.2 7.2 0 01-1.3-1.7c-.1-.2 0-.4.1-.5l.4-.4.3-.5v-.5l-.8-1.9c-.2-.5-.4-.4-.5-.4h-.5a1 1 0 00-.7.3 3 3 0 00-1 2.2 5.3 5.3 0 001.1 2.8 12 12 0 004.6 4c1.5.6 2 .6 2.6.5a2.2 2.2 0 001.4-1 1.7 1.7 0 00.1-1z"
                                />
                            </svg>
                            Chat WhatsApp admin
                        </a>
                    </div>

                    <figure class="border border-[#E2E8F0] bg-white">
                        <div
                            class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] px-4 py-2.5 font-mono text-[11px] uppercase tracking-[0.16em] text-[#64748B]"
                        >
                            <span>Peta lokasi</span>
                            <a
                                :href="contact.mapsUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-semibold text-[#0052CC] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC]"
                            >
                                Buka di Google Maps →
                            </a>
                        </div>
                        <div class="h-72 w-full p-2 sm:h-80">
                            <iframe
                                :src="contact.maps"
                                title="Lokasi PadelSync Arena di Google Maps"
                                class="h-full w-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section id="turnamen" class="scroll-mt-24 bg-[#0A192F]">
            <div class="relative overflow-hidden">
                <img
                    src="https://images.pexels.com/photos/40775997/pexels-photo-40775997.jpeg?auto=compress&cs=tinysrgb&w=2000"
                    alt="Lapangan padel biru dengan bola dan bayangan tajam"
                    class="absolute inset-0 h-full w-full object-cover"
                    loading="lazy"
                    decoding="async"
                />
                <div
                    class="absolute inset-0 bg-gradient-to-r from-[#0A192F]/95 via-[#0A192F]/70 to-transparent"
                    aria-hidden="true"
                ></div>

                <div
                    class="relative mx-auto w-full px-4 py-20 sm:px-6 sm:py-24 lg:px-8 lg:py-28"
                >
                    <div class="max-w-xl text-[#F8FAFC]">
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.22em] text-[#C6FF00]"
                        >
                            See you on court
                        </p>
                        <h2
                            class="mt-3 text-[32px] font-extrabold uppercase leading-[0.95] tracking-tight sm:text-5xl"
                        >
                            Lihat kamu di <span class="text-[#C6FF00]">lapangan.</span>
                        </h2>
                        <p class="mt-4 max-w-md text-[15px] leading-relaxed text-[#CBD5E1]">
                            Pertandingan seru. Suasana yang tepat. Komunitas yang
                            makin kuat. Booking lapanganmu hari ini.
                        </p>
                        <a
                            :href="bookingUrl"
                            class="mt-6 inline-flex items-center gap-3 bg-[#C6FF00] px-6 py-4 text-[15px] font-bold uppercase tracking-wide text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                        >
                            Pesan sekarang
                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 12h16m0 0l-6-6m6 6l-6 6"
                                />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <PublicFooter />
    </div>
</template>

<style>
.home-shell {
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

.home-shell h1,
.home-shell h2,
.home-shell h3 {
    font-family:
        'Plus Jakarta Sans',
        'Inter',
        ui-sans-serif,
        system-ui,
        sans-serif;
}
</style>
