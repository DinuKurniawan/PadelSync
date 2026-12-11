<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicFooter from '@/Components/PublicFooter.vue';
import PublicNavbar from '@/Components/PublicNavbar.vue';
import { defaultFaqs, defaultRules } from '@/data/site-content';

const props = defineProps({
    content: { type: Object, default: () => ({}) },
});

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.user));
const bookingUrl = computed(() =>
    isLoggedIn.value ? route('dashboard') : route('register'),
);

const whatsappUrl =
    'https://wa.me/6281234567890?text=Halo%20PadelSync%2C%20saya%20mau%20tanya%20soal%20klub.';

const milestones = [
    {
        year: '2019',
        title: 'Mulai sebagai komunitas',
        detail: 'Empat puluh pemain, dua lapangan sewaan, satu grup WhatsApp. Semua urusan jadwal masih manual.',
    },
    {
        year: '2021',
        title: 'Arena pertama',
        detail: 'Tiga lapangan indoor dibangun di Jakarta Selatan. Booking mulai dipindah ke sistem sendiri.',
    },
    {
        year: '2023',
        title: 'Enam lapangan, satu kompleks',
        detail: 'Semi-outdoor dan outdoor menyusul, bersama kafe, loker, dan area recovery.',
    },
    {
        year: '2025',
        title: 'Akademi & junior',
        detail: 'Empat pelatih bersertifikat bergabung. Program junior dibuka setiap akhir pekan.',
    },
];

const houseRules = computed(() =>
    props.content.rules?.items?.length
        ? props.content.rules.items
        : defaultRules,
);

const faqGroups = computed(() => {
    const items = props.content.faqs?.items?.length
        ? props.content.faqs.items
        : defaultFaqs;

    let number = 0;

    return [...new Set(items.map((item) => item.topic))].map((topic) => ({
        topic,
        items: items
            .filter((item) => item.topic === topic)
            .map((item) => ({
                ...item,
                number: String(++number).padStart(2, '0'),
            })),
    }));
});

const faqCount = computed(() =>
    faqGroups.value.reduce((total, group) => total + group.items.length, 0),
);
</script>

<template>
    <Head title="Tentang & FAQ" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Masthead -->
            <div class="border-b border-[#E2E8F0] bg-white">
                <div
                    class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-3 font-mono text-[11px] uppercase tracking-[0.14em] text-[#475569] sm:px-6 lg:px-8"
                >
                    <nav
                        aria-label="Breadcrumb"
                        class="flex flex-wrap items-center gap-2"
                    >
                        <Link href="/" class="hover:text-[#0052CC]"
                            >Beranda</Link
                        >
                        <span class="text-[#94A3B8]" aria-hidden="true">/</span>
                        <span class="text-[#0052CC]">Tentang &amp; FAQ</span>
                    </nav>
                    <span class="flex items-center gap-2">
                        <span
                            class="inline-block h-1.5 w-1.5 bg-[#0052CC]"
                            aria-hidden="true"
                        ></span>
                        Berkas klub · Nº 06
                    </span>
                </div>
            </div>

            <!-- Hero -->
            <section class="border-b border-[#0A192F]/10">
                <div class="mx-auto grid max-w-7xl lg:grid-cols-12">
                    <div
                        class="px-4 pt-9 pb-10 sm:px-6 lg:col-span-7 lg:px-8 lg:pt-12 lg:pb-14"
                    >
                        <p
                            class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.2em] text-[#0052CC]"
                        >
                            <span class="h-px w-8 bg-[#0052CC]"></span>
                            Tentang PadelSync
                        </p>

                        <h1
                            class="mt-4 text-[clamp(2.5rem,5.5vw,4rem)] font-extrabold uppercase leading-[0.9] tracking-[-0.04em]"
                        >
                            Klub yang<br />
                            tumbuh dari<br />
                            <span
                                class="inline-block bg-[#C6FF00] px-[0.06em]"
                                >kebiasaan</span
                            ><br />
                            main<span class="text-[#0052CC]">.</span>
                        </h1>

                        <p
                            class="mt-5 max-w-md text-[15px] leading-7 text-[#475569]"
                        >
                            Kami tidak mulai dari gedung, tapi dari orang yang
                            datang setiap minggu. Enam lapangan, satu akademi,
                            dan komunitas yang tumbuh dari kebiasaan sederhana:
                            main bareng, lalu ngobrol setelahnya.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a
                                href="#cerita"
                                class="inline-flex items-center gap-2 bg-[#C6FF00] px-6 py-3.5 font-mono text-xs font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                            >
                                Baca ceritanya
                                <span aria-hidden="true">↓</span>
                            </a>
                            <a
                                href="#faq"
                                class="inline-flex items-center gap-2 border border-[#0A192F]/25 px-6 py-3.5 font-mono text-xs font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:border-[#0052CC] hover:text-[#0052CC] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 focus-visible:ring-offset-[#F8FAFC]"
                            >
                                Langsung ke FAQ
                            </a>
                        </div>

                        <p
                            class="mt-5 font-mono text-[10px] uppercase tracking-[0.14em] text-[#64748B]"
                        >
                            Berdiri 2019 · Jakarta Selatan · 1.200+ anggota
                        </p>
                    </div>

                    <aside
                        class="flex flex-col border-t border-[#0A192F]/10 bg-[#0A192F] text-[#F8FAFC] lg:col-span-5 lg:border-t-0 lg:border-l lg:border-l-[#0A192F]/10"
                    >
                        <div
                            class="flex items-center justify-between bg-[#C6FF00] px-5 py-3.5 text-[#0A192F]"
                        >
                            <span
                                class="font-mono text-[10px] font-bold uppercase tracking-[0.2em]"
                                >Berkas klub</span
                            >
                            <span
                                class="font-mono text-[10px] uppercase tracking-[0.16em]"
                                >Edisi 2026</span
                            >
                        </div>

                        <figure
                            class="flex flex-1 flex-col justify-center px-5 py-5"
                        >
                            <img
                                src="/images/facility-cafe.avif"
                                alt="Area kafe PadelSync dengan pemain yang duduk setelah sesi"
                                width="1400"
                                height="933"
                                class="mx-auto block h-auto max-h-52 w-auto max-w-full border border-white/10 object-contain"
                                loading="eager"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-3 flex flex-wrap justify-between gap-2 border-t border-white/15 pt-2.5 font-mono text-[10px] uppercase tracking-[0.12em] text-white/45"
                            >
                                <span>Kafe klub · sisi timur</span>
                                <span>Buka 07.00 – 23.00</span>
                            </figcaption>
                        </figure>

                        <div class="grid grid-cols-3">
                            <div
                                v-for="fact in [
                                    { value: '06', label: 'Lapangan' },
                                    { value: '1.200+', label: 'Anggota' },
                                    { value: '04', label: 'Pelatih' },
                                ]"
                                :key="fact.label"
                                class="border-r border-white/10 px-4 py-3.5 last:border-r-0"
                            >
                                <p
                                    class="text-lg font-extrabold tabular-nums leading-none"
                                >
                                    {{ fact.value }}
                                </p>
                                <p
                                    class="mt-1.5 font-mono text-[10px] uppercase tracking-[0.1em] text-white/45"
                                >
                                    {{ fact.label }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-white/10 px-5 py-3.5"
                        >
                            <p
                                class="font-mono text-[10px] uppercase tracking-[0.12em] text-white/40"
                            >
                                Sejak 2019 · Jakarta Selatan
                            </p>
                            <a
                                href="#cerita"
                                class="inline-flex items-center gap-1.5 font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#C6FF00] transition-colors hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                            >
                                Baca cerita
                                <span aria-hidden="true">↓</span>
                            </a>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- Profil -->
            <section id="cerita" class="scroll-mt-24 py-12 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-5 border-b-2 border-[#0A192F] pb-6 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#0052CC]"
                            >
                                01 — Profil klub
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Cerita berdirinya<span class="text-[#0052CC]"
                                    >.</span
                                >
                            </h2>
                        </div>
                        <p
                            class="max-w-sm text-[15px] leading-7 text-[#475569] lg:justify-self-end"
                        >
                            Dari grup WhatsApp berisi empat puluh orang, jadi
                            kompleks enam lapangan di satu alamat.
                        </p>
                    </div>

                    <div
                        class="mt-8 grid gap-8 lg:grid-cols-12 lg:gap-10"
                    >
                        <div class="lg:col-span-7">
                            <p
                                class="text-lg leading-8 text-[#334155]"
                            >
                                PadelSync dimulai pada 2019 oleh tiga teman yang
                                kesulitan mencari lapangan tetap. Mereka menyewa
                                dua lapangan, mengumpulkan teman main, dan
                                membuka slot untuk siapa saja yang mau ikut —
                                tanpa perlu punya tim atau kenalan dulu.
                            </p>

                            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                <p
                                    class="text-[15px] leading-7 text-[#475569]"
                                >
                                    Permintaan tumbuh lebih cepat dari jadwal
                                    sewaan. Pada 2021, arena pertama dengan tiga
                                    lapangan indoor dibuka. Dua tahun kemudian
                                    kompleks ini lengkap: enam lapangan dengan
                                    tiga tipe permukaan, kafe, loker berkeypad,
                                    dan area recovery.
                                </p>
                                <p
                                    class="text-[15px] leading-7 text-[#475569]"
                                >
                                    Visi komunitasnya tidak berubah. Pemain baru
                                    boleh datang sendiri, dipasangkan dengan
                                    grup yang levelnya mirip, dan tidak perlu
                                    sudah jago untuk diterima. Akademi dibuka
                                    pada 2025 supaya jalur dari “baru coba” ke
                                    “ikut turnamen” punya tangga yang jelas.
                                </p>
                            </div>
                        </div>

                        <figure
                            class="mx-auto w-full max-w-sm self-start border border-[#E2E8F0] bg-white p-2 lg:col-span-5"
                        >
                            <img
                                src="/images/court-indoor.avif"
                                alt="Lapangan padel indoor PadelSync dengan turf biru dan dinding kaca"
                                width="960"
                                height="636"
                                class="block h-auto w-full object-contain"
                                loading="lazy"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-2 flex flex-wrap justify-between gap-2 border-t border-[#E2E8F0] pt-2.5 font-mono text-[10px] uppercase tracking-[0.12em] text-[#64748B]"
                            >
                                <span>Court A–B · indoor AC</span>
                                <span>Turf WPT · 6 meter ceiling</span>
                            </figcaption>
                        </figure>
                    </div>

                    <div class="mt-8">
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.18em] text-[#64748B]"
                        >
                            Lini masa
                        </p>
                        <ol
                            class="mt-3 grid border-l border-t border-[#E2E8F0] sm:grid-cols-2 lg:grid-cols-4"
                        >
                            <li
                                v-for="milestone in milestones"
                                :key="milestone.year"
                                class="border-b border-r border-[#E2E8F0] p-4"
                            >
                                <p
                                    class="font-mono text-[11px] font-bold tabular-nums text-[#0052CC]"
                                >
                                    {{ milestone.year }}
                                </p>
                                <p class="mt-1.5 text-[15px] font-bold">
                                    {{ milestone.title }}
                                </p>
                                <p
                                    class="mt-1.5 text-sm leading-6 text-[#475569]"
                                >
                                    {{ milestone.detail }}
                                </p>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <!-- Visi -->
            <section class="border-t border-[#0A192F]/10 bg-[#0A192F] text-[#F8FAFC]">
                <div
                    class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8"
                >
                    <p
                        class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.2em] text-[#C6FF00]"
                    >
                        <span class="h-px w-8 bg-[#C6FF00]"></span>
                        02 — Visi komunitas
                    </p>

                    <blockquote
                        class="mt-5 max-w-4xl text-[clamp(1.8rem,3.6vw,3rem)] font-display font-extrabold leading-[1.05] tracking-[-0.03em]"
                    >
                        “Kalau lapangan penuh tapi tidak ada yang saling kenal,
                        itu cuma gedung.
                        <span class="text-[#C6FF00]"
                            >Klub itu soal orangnya.</span
                        >”
                    </blockquote>

                    <div
                        class="mt-7 flex flex-wrap items-end justify-between gap-4 border-t border-white/15 pt-4"
                    >
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.16em] text-white/45"
                        >
                            — Tiga pendiri PadelSync, 2019
                        </p>
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#C6FF00]"
                        >
                            1.200+ anggota aktif · 6 lapangan · 4 pelatih
                        </p>
                    </div>
                </div>
            </section>

            <!-- Peraturan -->
            <section id="peraturan" class="scroll-mt-24 py-12 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-5 border-b-2 border-[#0A192F] pb-6 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#0052CC]"
                            >
                                03 — Peraturan rumah
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Aturan di lapangan<span class="text-[#0052CC]"
                                    >.</span
                                >
                            </h2>
                        </div>
                        <p
                            class="max-w-sm text-[15px] leading-7 text-[#475569] lg:justify-self-end"
                        >
                            Sedikit, jelas, dan berlaku sama untuk semua orang.
                        </p>
                    </div>

                    <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:gap-10">
                        <div
                            class="lg:sticky lg:top-24 lg:col-span-4 lg:self-start"
                        >
                            <p
                                class="max-w-xs text-[15px] leading-7 text-[#475569]"
                            >
                                Aturan ini menjaga lapangan tetap layak dipakai
                                dan slot semua orang tetap adil. Resepsionis
                                berhak menegur pemain yang melanggar; pelanggaran
                                berulang bisa membuat booking dibatalkan tanpa
                                refund.
                            </p>

                            <div
                                class="mt-5 border border-[#E2E8F0] bg-white p-4"
                            >
                                <p
                                    class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#0052CC]"
                                >
                                    Kebijakan hujan outdoor
                                </p>
                                <p
                                    class="mt-1.5 text-sm leading-6 text-[#475569]"
                                >
                                    Reschedule gratis atau kredit 100% ke saldo
                                    akun bila permainan tidak aman.
                                </p>
                            </div>

                            <a
                                href="#faq"
                                class="mt-5 inline-flex items-center gap-1.5 border-b border-[#0052CC] pb-1 font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-[#0052CC] transition-colors hover:border-[#0A192F] hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-4"
                            >
                                Lihat tanya jawab
                                <span aria-hidden="true">↓</span>
                            </a>
                        </div>

                        <ol
                            class="border-t border-[#0A192F] lg:col-span-8"
                        >
                            <li
                                v-for="(rule, index) in houseRules"
                                :key="rule.title"
                                class="grid gap-3 border-b border-[#E2E8F0] py-4 sm:grid-cols-[3.5rem_1fr] sm:gap-6"
                            >
                                <span
                                    class="font-mono text-[11px] tabular-nums text-[#0052CC]"
                                    aria-hidden="true"
                                    >{{
                                        String(index + 1).padStart(2, '0')
                                    }}</span
                                >
                                <div>
                                    <div
                                        class="flex flex-wrap items-baseline gap-x-3 gap-y-1"
                                    >
                                        <h3
                                            class="text-[17px] font-bold tracking-tight"
                                        >
                                            {{ rule.title }}
                                        </h3>
                                        <span
                                            class="border border-[#0A192F]/15 bg-white px-2 py-1 font-mono text-[10px] uppercase tracking-[0.12em] text-[#475569]"
                                        >
                                            {{ rule.tag }}
                                        </span>
                                    </div>
                                    <p
                                        class="mt-1.5 max-w-xl text-sm leading-6 text-[#475569]"
                                    >
                                        {{ rule.detail }}
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <!-- FAQ -->
            <section
                id="faq"
                class="scroll-mt-24 border-t border-[#0A192F]/10 bg-white py-12 sm:py-16"
            >
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="grid gap-5 border-b-2 border-[#0A192F] pb-6 lg:grid-cols-[1fr_0.7fr] lg:items-end"
                    >
                        <div>
                            <p
                                class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#0052CC]"
                            >
                                04 — Tanya jawab
                            </p>
                            <h2
                                class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                            >
                                Yang sering ditanyakan<span
                                    class="text-[#0052CC]"
                                    >.</span
                                >
                            </h2>
                        </div>
                        <p
                            class="max-w-sm text-[15px] leading-7 text-[#475569] lg:justify-self-end"
                        >
                            {{ faqCount }} pertanyaan · admin membalas lewat
                            WhatsApp pada jam operasional.
                        </p>
                    </div>

                    <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:gap-10">
                        <aside
                            class="lg:sticky lg:top-24 lg:col-span-4 lg:self-start"
                        >
                            <p
                                class="max-w-xs text-[15px] leading-7 text-[#475569]"
                            >
                                Belum terjawab? Hubungi admin langsung — balasan
                                paling cepat lewat WhatsApp.
                            </p>

                            <dl class="mt-5 border-t border-[#0A192F]/15">
                                <div
                                    class="flex flex-wrap items-baseline justify-between gap-2 border-b border-[#E2E8F0] py-2.5"
                                >
                                    <dt
                                        class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#64748B]"
                                    >
                                        WhatsApp
                                    </dt>
                                    <dd class="text-sm font-semibold">
                                        +62 812-3456-7890
                                    </dd>
                                </div>
                                <div
                                    class="flex flex-wrap items-baseline justify-between gap-2 border-b border-[#E2E8F0] py-2.5"
                                >
                                    <dt
                                        class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#64748B]"
                                    >
                                        Jam operasional
                                    </dt>
                                    <dd class="text-sm font-semibold">
                                        07.00 – 23.00
                                    </dd>
                                </div>
                            </dl>

                            <a
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-5 inline-flex items-center gap-2 bg-[#0A192F] px-5 py-3 font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2"
                            >
                                Chat admin
                                <span aria-hidden="true">→</span>
                            </a>

                            <p class="mt-5 text-sm leading-6 text-[#475569]">
                                Pelajari
                                <Link
                                    href="/akademi"
                                    class="font-semibold text-[#0052CC] underline decoration-2 underline-offset-4 hover:text-[#0A192F]"
                                    >program akademi</Link
                                >
                                dan
                                <Link
                                    href="/fasilitas"
                                    class="font-semibold text-[#0052CC] underline decoration-2 underline-offset-4 hover:text-[#0A192F]"
                                    >fasilitas klub</Link
                                >.
                            </p>
                        </aside>

                        <div class="lg:col-span-8">
                            <div
                                v-for="(group, groupIndex) in faqGroups"
                                :key="group.topic"
                                :class="groupIndex > 0 ? 'mt-8' : ''"
                            >
                                <h3
                                    class="flex items-baseline justify-between gap-4 border-b-2 border-[#0A192F] pb-2.5 font-mono text-[11px] uppercase tracking-[0.18em]"
                                >
                                    <span>{{ group.topic }}</span>
                                    <span class="text-[#64748B]">{{
                                        String(group.items.length).padStart(
                                            2,
                                            '0',
                                        )
                                    }}</span>
                                </h3>

                                <details
                                    v-for="item in group.items"
                                    :key="item.question"
                                    class="group border-b border-[#E2E8F0]"
                                >
                                    <summary
                                        class="flex cursor-pointer list-none items-start justify-between gap-5 py-3.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 [&::-webkit-details-marker]:hidden"
                                    >
                                        <span class="flex gap-4">
                                            <span
                                                class="mt-0.5 font-mono text-[10px] tabular-nums text-[#0052CC]"
                                                aria-hidden="true"
                                                >{{ item.number }}</span
                                            >
                                            <span
                                                class="text-base font-semibold leading-snug"
                                                >{{ item.question }}</span
                                            >
                                        </span>
                                        <span
                                            class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center border border-[#0A192F]/20 font-mono text-sm leading-none text-[#0A192F] transition-colors group-open:border-[#0A192F] group-open:bg-[#C6FF00]"
                                            aria-hidden="true"
                                            ><span
                                                class="transition-transform group-open:rotate-45"
                                                >+</span
                                            ></span
                                        >
                                    </summary>
                                    <p
                                        class="mb-4 max-w-2xl pl-8 text-sm leading-6 text-[#475569]"
                                    >
                                        {{ item.answer }}
                                    </p>
                                </details>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section
                class="border-t border-[#0A192F]/10 bg-[#0A192F] text-[#F8FAFC]"
            >
                <div
                    class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-end lg:px-8 lg:py-16"
                >
                    <div>
                        <p
                            class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#C6FF00]"
                        >
                            Masih ada yang belum terjawab?
                        </p>
                        <h2
                            class="mt-3 text-3xl font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-4xl"
                        >
                            Tanya langsung<br />ke
                            <span class="text-[#C6FF00]">admin.</span>
                        </h2>
                        <p
                            class="mt-4 max-w-md text-[15px] leading-7 text-[#94A3B8]"
                        >
                            Balasan paling cepat lewat WhatsApp pada jam
                            operasional. Untuk booking, langsung pilih lapangan
                            dan slot yang kosong.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3 lg:justify-end">
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 bg-[#C6FF00] px-6 py-3.5 font-mono text-xs font-bold uppercase tracking-[0.14em] text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A192F]"
                        >
                            WhatsApp admin
                            <span aria-hidden="true">→</span>
                        </a>
                        <Link
                            :href="bookingUrl"
                            class="inline-flex items-center gap-2 border border-white/25 px-6 py-3.5 font-mono text-xs font-bold uppercase tracking-[0.14em] text-[#F8FAFC] transition-colors hover:border-[#C6FF00] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                        >
                            Pesan lapangan
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <PublicFooter />
    </div>
</template>
