<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import {
    leaderboard,
    openPlaySessions,
    season,
    tickerItems,
    tournaments,
} from '@/data/events';

const whatsappNumber = '6281234567890';

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;
const pad = (value) => String(value).padStart(2, '0');
const slotsLeft = (session) => Math.max(session.quota - session.booked, 0);
const fillRate = (booked, quota) =>
    `${Math.round((booked / quota) * 100)}%`;

const waLink = (lines) =>
    `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`;

const sessionLink = (session) =>
    waLink([
        `Halo PadelSync, saya mau daftar ${session.name} (${session.day}, ${session.date} ${session.month}).`,
        `Nama saya: `,
        `Level saya: `,
        'Mohon info slot yang tersisa.',
    ]);

const tournamentLink = (tournament) =>
    waLink([
        `Halo PadelSync, saya mau ajukan tim untuk ${tournament.name} — ${tournament.edition}.`,
        `Kategori: ${tournament.category}`,
        'Nama tim: ',
        'Nama pemain: ',
        `Level: `,
    ]);

const communityLink = waLink([
    'Halo PadelSync, saya mau gabung grup komunitas padel untuk info open play dan turnamen.',
]);

const levelFilters = ['Semua', 'Pemula', 'Intermediate'];
const activeLevel = ref('Semua');

const filteredSessions = computed(() =>
    activeLevel.value === 'Semua'
        ? openPlaySessions
        : openPlaySessions.filter(
              (session) => session.level === activeLevel.value,
          ),
);

const categories = ['Semua', 'Bronze', 'Silver', 'Gold'];
const activeCategory = ref('Semua');

const filteredLeaderboard = computed(() =>
    activeCategory.value === 'Semua'
        ? leaderboard
        : leaderboard.filter((row) => row.category === activeCategory.value),
);

const categoryTone = {
    Gold: 'border-[#C6FF00] bg-[#C6FF00] text-[#0A192F]',
    Silver: 'border-[#CBD5E1] bg-[#E2E8F0] text-[#0F172A]',
    Bronze: 'border-[#92400E] bg-[#92400E] text-white',
};

const featuredTournament = tournaments.find((item) => item.featured);
const otherTournaments = tournaments.filter((item) => !item.featured);

const seasonFacts = [
    { value: `Rp ${season.prizePool / 1000000} jt`, label: 'Total hadiah' },
    { value: String(season.activePlayers), label: 'Pemain aktif' },
    { value: String(season.sessionsPerMonth), label: 'Sesi / bulan' },
];

const routineSchedule = [
    { day: 'Selasa', time: '19.00', label: 'Open play malam' },
    { day: 'Kamis', time: '19.00', label: 'Open play malam' },
    { day: 'Sabtu', time: '08.00', label: 'Mexicano pagi' },
    { day: 'Minggu', time: '16.00', label: 'Americano sosial' },
];
</script>

<template>
    <Head title="Turnamen & komunitas" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Season ticker -->
            <div
                class="flex border-b border-[#0A192F]/15 bg-[#C6FF00] text-[#0A192F]"
            >
                <p
                    class="relative z-10 flex shrink-0 items-center gap-2 border-r border-[#0A192F]/20 px-4 font-mono text-[9px] font-bold uppercase tracking-[0.18em] sm:px-6"
                >
                    <span
                        class="inline-block h-1.5 w-1.5 bg-[#0A192F]"
                        aria-hidden="true"
                    ></span>
                    Season 04
                </p>
                <div class="overflow-hidden py-2.5" aria-hidden="true">
                    <div class="ticker-track flex w-max">
                        <div
                            v-for="copy in 2"
                            :key="copy"
                            class="flex shrink-0 items-center"
                        >
                            <span
                                v-for="item in tickerItems"
                                :key="item"
                                class="flex shrink-0 items-center gap-3 whitespace-nowrap px-4 font-mono text-[9px] uppercase tracking-[0.14em]"
                            >
                                {{ item }}
                                <span class="text-[#0A192F]/40">+</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero -->
            <section class="border-b border-[#0A192F]/10 bg-[#F8FAFC]">
                <div class="mx-auto grid max-w-none lg:grid-cols-12">
                    <div
                        class="px-4 pt-10 pb-12 sm:px-6 lg:col-span-7 lg:px-8 lg:pt-14 lg:pb-16"
                    >
                        <nav
                            aria-label="Breadcrumb"
                            class="flex flex-wrap items-center gap-2 font-mono text-[9px] uppercase tracking-[0.16em] text-[#64748B]"
                        >
                            <Link href="/" class="hover:text-[#0052CC]"
                                >Beranda</Link
                            >
                            <span aria-hidden="true">/</span>
                            <span class="text-[#0052CC]"
                                >Turnamen & komunitas</span
                            >
                        </nav>

                        <p
                            class="mt-10 flex items-center gap-3 font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                        >
                            <span class="h-px w-8 bg-[#0052CC]"></span>
                            {{ season.label }}
                        </p>

                        <h1
                            class="mt-5 text-[clamp(2.9rem,7.4vw,5.5rem)] font-black uppercase leading-[0.82] tracking-[-0.055em]"
                        >
                            Mabar tiap<br />
                            minggu<span class="text-[#0052CC]">.</span><br />
                            <span class="inline-block bg-[#C6FF00] px-[0.06em]"
                                >Piala</span
                            >
                            tiap<br />
                            bulan<span class="text-[#0052CC]">.</span>
                        </h1>

                        <p
                            class="mt-7 max-w-md text-sm leading-relaxed text-[#475569]"
                        >
                            Open play individu tiap pekan, turnamen berjenjang
                            tiap bulan. Tanpa partner? Kami yang acak.
                            Klasemen diperbarui setelah setiap final.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a
                                href="#mabar"
                                class="inline-flex items-center gap-2 bg-[#C6FF00] px-6 py-3.5 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                            >
                                Daftar open play
                                <span aria-hidden="true">↓</span>
                            </a>
                            <a
                                href="#turnamen"
                                class="inline-flex items-center gap-2 border border-[#0A192F]/25 px-6 py-3.5 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:border-[#0052CC] hover:text-[#0052CC] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                            >
                                Kalender turnamen
                            </a>
                        </div>

                        <p
                            class="mt-6 font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]"
                        >
                            Individu · tanpa partner · raket tersedia
                        </p>
                    </div>

                    <aside
                        class="flex flex-col border-t border-[#0A192F]/10 bg-[#0A192F] text-[#F8FAFC] lg:col-span-5 lg:border-t-0 lg:border-l lg:border-l-white/10"
                    >
                        <div
                            class="flex items-center justify-between bg-[#C6FF00] px-5 py-3 text-[#0A192F]"
                        >
                            <span
                                class="font-mono text-[9px] font-bold uppercase tracking-[0.2em]"
                                >Season pass</span
                            >
                            <span
                                class="font-mono text-[9px] uppercase tracking-[0.16em]"
                                >{{ season.period }}</span
                            >
                        </div>

                        <figure>
                            <img
                                src="/images/court-indoor.avif"
                                alt="Lapangan padel indoor PadelSync dengan turf biru dan dinding kaca"
                                width="960"
                                height="636"
                                class="block h-auto w-full"
                                loading="eager"
                                decoding="async"
                            />
                            <figcaption
                                class="flex flex-wrap justify-between gap-2 border-y border-white/15 bg-[#0A192F] px-5 py-2 font-mono text-[9px] uppercase tracking-[0.12em] text-white/45"
                            >
                                <span>Court A · sesi malam</span>
                                <span>Lampu 400 lux</span>
                            </figcaption>
                        </figure>

                        <div class="grid grid-cols-3">
                            <div
                                v-for="fact in seasonFacts"
                                :key="fact.label"
                                class="border-r border-white/10 px-4 py-4 last:border-r-0"
                            >
                                <p
                                    class="text-xl font-black tabular-nums leading-none"
                                >
                                    {{ fact.value }}
                                </p>
                                <p
                                    class="mt-1.5 font-mono text-[8px] uppercase tracking-[0.1em] text-white/45"
                                >
                                    {{ fact.label }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-white/10 px-5 py-4"
                        >
                            <p
                                class="font-mono text-[8px] uppercase tracking-[0.12em] text-white/40"
                            >
                                Berlaku untuk open play & turnamen
                            </p>
                            <a
                                href="#mabar"
                                class="inline-flex items-center gap-1.5 font-mono text-[9px] font-bold uppercase tracking-[0.14em] text-[#C6FF00] transition-colors hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                            >
                                Pilih sesi
                                <span aria-hidden="true">↓</span>
                            </a>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- Open play -->
            <section
                id="mabar"
                class="scroll-mt-16 py-16 sm:py-20"
            >
                <div class="mx-auto max-w-none px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 border-b-2 border-[#0A192F] pb-7 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                01 — Open play / mabar
                            </p>
                            <h2
                                class="mt-3 text-4xl font-black uppercase leading-[0.9] tracking-[-0.03em] sm:text-5xl"
                            >
                                Datang sendiri,<br />
                                bawa pulang poin.
                            </h2>
                        </div>
                        <p
                            class="max-w-sm text-sm leading-relaxed text-[#475569] lg:justify-self-end lg:pb-1"
                        >
                            Format Americano dan Mexicano: pasangan diacak tiap
                            ronde, jadi tidak perlu membawa partner. Cukup pilih
                            sesi sesuai level.
                        </p>
                    </div>

                    <div
                        class="flex flex-wrap items-center justify-between gap-4 py-5"
                    >
                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter level open play">
                            <button
                                v-for="level in levelFilters"
                                :key="level"
                                type="button"
                                class="border px-3 py-1.5 font-mono text-[9px] font-bold uppercase tracking-[0.12em] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                                :class="
                                    activeLevel === level
                                        ? 'border-[#0A192F] bg-[#0A192F] text-[#C6FF00]'
                                        : 'border-[#E2E8F0] bg-white text-[#475569] hover:border-[#0A192F]'
                                "
                                :aria-pressed="activeLevel === level"
                                @click="activeLevel = level"
                            >
                                {{ level }}
                            </button>
                        </div>
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]"
                        >
                            {{ filteredSessions.length }} sesi mendatang
                        </p>
                    </div>

                    <div class="border-t border-[#0A192F]">
                        <article
                            v-for="session in filteredSessions"
                            :key="session.id"
                            class="grid gap-y-4 border-b border-[#E2E8F0] px-1 py-6 transition-colors hover:bg-white sm:px-3 lg:grid-cols-[90px_1.45fr_0.6fr_0.9fr_auto] lg:items-center lg:gap-6"
                        >
                            <div class="flex items-baseline gap-2 lg:block">
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#0052CC]"
                                >
                                    {{ session.day }}
                                </p>
                                <p
                                    class="text-4xl font-black leading-none tabular-nums"
                                >
                                    {{ session.date }}
                                </p>
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.12em] text-[#64748B]"
                                >
                                    {{ session.month }}
                                </p>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3
                                        class="text-xl font-extrabold uppercase leading-none tracking-tight"
                                    >
                                        {{ session.name }}
                                    </h3>
                                    <span
                                        class="border border-[#0A192F]/20 px-2 py-0.5 font-mono text-[8px] uppercase tracking-[0.12em] text-[#475569]"
                                    >
                                        {{ session.format }}
                                    </span>
                                </div>
                                <p
                                    class="mt-1.5 font-mono text-[10px] uppercase tracking-[0.08em] text-[#64748B]"
                                >
                                    {{ session.time }} · {{ session.court }}
                                </p>
                                <p
                                    class="mt-2 max-w-md text-[12px] leading-relaxed text-[#475569]"
                                >
                                    {{ session.note }}
                                </p>
                            </div>

                            <div>
                                <p
                                    class="font-mono text-[8px] uppercase tracking-[0.12em] text-[#94A3B8] lg:hidden"
                                >
                                    Level
                                </p>
                                <span
                                    class="mt-1 inline-block border border-[#0052CC]/30 bg-white px-2.5 py-1 font-mono text-[9px] font-bold uppercase tracking-[0.1em] text-[#0052CC]"
                                >
                                    {{ session.level }}
                                </span>
                            </div>

                            <div>
                                <div class="flex items-baseline justify-between gap-2">
                                    <p
                                        class="font-mono text-[10px] font-bold uppercase tracking-[0.08em]"
                                    >
                                        {{ slotsLeft(session) }} slot tersisa
                                    </p>
                                    <p
                                        class="font-mono text-[9px] tabular-nums text-[#64748B]"
                                    >
                                        {{ session.booked }}/{{ session.quota }}
                                    </p>
                                </div>
                                <div
                                    class="mt-1.5 h-1 w-full max-w-[160px] bg-[#E2E8F0]"
                                >
                                    <div
                                        class="h-full bg-[#0052CC]"
                                        :style="{
                                            width: fillRate(
                                                session.booked,
                                                session.quota,
                                            ),
                                        }"
                                    ></div>
                                </div>
                                <p
                                    class="mt-1.5 font-mono text-[9px] uppercase tracking-[0.08em] text-[#64748B]"
                                >
                                    {{ rupiah(session.price) }} / orang
                                </p>
                            </div>

                            <a
                                :href="sessionLink(session)"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 justify-self-start border border-[#0A192F] px-4 py-2.5 font-mono text-[9px] font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC] lg:justify-self-end"
                            >
                                Daftar
                                <span aria-hidden="true">→</span>
                            </a>
                        </article>

                        <p
                            v-if="filteredSessions.length === 0"
                            class="border-b border-[#E2E8F0] py-10 text-center font-mono text-[11px] uppercase tracking-[0.14em] text-[#64748B]"
                        >
                            Belum ada sesi untuk level ini. Coba filter lain.
                        </p>
                    </div>

                    <p
                        class="mt-4 font-mono text-[9px] uppercase leading-relaxed tracking-[0.1em] text-[#64748B]"
                    >
                        Pembayaran di lokasi atau transfer · konfirmasi via
                        WhatsApp · batal gratis H-1
                    </p>
                </div>
            </section>

            <!-- Tournament calendar -->
            <section
                id="turnamen"
                class="scroll-mt-16 bg-[#0A192F] py-16 text-[#F8FAFC] sm:py-20"
            >
                <div class="mx-auto max-w-none px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#C6FF00]"
                            >
                                02 — Kalender turnamen
                            </p>
                            <h2
                                class="mt-3 text-4xl font-black uppercase leading-[0.9] tracking-[-0.03em] sm:text-5xl"
                            >
                                Satu musim,<br />
                                tiga panggung.
                            </h2>
                        </div>
                        <div class="lg:justify-self-end lg:pb-1">
                            <p
                                class="max-w-sm text-sm leading-relaxed text-[#CBD5E1]"
                            >
                                Kategori Bronze, Silver, dan Gold ditentukan
                                dari level pemain. Juara tiap event mendapat
                                poin musiman menuju final Season 04.
                            </p>
                            <p
                                class="mt-3 inline-flex items-center gap-2 border border-white/15 px-3 py-1.5 font-mono text-[9px] uppercase tracking-[0.14em] text-white/60"
                            >
                                <span
                                    class="inline-block h-1.5 w-1.5 bg-[#C6FF00]"
                                    aria-hidden="true"
                                ></span>
                                {{ season.period }}
                            </p>
                        </div>
                    </div>

                    <!-- Featured tournament -->
                    <article
                        v-if="featuredTournament"
                        class="mt-9 grid border border-white/20 bg-[#0D2138] lg:grid-cols-[190px_1fr_250px]"
                    >
                        <div
                            class="flex flex-col justify-between bg-[#C6FF00] p-5 text-[#0A192F] sm:p-6"
                        >
                            <div
                                class="flex items-center justify-between gap-2 font-mono text-[9px] font-bold uppercase tracking-[0.16em]"
                            >
                                <span>Featured</span>
                                <span>{{ featuredTournament.category }}</span>
                            </div>
                            <div class="mt-10 lg:mt-16">
                                <p
                                    class="font-mono text-[10px] uppercase tracking-[0.18em]"
                                >
                                    {{ featuredTournament.day }}
                                </p>
                                <p
                                    class="text-7xl font-black leading-none tabular-nums tracking-[-0.06em]"
                                >
                                    {{ featuredTournament.date }}
                                </p>
                                <p
                                    class="mt-1 font-mono text-[11px] uppercase tracking-[0.2em]"
                                >
                                    {{ featuredTournament.month }}
                                    {{ featuredTournament.year }}
                                </p>
                            </div>
                            <p
                                class="mt-8 font-mono text-[9px] uppercase leading-relaxed tracking-[0.1em]"
                            >
                                Drawing 30 menit sebelum sesi pertama
                            </p>
                        </div>

                        <div class="p-6 sm:p-8">
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#C6FF00]"
                            >
                                {{ featuredTournament.edition }}
                            </p>
                            <h3
                                class="mt-2 text-4xl font-black uppercase leading-[0.88] tracking-[-0.03em] sm:text-5xl"
                            >
                                {{ featuredTournament.name }}
                            </h3>
                            <p class="mt-3 text-sm text-[#CBD5E1]">
                                {{ featuredTournament.format }}
                            </p>

                            <p
                                class="mt-7 font-mono text-[9px] uppercase tracking-[0.16em] text-white/45"
                            >
                                Syarat pendaftaran
                            </p>
                            <ul class="mt-1">
                                <li
                                    v-for="requirement in featuredTournament.requirements"
                                    :key="requirement"
                                    class="flex gap-2.5 border-t border-white/10 py-2 text-[12px] leading-snug text-[#CBD5E1]"
                                >
                                    <span
                                        class="font-mono text-[#C6FF00]"
                                        aria-hidden="true"
                                        >+</span
                                    >
                                    <span>{{ requirement }}</span>
                                </li>
                            </ul>

                            <p
                                class="mt-4 font-mono text-[9px] uppercase tracking-[0.1em] text-white/40"
                            >
                                {{ featuredTournament.deadline }}
                            </p>
                        </div>

                        <div
                            class="flex flex-col justify-between gap-6 border-t border-white/10 p-6 sm:p-8 lg:border-t-0 lg:border-l"
                        >
                            <div>
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.14em] text-white/45"
                                >
                                    Hadiah total
                                </p>
                                <p
                                    class="mt-1 font-mono text-3xl font-black tabular-nums text-[#C6FF00]"
                                >
                                    {{ rupiah(featuredTournament.prize) }}
                                </p>
                                <p
                                    class="mt-3 font-mono text-[9px] uppercase tracking-[0.1em] text-white/45"
                                >
                                    Biaya tim
                                    {{ rupiah(featuredTournament.fee) }}
                                </p>

                                <div
                                    class="mt-5 flex items-baseline justify-between gap-2 font-mono text-[9px] uppercase tracking-[0.1em] text-white/60"
                                >
                                    <span>Slot terisi</span>
                                    <span class="tabular-nums text-[#F8FAFC]"
                                        >{{ featuredTournament.registered }} /
                                        {{ featuredTournament.quota }}</span
                                    >
                                </div>
                                <div class="mt-1.5 h-1 bg-white/15">
                                    <div
                                        class="h-full bg-[#C6FF00]"
                                        :style="{
                                            width: fillRate(
                                                featuredTournament.registered,
                                                featuredTournament.quota,
                                            ),
                                        }"
                                    ></div>
                                </div>
                            </div>

                            <a
                                :href="tournamentLink(featuredTournament)"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 bg-[#C6FF00] px-5 py-3.5 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0D2138]"
                            >
                                Ajukan tim
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>

                    <!-- Other tournaments -->
                    <div class="mt-4 grid gap-4 lg:grid-cols-2">
                        <article
                            v-for="tournament in otherTournaments"
                            :key="tournament.id"
                            class="grid border border-white/15 bg-[#0D2138] sm:grid-cols-[140px_1fr]"
                        >
                            <div
                                class="flex flex-row items-center justify-between border-b border-white/10 p-5 sm:flex-col sm:items-start sm:justify-between sm:border-b-0 sm:border-r"
                            >
                                <div
                                    class="flex items-baseline gap-2 sm:block"
                                >
                                    <p
                                        class="font-mono text-[9px] uppercase tracking-[0.16em] text-white/45"
                                    >
                                        {{ tournament.day }}
                                    </p>
                                    <p
                                        class="text-5xl font-black leading-none tabular-nums tracking-[-0.04em] text-[#F8FAFC]"
                                    >
                                        {{ tournament.date }}
                                    </p>
                                    <p
                                        class="font-mono text-[10px] uppercase tracking-[0.14em] text-white/45"
                                    >
                                        {{ tournament.month }}
                                        {{ tournament.year }}
                                    </p>
                                </div>
                                <span
                                    class="mt-3 inline-block border px-2 py-1 font-mono text-[8px] font-bold uppercase tracking-[0.12em] sm:mt-auto"
                                    :class="categoryTone[tournament.category]"
                                >
                                    {{ tournament.category }}
                                </span>
                            </div>

                            <div class="flex flex-col p-5">
                                <p
                                    class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#C6FF00]"
                                >
                                    {{ tournament.edition }}
                                </p>
                                <h3
                                    class="mt-1.5 text-xl font-extrabold uppercase leading-none tracking-tight"
                                >
                                    {{ tournament.name }}
                                </h3>
                                <p
                                    class="mt-2 font-mono text-[9px] uppercase tracking-[0.08em] text-white/45"
                                >
                                    {{ tournament.format }}
                                </p>

                                <ul class="mt-4">
                                    <li
                                        v-for="requirement in tournament.requirements"
                                        :key="requirement"
                                        class="flex gap-2 border-t border-white/10 py-1.5 text-[11px] leading-snug text-[#CBD5E1]"
                                    >
                                        <span
                                            class="font-mono text-[#C6FF00]"
                                            aria-hidden="true"
                                            >+</span
                                        >
                                        <span>{{ requirement }}</span>
                                    </li>
                                </ul>

                                <div
                                    class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4"
                                >
                                    <p
                                        class="font-mono text-[10px] uppercase tracking-[0.08em] text-white/60"
                                    >
                                        <span
                                            class="block text-[9px] text-white/40"
                                            >Hadiah</span
                                        >
                                        <span class="text-[#F8FAFC]">{{
                                            rupiah(tournament.prize)
                                        }}</span>
                                        <span class="text-white/40">
                                            · biaya
                                            {{ rupiah(tournament.fee) }}
                                        </span>
                                    </p>
                                    <a
                                        :href="tournamentLink(tournament)"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 border-b border-[#C6FF00] pb-0.5 font-mono text-[9px] font-bold uppercase tracking-[0.12em] text-[#C6FF00] transition-colors hover:border-white hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                                    >
                                        Daftar
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                                <p
                                    class="mt-2 font-mono text-[8px] uppercase tracking-[0.1em] text-white/35"
                                >
                                    {{ tournament.registered }}/{{
                                        tournament.quota
                                    }}
                                    tim · {{ tournament.deadline }}
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Leaderboard -->
            <section id="leaderboard" class="scroll-mt-16 py-16 sm:py-20">
                <div class="mx-auto max-w-none px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-6 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                            >
                                03 — Leaderboard musiman
                            </p>
                            <h2
                                class="mt-3 text-4xl font-black uppercase leading-[0.9] tracking-[-0.03em] sm:text-5xl"
                            >
                                Papan skor,<br />
                                tanpa tebak-tebakan.
                            </h2>
                        </div>
                        <div class="lg:justify-self-end lg:pb-1">
                            <p
                                class="max-w-sm text-sm leading-relaxed text-[#475569]"
                            >
                                Poin dari delapan event terakhir. Pemenang
                                kategori Gold, Silver, dan Bronze masing-masing
                                mendapat trofi musiman.
                            </p>
                            <div
                                class="mt-4 flex flex-wrap gap-1.5"
                                role="group"
                                aria-label="Filter kategori leaderboard"
                            >
                                <button
                                    v-for="category in categories"
                                    :key="category"
                                    type="button"
                                    class="border px-3 py-1.5 font-mono text-[9px] font-bold uppercase tracking-[0.12em] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                                    :class="
                                        activeCategory === category
                                            ? 'border-[#0A192F] bg-[#0A192F] text-[#C6FF00]'
                                            : 'border-[#E2E8F0] bg-white text-[#475569] hover:border-[#0A192F]'
                                    "
                                    :aria-pressed="activeCategory === category"
                                    @click="activeCategory = category"
                                >
                                    {{ category }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="mt-8 overflow-x-auto border border-[#E2E8F0] bg-white"
                    >
                        <table
                            class="w-full min-w-[720px] border-collapse text-left"
                        >
                            <caption class="sr-only">
                                Leaderboard pemain PadelSync Season 04
                            </caption>
                            <thead
                                class="bg-[#F1F5F9] font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]"
                            >
                                <tr>
                                    <th class="px-4 py-3 font-bold">Rank</th>
                                    <th class="py-3 pr-4 font-bold">Tim</th>
                                    <th class="py-3 pr-4 font-bold">
                                        Kategori
                                    </th>
                                    <th class="py-3 pr-4 text-right font-bold">
                                        Poin
                                    </th>
                                    <th class="py-3 pr-4 text-right font-bold">
                                        Gelar
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(row, index) in filteredLeaderboard"
                                    :key="row.team"
                                    class="border-t border-[#E2E8F0] transition-colors"
                                    :class="
                                        index === 0
                                            ? 'bg-[#0A192F] text-[#F8FAFC]'
                                            : 'hover:bg-[#F8FAFC]'
                                    "
                                >
                                    <td class="px-4 py-5">
                                        <span
                                            class="font-mono text-3xl font-black tabular-nums tracking-[-0.04em]"
                                            :class="
                                                index === 0
                                                    ? 'text-[#C6FF00]'
                                                    : 'text-[#CBD5E1]'
                                            "
                                            >{{ pad(index + 1) }}</span
                                        >
                                    </td>
                                    <td class="py-4 pr-4">
                                        <p
                                            class="text-lg font-extrabold uppercase leading-none tracking-tight"
                                        >
                                            {{ row.team }}
                                        </p>
                                        <p
                                            class="mt-1.5 font-mono text-[8px] uppercase tracking-[0.14em]"
                                            :class="
                                                index === 0
                                                    ? 'text-white/45'
                                                    : 'text-[#64748B]'
                                            "
                                        >
                                            Season 04 · finalis
                                        </p>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <span
                                            class="inline-block border px-2 py-1 font-mono text-[8px] font-bold uppercase tracking-[0.1em]"
                                            :class="
                                                categoryTone[row.category]
                                            "
                                            >{{ row.category }}</span
                                        >
                                    </td>
                                    <td class="py-4 pr-4 text-right">
                                        <span
                                            class="font-mono text-2xl font-bold tabular-nums"
                                            >{{ row.points }}</span
                                        >
                                        <span
                                            class="ml-1 font-mono text-[8px] uppercase tracking-[0.1em]"
                                            :class="
                                                index === 0
                                                    ? 'text-white/45'
                                                    : 'text-[#64748B]'
                                            "
                                            >pts</span
                                        >
                                    </td>
                                    <td class="py-4 pr-4 text-right">
                                        <span
                                            class="font-mono text-sm font-bold tabular-nums"
                                            >{{ row.titles }}</span
                                        >
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p
                        class="mt-3 font-mono text-[9px] uppercase tracking-[0.1em] text-[#64748B]"
                    >
                        Poin diperbarui setelah setiap final · seri dipecah dari
                        jumlah gelar
                    </p>
                </div>
            </section>

            <!-- Community CTA -->
            <section class="border-t border-[#E2E8F0]">
                <div class="mx-auto grid max-w-none lg:grid-cols-2">
                    <div
                        class="bg-[#C6FF00] px-4 py-14 text-[#0A192F] sm:px-6 sm:py-16 lg:px-8"
                    >
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.22em]"
                        >
                            04 — Komunitas
                        </p>
                        <h2
                            class="mt-3 text-4xl font-black uppercase leading-[0.9] tracking-[-0.03em] sm:text-5xl"
                        >
                            Datang sendiri.<br />
                            Pulang bawa teman.
                        </h2>
                        <p
                            class="mt-5 max-w-sm text-sm leading-relaxed text-[#0A192F]/75"
                        >
                            Grup komunitas PadelSync dipakai untuk cari partner,
                            info slot mendadak, dan update drawing turnamen.
                            Terbuka untuk member maupun pemain baru.
                        </p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a
                                href="#mabar"
                                class="inline-flex items-center gap-2 bg-[#0A192F] px-6 py-3.5 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                            >
                                Pilih sesi terdekat
                                <span aria-hidden="true">↓</span>
                            </a>
                            <a
                                :href="communityLink"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 border border-[#0A192F]/25 px-6 py-3.5 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0A192F] transition-colors hover:border-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#C6FF00]"
                            >
                                Gabung grup
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>

                    <div
                        class="bg-[#0A192F] px-4 py-14 text-[#F8FAFC] sm:px-6 sm:py-16 lg:px-8"
                    >
                        <div
                            class="flex items-baseline justify-between gap-3 border-b border-white/15 pb-3"
                        >
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#C6FF00]"
                            >
                                Jadwal tetap
                            </p>
                            <span
                                class="font-mono text-[9px] uppercase tracking-[0.14em] text-white/40"
                                >Setiap pekan</span
                            >
                        </div>
                        <dl class="mt-2">
                            <div
                                v-for="slot in routineSchedule"
                                :key="slot.day"
                                class="flex items-baseline justify-between gap-4 border-b border-white/10 py-3.5"
                            >
                                <dt class="text-sm font-semibold">
                                    {{ slot.label }}
                                </dt>
                                <dd
                                    class="font-mono text-[10px] uppercase tracking-[0.12em] text-[#CBD5E1]"
                                >
                                    {{ slot.day }} · {{ slot.time }}
                                </dd>
                            </div>
                        </dl>
                        <p
                            class="mt-5 max-w-sm text-[12px] leading-relaxed text-[#94A3B8]"
                        >
                            Jadwal bisa berubah saat ada turnamen. Konfirmasi
                            slot lewat WhatsApp admin sebelum berangkat.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <PublicFooter />
    </div>
</template>

<style scoped>
@keyframes ticker-scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

.ticker-track {
    animation: ticker-scroll 46s linear infinite;
}

.ticker-track:hover {
    animation-play-state: paused;
}

@media (prefers-reduced-motion: reduce) {
    .ticker-track {
        animation: none;
    }
}
</style>
