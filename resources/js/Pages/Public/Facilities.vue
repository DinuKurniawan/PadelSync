<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { facilities } from '@/data/facilities';
import { defaultRules } from '@/data/site-content';

const props = defineProps({
    content: { type: Object, default: () => ({}) },
});

const facilityList = computed(() =>
    facilities.map((facility) => {
        const override = (props.content.facilities?.items ?? []).find(
            (item) => item.code === facility.code,
        );

        return override ? { ...facility, ...override } : facility;
    }),
);

const rules = computed(() =>
    (props.content.rules?.items?.length ? props.content.rules.items : defaultRules).map(
        (rule) => rule.title,
    ),
);

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.user));
const bookingUrl = computed(() =>
    isLoggedIn.value ? route('dashboard') : route('register'),
);

const whatsappUrl =
    'https://wa.me/6281234567890?text=Halo%20PadelSync%2C%20saya%20mau%20tanya%20fasilitas.';

const facts = [
    { value: '06', label: 'Fasilitas', unit: 'area' },
    { value: '06', label: 'Lapangan', unit: 'unit' },
    { value: '24', label: 'Loker', unit: 'berkeypad' },
    { value: '40', label: 'Kursi', unit: 'kafe' },
    { value: '80', label: 'Parkir', unit: 'slot' },
    { value: '07–23', label: 'Jam buka', unit: 'tiap hari' },
];

const today = new Date().getDay();
const hours = [
    {
        key: 'weekday',
        label: 'Senin – Jumat',
        time: '07.00 – 23.00',
        note: 'Off-peak 09.00 – 15.00',
        days: [1, 2, 3, 4, 5],
    },
    {
        key: 'sat',
        label: 'Sabtu',
        time: '07.00 – 23.00',
        note: 'Peak sepanjang hari',
        days: [6],
    },
    {
        key: 'sun',
        label: 'Minggu',
        time: '07.00 – 22.00',
        note: 'Akademi junior 08.00 – 10.00',
        days: [0],
    },
    {
        key: 'holiday',
        label: 'Hari libur nasional',
        time: '08.00 – 22.00',
        note: 'Jadwal menyusul via WhatsApp',
        days: [],
    },
];

const arrival = [
    { label: 'Mobil & motor', value: '80 slot, gratis untuk pemain' },
    { label: 'TransJakarta', value: 'Halte terdekat ± 600 m' },
    { label: 'MRT', value: '± 1,2 km dari stasiun' },
    { label: 'Ojek online', value: 'Titik turun di gerbang utama' },
];
</script>

<template>
    <Head title="Fasilitas standar klub" />

    <div class="facilities-shell min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Hero -->
            <section class="bg-[#0A192F] text-[#F8FAFC]">
                <div class="mx-auto grid max-w-7xl lg:grid-cols-12">
                    <div
                        class="px-4 pt-10 pb-12 sm:px-6 lg:col-span-7 lg:px-8 lg:pt-14 lg:pb-16"
                    >
                        <nav
                            aria-label="Breadcrumb"
                            class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-[0.14em] text-white/50"
                        >
                            <Link href="/" class="hover:text-[#C6FF00]">Beranda</Link>
                            <span aria-hidden="true">/</span>
                            <span class="text-[#C6FF00]">Fasilitas</span>
                        </nav>

                        <p
                            class="mt-8 flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-[#C6FF00]"
                        >
                            <span class="h-px w-8 bg-[#C6FF00]"></span>
                            Play the club · Jakarta Selatan
                        </p>

                        <h1
                            class="mt-4 text-[clamp(2.25rem,6vw,4.5rem)] font-extrabold uppercase leading-[1.02] tracking-[-0.03em]"
                        >
                            Fasilitas<br />
                            standar <span class="text-[#C6FF00]">klub.</span>
                        </h1>
                        <p
                            class="mt-3 font-serif text-[clamp(1.25rem,2.4vw,1.75rem)] italic leading-snug text-[#C6FF00]"
                        >
                            enam area, satu selasar.
                        </p>

                        <p class="mt-6 max-w-md text-base leading-relaxed text-[#CBD5E1]">
                            Semua yang kamu butuhkan untuk main, berkembang, dan
                            bertanding ada di dalam satu kompleks — tanpa perlu
                            pindah tempat.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <Link
                                :href="bookingUrl"
                                class="inline-flex items-center gap-2 bg-[#C6FF00] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                            >
                                Pesan lapangan
                                <span aria-hidden="true">→</span>
                            </Link>
                            <a
                                href="#indeks"
                                class="inline-flex items-center gap-2 border border-white/25 px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-[#F8FAFC] transition-colors hover:border-[#C6FF00] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                            >
                                Lihat fasilitas
                                <span aria-hidden="true">↓</span>
                            </a>
                        </div>
                    </div>

                    <div
                        class="border-t border-white/10 px-4 py-8 sm:px-6 lg:col-span-5 lg:flex lg:items-center lg:border-t-0 lg:border-l lg:px-0 lg:py-0"
                    >
                        <figure class="w-full">
                            <img
                                src="/images/court-indoor.avif"
                                alt="Lapangan padel indoor PadelSync dengan turf biru, dinding kaca, dan area tunggu bean bag"
                                width="960"
                                height="636"
                                class="block h-auto w-full border border-white/15 object-contain lg:border-0"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-3 flex flex-wrap justify-between gap-2 border-t border-white/15 pt-2 font-mono text-[11px] uppercase tracking-[0.12em] text-white/50 lg:mt-0 lg:border-t-0 lg:bg-[#C6FF00] lg:px-5 lg:py-3 lg:text-[#0A192F]"
                            >
                                <span>Fig. 00 — Kompleks PadelSync, sisi barat</span>
                                <span class="hidden lg:inline">6 lapangan · 1 standar</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <!-- Facts -->
                <dl
                    class="grid grid-cols-2 gap-px border-t border-white/10 bg-white/10 sm:grid-cols-3 lg:grid-cols-6"
                >
                    <div
                        v-for="fact in facts"
                        :key="fact.label"
                        class="bg-[#0D2138] px-5 py-5 sm:px-6"
                    >
                        <dt
                            class="font-mono text-[11px] uppercase tracking-[0.14em] text-white/55"
                        >
                            {{ fact.label }}
                        </dt>
                        <dd class="mt-1 flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
                            <span
                                class="whitespace-nowrap text-2xl font-extrabold tabular-nums text-[#F8FAFC]"
                                >{{ fact.value }}</span
                            >
                            <span
                                class="font-mono text-[11px] uppercase tracking-[0.08em] text-[#C6FF00]"
                                >{{ fact.unit }}</span
                            >
                        </dd>
                    </div>
                </dl>
            </section>

            <div class="bg-[#F8FAFC]">
                <!-- Index -->
                <nav
                    id="indeks"
                    aria-label="Indeks fasilitas"
                    class="sticky top-[72px] z-40 scroll-mt-[72px] border-b border-[#E2E8F0] bg-[#F8FAFC]/95 backdrop-blur"
                >
                    <ul
                        class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-4 [scrollbar-width:none] sm:px-6 lg:px-8 [&::-webkit-scrollbar]:hidden"
                    >
                        <li v-for="f in facilityList" :key="f.code" class="shrink-0">
                            <a
                                :href="'#f-' + f.code"
                                class="flex items-center gap-2 border-b-2 border-transparent px-3 py-3 font-mono text-xs uppercase tracking-[0.12em] text-[#64748B] transition-colors hover:border-[#0052CC] hover:text-[#0F172A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0052CC]"
                            >
                                <span class="text-[#0052CC]" aria-hidden="true">{{
                                    f.code
                                }}</span>
                                <span class="whitespace-nowrap">{{ f.name }}</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- Entries -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <article
                        v-for="(facility, index) in facilityList"
                        :id="'f-' + facility.code"
                        :key="facility.code"
                        class="scroll-mt-[136px] border-b border-[#E2E8F0] py-10 last:border-b-0 lg:py-14"
                    >
                        <div
                            class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-10"
                        >
                            <figure
                                class="lg:col-span-4"
                                :class="index % 2 === 1 ? 'lg:order-2' : ''"
                            >
                                <div class="overflow-hidden border border-[#E2E8F0]">
                                    <img
                                        :src="facility.image"
                                        :alt="facility.alt"
                                        :width="facility.width"
                                        :height="facility.height"
                                        class="block h-auto w-full object-contain"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </div>
                                <figcaption
                                    class="mt-2 flex flex-wrap justify-between gap-2 border-t border-[#E2E8F0] pt-2 font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                                >
                                    <span>Fig. {{ facility.code }} — {{ facility.caption }}</span>
                                    <span class="hidden sm:inline">Termasuk booking</span>
                                </figcaption>
                            </figure>

                            <div
                                class="lg:col-span-8"
                                :class="index % 2 === 1 ? 'lg:order-1' : ''"
                            >
                                <div
                                    class="flex items-baseline gap-4 border-b border-[#0F172A] pb-3"
                                >
                                    <span
                                        class="font-mono text-xs tracking-[0.18em] text-[#0052CC]"
                                        aria-hidden="true"
                                        >{{ facility.code }}</span
                                    >
                                    <h2
                                        class="text-2xl font-bold uppercase leading-tight tracking-tight sm:text-3xl"
                                    >
                                        {{ facility.name }}
                                    </h2>
                                </div>

                                <p
                                    class="mt-3 font-serif text-lg italic leading-snug text-[#0052CC]"
                                >
                                    {{ facility.tagline }}
                                </p>
                                <p class="mt-4 max-w-xl text-base leading-relaxed text-[#334155]">
                                    {{ facility.description }}
                                </p>
                                <p class="mt-3 max-w-xl text-base leading-relaxed text-[#64748B]">
                                    {{ facility.detail }}
                                </p>

                                <div class="mt-7 grid gap-7 sm:grid-cols-2">
                                    <dl class="border-t border-[#0F172A]">
                                        <div
                                            v-for="spec in facility.specs"
                                            :key="spec.label"
                                            class="flex items-baseline justify-between gap-3 border-b border-[#E2E8F0] py-2.5"
                                        >
                                            <dt
                                                class="font-mono text-[11px] uppercase tracking-[0.12em] text-[#64748B]"
                                            >
                                                {{ spec.label }}
                                            </dt>
                                            <dd
                                                class="text-right font-mono text-[13px] text-[#0F172A]"
                                            >
                                                {{ spec.value }}
                                            </dd>
                                        </div>
                                    </dl>

                                    <div>
                                        <p
                                            class="border-t border-[#0F172A] pt-2.5 font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                                        >
                                            Termasuk
                                        </p>
                                        <ul class="space-y-2">
                                            <li
                                                v-for="item in facility.includes"
                                                :key="item"
                                                class="flex gap-2.5 border-b border-[#E2E8F0] pb-2 text-[15px] leading-snug text-[#334155]"
                                            >
                                                <span
                                                    class="font-mono text-[#0052CC]"
                                                    aria-hidden="true"
                                                    >+</span
                                                >
                                                <span>{{ item }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Practical info -->
            <section class="bg-[#0A192F] text-[#F8FAFC]">
                <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                    <div
                        class="grid gap-6 border-b border-white/15 pb-8 lg:grid-cols-[1.35fr_1fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-[#C6FF00]"
                            >
                                <span class="h-px w-8 bg-[#C6FF00]"></span>
                                Sebelum datang
                            </p>
                            <h2
                                class="mt-4 text-3xl font-bold uppercase leading-tight tracking-tight sm:text-4xl"
                            >
                                Dari parkir<br />
                                sampai keluar.
                            </h2>
                        </div>
                        <p class="text-base leading-relaxed text-[#94A3B8] lg:pb-2">
                            Semua area berada di satu lantai dan tersambung
                            selasar. Resepsionis jadi satu-satunya tempat yang
                            perlu kamu cari.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-10 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-5">
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.16em] text-white/55"
                            >
                                Jam operasional
                            </p>
                            <table class="mt-3 w-full border-collapse text-left">
                                <caption class="sr-only">
                                    Jam operasional PadelSync per hari
                                </caption>
                                <tbody>
                                    <tr
                                        v-for="slot in hours"
                                        :key="slot.key"
                                        class="border-b border-white/10"
                                        :class="
                                            slot.days.includes(today)
                                                ? 'bg-white/[0.06]'
                                                : ''
                                        "
                                    >
                                        <th
                                            scope="row"
                                            class="py-3 pl-2 pr-3 align-top text-[15px] font-semibold text-[#F8FAFC]"
                                        >
                                            {{ slot.label }}
                                            <span
                                                v-if="slot.days.includes(today)"
                                                class="ml-2 font-mono text-[11px] uppercase tracking-[0.1em] text-[#C6FF00]"
                                                >hari ini</span
                                            >
                                            <span
                                                class="mt-0.5 block font-mono text-[10px] font-normal uppercase tracking-[0.08em] text-white/50"
                                                >{{ slot.note }}</span
                                            >
                                        </th>
                                        <td
                                            class="whitespace-nowrap py-3 pl-3 pr-2 text-right align-top font-mono text-[13px] tabular-nums text-[#F8FAFC]"
                                        >
                                            {{ slot.time }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <p
                                class="mt-4 font-mono text-[11px] uppercase leading-relaxed tracking-[0.08em] text-white/50"
                            >
                                Slot terakhir 60 menit sebelum tutup.
                            </p>
                        </div>

                        <div class="lg:col-span-4">
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.16em] text-white/55"
                            >
                                Aturan di lapangan
                            </p>
                            <ol class="mt-3 border-t border-white/15">
                                <li
                                    v-for="(rule, index) in rules"
                                    :key="rule"
                                    class="flex gap-3 border-b border-white/10 py-2.5 text-[15px] leading-snug text-[#E2E8F0]"
                                >
                                    <span
                                        class="font-mono text-[11px] tabular-nums text-[#C6FF00]"
                                        aria-hidden="true"
                                        >{{
                                            String(index + 1).padStart(2, '0')
                                        }}</span
                                    >
                                    <span>{{ rule }}</span>
                                </li>
                            </ol>
                        </div>

                        <div class="lg:col-span-3">
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.16em] text-white/55"
                            >
                                Cara sampai
                            </p>
                            <dl class="mt-3 border-t border-white/15">
                                <div
                                    v-for="item in arrival"
                                    :key="item.label"
                                    class="border-b border-white/10 py-2.5"
                                >
                                    <dt
                                        class="font-mono text-[11px] uppercase tracking-[0.1em] text-white/50"
                                    >
                                        {{ item.label }}
                                    </dt>
                                    <dd
                                        class="mt-0.5 text-[15px] leading-snug text-[#E2E8F0]"
                                    >
                                        {{ item.value }}
                                    </dd>
                                </div>
                            </dl>
                            <a
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex items-center gap-2 border-b border-[#C6FF00] pb-1 font-mono text-xs uppercase tracking-[0.14em] text-[#C6FF00] transition-colors hover:text-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                            >
                                Tanya resepsionis
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Booking -->
            <section class="bg-[#C6FF00] text-[#0A192F]">
                <div
                    class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-14 sm:px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8"
                >
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em]">
                            Booking 07.00 – 23.00
                        </p>
                        <h2
                            class="mt-3 text-3xl font-extrabold uppercase leading-tight tracking-tight sm:text-5xl"
                        >
                            Datang, main,<br />
                            semua siap.
                        </h2>
                        <p class="mt-4 max-w-md text-base leading-relaxed">
                            Handuk, loker, dan bola sudah termasuk di setiap
                            booking. Tinggal bawa raket — atau sewa di meja
                            depan.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link
                            :href="bookingUrl"
                            class="bg-[#0A192F] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                        >
                            Pesan lapangan
                        </Link>
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="border border-[#0A192F] px-6 py-3 text-xs font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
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
.facilities-shell {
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

.facilities-shell h1,
.facilities-shell h2,
.facilities-shell h3 {
    font-family:
        'Plus Jakarta Sans',
        'Inter',
        ui-sans-serif,
        system-ui,
        sans-serif;
}
</style>
