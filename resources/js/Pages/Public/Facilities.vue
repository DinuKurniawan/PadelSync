<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { facilities } from '@/data/facilities';
import { defaultFacilities, defaultRules } from '@/data/site-content';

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
    <div class="flex min-h-screen flex-col bg-[#0A192F]">
        <Head title="Fasilitas standar klub" />
        <PublicNavbar />

        <main class="flex-1">
            <!-- Hero -->
            <section class="border-b border-white/10">
                <div class="mx-auto max-w-none px-4 pt-10 sm:px-6 sm:pt-14 lg:px-8">
                    <p
                        class="flex flex-wrap items-center gap-2 font-mono text-[9px] uppercase tracking-[0.2em] text-white/45"
                    >
                        <Link href="/" class="hover:text-[#C6FF00]">Beranda</Link>
                        <span aria-hidden="true">/</span>
                        <span class="text-[#C6FF00]">Fasilitas</span>
                    </p>

                    <div
                        class="mt-8 grid gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-[#C6FF00]"
                            >
                                <span class="h-px w-8 bg-[#C6FF00]"></span>
                                Play the club
                            </p>
                            <h1
                                class="mt-4 text-[clamp(2.75rem,7vw,5.5rem)] font-extrabold uppercase leading-[0.86] tracking-tight text-[#F8FAFC]"
                            >
                                Fasilitas<br />
                                standar <span class="text-[#C6FF00]">klub.</span>
                            </h1>
                        </div>
                        <div class="border-l border-white/15 pl-5 lg:pb-4">
                            <p class="max-w-sm text-sm leading-relaxed text-[#CBD5E1]">
                                Enam area, satu selasar. Semua yang kamu butuhkan
                                untuk main, berkembang, dan bertanding ada di
                                dalam satu kompleks — tanpa perlu pindah tempat.
                            </p>
                            <p
                                class="mt-4 font-mono text-[10px] uppercase leading-relaxed tracking-[0.16em] text-[#94A3B8]"
                            >
                                Jakarta Selatan · buka 07.00 – 23.00
                            </p>
                        </div>
                    </div>
                </div>

                <figure
                    class="mx-auto mt-10 max-w-none px-4 pb-10 sm:px-6 sm:pb-14 lg:px-8"
                >
                    <img
                        src="/images/court-indoor.avif"
                        alt="Lapangan padel indoor PadelSync dengan turf biru, dinding kaca, dan area tunggu bean bag"
                        width="960"
                        height="636"
                        class="block h-auto w-full border border-white/15"
                        loading="eager"
                        decoding="async"
                    />
                    <figcaption
                        class="mt-2 flex flex-wrap justify-between gap-2 border-t border-white/15 pt-2 font-mono text-[9px] uppercase tracking-[0.14em] text-white/45"
                    >
                        <span>Fig. 00 — Kompleks PadelSync, sisi barat</span>
                        <span>6 lapangan · 1 standar permukaan</span>
                    </figcaption>
                </figure>
            </section>

            <!-- Facts -->
            <section class="border-b border-white/10 bg-[#0D2138]">
                <dl
                    class="mx-auto grid max-w-none grid-cols-2 gap-px bg-white/10 sm:grid-cols-3 lg:grid-cols-6"
                >
                    <div
                        v-for="fact in facts"
                        :key="fact.label"
                        class="bg-[#0D2138] px-5 py-5 sm:px-6"
                    >
                        <dt
                            class="font-mono text-[9px] uppercase tracking-[0.18em] text-white/50"
                        >
                            {{ fact.label }}
                        </dt>
                        <dd class="mt-1 flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5">
                            <span
                                class="whitespace-nowrap text-3xl font-black tabular-nums text-[#F8FAFC]"
                                >{{ fact.value }}</span
                            >
                            <span
                                class="font-mono text-[9px] uppercase tracking-[0.1em] text-[#C6FF00]"
                                >{{ fact.unit }}</span
                            >
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Index -->
            <nav
                aria-label="Indeks fasilitas"
                class="sticky top-[72px] z-40 border-b border-white/10 bg-[#0A192F]/95 backdrop-blur"
            >
                <ul
                    class="mx-auto flex max-w-none gap-1 overflow-x-auto px-4 [scrollbar-width:none] sm:px-6 lg:px-8 [&::-webkit-scrollbar]:hidden"
                >
                    <li v-for="f in facilityList" :key="f.code" class="shrink-0">
                        <a
                            :href="'#f-' + f.code"
                            class="flex items-center gap-2 px-3 py-3 font-mono text-[10px] uppercase tracking-[0.14em] text-[#94A3B8] transition-colors hover:text-[#F8FAFC] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#C6FF00]"
                        >
                            <span class="text-[#C6FF00]" aria-hidden="true">{{
                                f.code
                            }}</span>
                            <span class="whitespace-nowrap">{{ f.name }}</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Entries -->
            <div class="mx-auto max-w-none px-4 sm:px-6 lg:px-8">
                <article
                    v-for="(facility, index) in facilityList"
                    :id="'f-' + facility.code"
                    :key="facility.code"
                    class="scroll-mt-[150px] border-b border-white/15 py-12 last:border-b-0 lg:py-16"
                >
                    <div
                        class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12"
                    >
                        <div
                            class="lg:col-span-5"
                            :class="index % 2 === 1 ? 'lg:order-2' : ''"
                        >
                            <figure>
                                <img
                                    :src="facility.image"
                                    :alt="facility.alt"
                                    :width="facility.width"
                                    :height="facility.height"
                                    class="block h-auto w-full border border-white/15 bg-[#0D2138]"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <figcaption
                                    class="mt-2 border-t border-white/10 pt-2 font-mono text-[9px] uppercase leading-relaxed tracking-[0.14em] text-white/45"
                                >
                                    Fig. {{ facility.code }} — {{ facility.caption }}
                                </figcaption>
                            </figure>
                        </div>

                        <div
                            class="lg:col-span-7"
                            :class="index % 2 === 1 ? 'lg:order-1' : ''"
                        >
                            <div class="flex items-baseline gap-4">
                                <span
                                    class="font-mono text-[11px] tracking-[0.2em] text-[#C6FF00]"
                                    aria-hidden="true"
                                    >{{ facility.code }}</span
                                >
                                <h2
                                    class="text-3xl font-extrabold uppercase leading-none tracking-tight text-[#F8FAFC] sm:text-4xl"
                                >
                                    {{ facility.name }}
                                </h2>
                            </div>

                            <p class="mt-4 text-sm italic text-[#C6FF00]">
                                {{ facility.tagline }}
                            </p>
                            <p
                                class="mt-4 max-w-xl text-sm leading-relaxed text-[#CBD5E1]"
                            >
                                {{ facility.description }}
                            </p>
                            <p
                                class="mt-3 max-w-xl text-sm leading-relaxed text-[#94A3B8]"
                            >
                                {{ facility.detail }}
                            </p>

                            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                <dl class="border-t border-white/15">
                                    <div
                                        v-for="spec in facility.specs"
                                        :key="spec.label"
                                        class="flex items-baseline justify-between gap-3 border-b border-white/10 py-2.5"
                                    >
                                        <dt
                                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-white/50"
                                        >
                                            {{ spec.label }}
                                        </dt>
                                        <dd
                                            class="text-right font-mono text-[11px] text-[#F8FAFC]"
                                        >
                                            {{ spec.value }}
                                        </dd>
                                    </div>
                                </dl>

                                <div>
                                    <p
                                        class="font-mono text-[9px] uppercase tracking-[0.18em] text-white/50"
                                    >
                                        Termasuk
                                    </p>
                                    <ul class="mt-2.5 space-y-2">
                                        <li
                                            v-for="item in facility.includes"
                                            :key="item"
                                            class="flex gap-2.5 text-[13px] leading-snug text-[#E2E8F0]"
                                        >
                                            <span
                                                class="font-mono text-[#C6FF00]"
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

            <!-- Practical info -->
            <section class="bg-[#F8FAFC] text-[#0F172A]">
                <div
                    class="mx-auto max-w-none px-4 py-16 sm:px-6 sm:py-20 lg:px-8"
                >
                    <div
                        class="grid gap-6 border-b border-[#E2E8F0] pb-8 lg:grid-cols-[1.3fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                Sebelum datang
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.92] tracking-tight sm:text-5xl"
                            >
                                Dari parkir<br />
                                sampai keluar.
                            </h2>
                        </div>
                        <p
                            class="text-sm leading-relaxed text-[#475569] lg:pb-1"
                        >
                            Semua area berada di satu lantai dan tersambung
                            selasar. Resepsionis jadi satu-satunya tempat yang
                            perlu kamu cari.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-10 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-5">
                            <p
                                class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B]"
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
                                        class="border-b border-[#E2E8F0]"
                                        :class="
                                            slot.days.includes(today)
                                                ? 'bg-[#EFF4FF]'
                                                : ''
                                        "
                                    >
                                        <th
                                            scope="row"
                                            class="py-3 pl-2 pr-3 align-top text-[13px] font-semibold"
                                        >
                                            {{ slot.label }}
                                            <span
                                                v-if="slot.days.includes(today)"
                                                class="ml-2 font-mono text-[9px] uppercase tracking-[0.12em] text-[#0052CC]"
                                                >hari ini</span
                                            >
                                            <span
                                                class="mt-0.5 block font-mono text-[9px] uppercase font-normal tracking-[0.1em] text-[#64748B]"
                                                >{{ slot.note }}</span
                                            >
                                        </th>
                                        <td
                                            class="whitespace-nowrap py-3 pl-3 pr-2 text-right align-top font-mono text-[11px] tabular-nums text-[#0F172A]"
                                        >
                                            {{ slot.time }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <p
                                class="mt-4 font-mono text-[9px] uppercase leading-relaxed tracking-[0.1em] text-[#64748B]"
                            >
                                Slot terakhir 60 menit sebelum tutup.
                            </p>
                        </div>

                        <div class="lg:col-span-4">
                            <p
                                class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B]"
                            >
                                Aturan di lapangan
                            </p>
                            <ol class="mt-3 border-t border-[#E2E8F0]">
                                <li
                                    v-for="(rule, index) in rules"
                                    :key="rule"
                                    class="flex gap-3 border-b border-[#E2E8F0] py-2.5 text-[13px] leading-snug text-[#334155]"
                                >
                                    <span
                                        class="font-mono text-[9px] tabular-nums text-[#0052CC]"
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
                                class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#64748B]"
                            >
                                Cara sampai
                            </p>
                            <dl class="mt-3 border-t border-[#E2E8F0]">
                                <div
                                    v-for="item in arrival"
                                    :key="item.label"
                                    class="border-b border-[#E2E8F0] py-2.5"
                                >
                                    <dt
                                        class="font-mono text-[9px] uppercase tracking-[0.12em] text-[#64748B]"
                                    >
                                        {{ item.label }}
                                    </dt>
                                    <dd
                                        class="mt-0.5 text-[13px] leading-snug text-[#334155]"
                                    >
                                        {{ item.value }}
                                    </dd>
                                </div>
                            </dl>
                            <a
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex items-center gap-2 text-[13px] font-semibold text-[#0052CC] hover:underline"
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
                    class="mx-auto flex max-w-none flex-col gap-8 px-4 py-12 sm:px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8"
                >
                    <div>
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.22em]"
                        >
                            Booking 07.00 – 23.00
                        </p>
                        <h2
                            class="mt-2 text-4xl font-black uppercase leading-[0.88] tracking-tight sm:text-6xl"
                        >
                            Datang, main,<br />
                            semua siap.
                        </h2>
                        <p class="mt-4 max-w-md text-sm leading-relaxed">
                            Handuk, loker, dan bola sudah termasuk di setiap
                            booking. Tinggal bawa raket — atau sewa di meja
                            depan.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link
                            :href="bookingUrl"
                            class="bg-[#0A192F] px-6 py-3 font-mono text-[11px] uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                        >
                            Pesan lapangan
                        </Link>
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="border border-[#0A192F] px-6 py-3 font-mono text-[11px] uppercase tracking-[0.16em] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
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
