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

    return [...new Set(items.map((item) => item.topic))].map((topic) => ({
        topic,
        items: items.filter((item) => item.topic === topic),
    }));
});
</script>

<template>
    <Head title="Tentang & FAQ" />

    <div class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
        <PublicNavbar />

        <main>
            <!-- Masthead -->
            <section
                class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
                aria-labelledby="about-heading"
            >
                <div
                    class="flex flex-wrap items-center justify-between gap-2 border-b border-[#0F172A] py-3 font-mono text-[9px] uppercase tracking-[0.18em]"
                >
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2">
                        <Link href="/" class="text-[#475569] hover:text-[#0052CC]">Beranda</Link>
                        <span class="text-[#94A3B8]" aria-hidden="true">/</span>
                        <span class="text-[#0052CC]">Tentang & FAQ</span>
                    </nav>
                    <p class="text-[#64748B]">Berkas klub · Edisi 2026</p>
                </div>

                <div
                    class="grid gap-x-12 gap-y-10 py-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-end lg:py-16"
                >
                    <div>
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                        >
                            Tentang PadelSync
                        </p>
                        <h1
                            id="about-heading"
                            class="mt-5 font-serif text-[clamp(2.75rem,7vw,5.5rem)] leading-[0.94] tracking-[-0.02em]"
                        >
                            Klub yang dibangun dari
                            <span class="italic text-[#0052CC]">kebiasaan main.</span>
                        </h1>
                        <p
                            class="mt-6 max-w-lg text-[15px] leading-relaxed text-[#475569]"
                        >
                            Kami tidak mulai dari gedung, tapi dari orang yang
                            datang setiap minggu. Enam lapangan, satu akademi,
                            dan komunitas yang tumbuh dari kebiasaan sederhana:
                            main bareng, lalu ngobrol setelahnya.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-5">
                            <a
                                href="#cerita"
                                class="inline-flex items-center gap-2 bg-[#0A192F] px-5 py-3 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2"
                            >
                                Baca ceritanya
                                <span aria-hidden="true">↓</span>
                            </a>
                            <a
                                href="#faq"
                                class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-[#0052CC] underline decoration-2 underline-offset-4 transition-colors hover:text-[#0A192F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-4"
                            >
                                Langsung ke FAQ
                            </a>
                        </div>
                    </div>

                    <figure>
                        <img
                            src="/images/facility-cafe.avif"
                            alt="Area kafe PadelSync dengan pemain yang duduk setelah sesi"
                            width="1400"
                            height="933"
                            class="block h-auto w-full border border-[#E2E8F0]"
                            loading="eager"
                            decoding="async"
                        />
                        <figcaption
                            class="mt-2 flex flex-wrap justify-between gap-2 border-t border-[#E2E8F0] pt-2 font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]"
                        >
                            <span>Kafe klub · sisi timur</span>
                            <span>Buka setiap hari 07.00 – 23.00</span>
                        </figcaption>
                    </figure>
                </div>
            </section>

            <!-- Profile -->
            <section
                id="cerita"
                class="scroll-mt-24 border-t border-[#0F172A]"
                aria-labelledby="story-heading"
            >
                <div
                    class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[13rem_1fr] lg:gap-16 lg:px-8 lg:py-20"
                >
                    <div class="lg:sticky lg:top-28 lg:self-start">
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#0052CC]"
                        >
                            01 / Profil klub
                        </p>
                        <h2
                            id="story-heading"
                            class="mt-3 font-serif text-3xl leading-[1.05] tracking-tight sm:text-4xl"
                        >
                            Cerita<br />berdirinya.
                        </h2>
                        <p class="mt-4 text-[13px] leading-relaxed text-[#475569]">
                            Dari grup WhatsApp berisi empat puluh orang, jadi
                            kompleks enam lapangan.
                        </p>
                    </div>

                    <div>
                        <p
                            class="text-lg leading-relaxed text-[#334155] sm:text-xl sm:leading-relaxed"
                        >
                            <span
                                class="float-left mr-3 mt-1 font-serif text-[4.5rem] leading-[0.7] text-[#0052CC]"
                                aria-hidden="true"
                                >P</span
                            >
                            PadelSync dimulai pada 2019 oleh tiga teman yang
                            kesulitan mencari lapangan tetap. Mereka menyewa dua
                            lapangan, mengumpulkan teman main, dan membuka slot
                            untuk siapa saja yang mau ikut — tanpa perlu punya
                            tim atau kenalan dulu.
                        </p>

                        <div class="mt-6 grid gap-6 sm:grid-cols-2">
                            <p class="text-sm leading-relaxed text-[#475569]">
                                Permintaan tumbuh lebih cepat dari jadwal
                                sewaan. Pada 2021, arena pertama dengan tiga
                                lapangan indoor dibuka. Dua tahun kemudian
                                kompleks ini lengkap: enam lapangan dengan tiga
                                tipe permukaan, kafe, loker berkeypad, dan area
                                recovery.
                            </p>
                            <p class="text-sm leading-relaxed text-[#475569]">
                                Visi komunitasnya tidak berubah. Pemain baru
                                boleh datang sendiri, dipasangkan dengan grup
                                yang levelnya mirip, dan tidak perlu sudah jago
                                untuk diterima. Akademi dibuka pada 2025 supaya
                                jalur dari “baru coba” ke “ikut turnamen” punya
                                tangga yang jelas.
                            </p>
                        </div>

                        <figure class="mt-10">
                            <img
                                src="/images/court-indoor.avif"
                                alt="Lapangan padel indoor PadelSync dengan turf biru dan dinding kaca"
                                width="960"
                                height="636"
                                class="block h-auto w-full border border-[#E2E8F0]"
                                loading="lazy"
                                decoding="async"
                            />
                            <figcaption
                                class="mt-2 flex flex-wrap justify-between gap-2 border-t border-[#E2E8F0] pt-2 font-mono text-[9px] uppercase tracking-[0.14em] text-[#64748B]"
                            >
                                <span>Court A–B · indoor AC</span>
                                <span>Turf WPT · 6 meter ceiling</span>
                            </figcaption>
                        </figure>

                        <dl class="mt-10 border-t border-[#0F172A]">
                            <div
                                v-for="milestone in milestones"
                                :key="milestone.year"
                                class="grid gap-1 border-b border-[#E2E8F0] py-4 sm:grid-cols-[5rem_1fr] sm:gap-6"
                            >
                                <dt
                                    class="font-mono text-[11px] font-bold tabular-nums text-[#0052CC]"
                                >
                                    {{ milestone.year }}
                                </dt>
                                <dd>
                                    <p class="text-sm font-bold">
                                        {{ milestone.title }}
                                    </p>
                                    <p
                                        class="mt-1 text-[13px] leading-relaxed text-[#475569]"
                                    >
                                        {{ milestone.detail }}
                                    </p>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>

            <!-- Vision -->
            <section class="bg-[#C6FF00] text-[#0A192F]">
                <div
                    class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16"
                >
                    <p class="font-mono text-[10px] uppercase tracking-[0.22em]">
                        Visi komunitas
                    </p>
                    <blockquote
                        class="mt-6 max-w-4xl font-serif text-[clamp(2rem,4.6vw,3.75rem)] leading-[1.04] tracking-[-0.01em]"
                    >
                        “Kalau lapangan penuh tapi tidak ada yang saling kenal,
                        itu cuma gedung.
                        <span class="italic">Klub itu soal orangnya.</span>”
                    </blockquote>
                    <div
                        class="mt-8 flex flex-wrap items-end justify-between gap-4 border-t border-[#0A192F]/25 pt-4"
                    >
                        <p class="text-[13px] font-semibold">
                            — Tiga pendiri PadelSync, 2019
                        </p>
                        <p
                            class="font-mono text-[9px] uppercase tracking-[0.14em] text-[#0A192F]/70"
                        >
                            1.200+ anggota aktif · 6 lapangan · 4 pelatih
                        </p>
                    </div>
                </div>
            </section>

            <!-- House rules -->
            <section
                id="peraturan"
                class="scroll-mt-24 border-t border-[#0F172A]"
                aria-labelledby="rules-heading"
            >
                <div
                    class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[13rem_1fr] lg:gap-16 lg:px-8 lg:py-20"
                >
                    <div class="lg:sticky lg:top-28 lg:self-start">
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#0052CC]"
                        >
                            02 / Peraturan rumah
                        </p>
                        <h2
                            id="rules-heading"
                            class="mt-3 font-serif text-3xl leading-[1.05] tracking-tight sm:text-4xl"
                        >
                            Aturan<br />di lapangan.
                        </h2>
                        <p class="mt-4 text-[13px] leading-relaxed text-[#475569]">
                            Sedikit, jelas, dan berlaku sama untuk semua orang.
                        </p>
                    </div>

                    <div>
                        <p class="max-w-xl text-sm leading-relaxed text-[#475569]">
                            Aturan ini menjaga lapangan tetap layak dipakai dan
                            slot semua orang tetap adil. Resepsionis berhak
                            menegur pemain yang melanggar; pelanggaran berulang
                            bisa membuat booking dibatalkan tanpa refund.
                        </p>

                        <ol class="mt-8 border-t border-[#0F172A]">
                            <li
                                v-for="(rule, index) in houseRules"
                                :key="rule.title"
                                class="grid gap-3 border-b border-[#E2E8F0] py-5 sm:grid-cols-[3rem_1fr] sm:gap-6"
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
                                            class="text-base font-bold tracking-tight"
                                        >
                                            {{ rule.title }}
                                        </h3>
                                        <span
                                            class="border border-[#E2E8F0] bg-white px-2 py-0.5 font-mono text-[8px] uppercase tracking-[0.12em] text-[#475569]"
                                        >
                                            {{ rule.tag }}
                                        </span>
                                    </div>
                                    <p
                                        class="mt-1.5 max-w-xl text-[13px] leading-relaxed text-[#475569]"
                                    >
                                        {{ rule.detail }}
                                    </p>
                                </div>
                            </li>
                        </ol>

                        <p
                            class="mt-6 flex flex-wrap items-center gap-2 font-mono text-[9px] uppercase tracking-[0.12em] text-[#64748B]"
                        >
                            <span
                                class="inline-block h-2.5 w-2.5 bg-[#C6FF00]"
                                aria-hidden="true"
                            ></span>
                            Kebijakan hujan outdoor: reschedule gratis atau
                            kredit 100%
                        </p>
                    </div>
                </div>
            </section>

            <!-- FAQ -->
            <section
                id="faq"
                class="scroll-mt-24 border-t border-[#0F172A] bg-white"
                aria-labelledby="faq-heading"
            >
                <div
                    class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[13rem_1fr] lg:gap-16 lg:px-8 lg:py-20"
                >
                    <div class="lg:sticky lg:top-28 lg:self-start">
                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#0052CC]"
                        >
                            03 / Tanya jawab
                        </p>
                        <h2
                            id="faq-heading"
                            class="mt-3 font-serif text-3xl leading-[1.05] tracking-tight sm:text-4xl"
                        >
                            Yang sering<br />ditanyakan.
                        </h2>
                        <p class="mt-4 text-[13px] leading-relaxed text-[#475569]">
                            Belum terjawab? Admin membalas lewat WhatsApp pada
                            jam operasional.
                        </p>
                    </div>

                    <div>
                        <div
                            v-for="group in faqGroups"
                            :key="group.topic"
                            class="mb-10 last:mb-0"
                        >
                            <h3
                                class="border-b border-[#0F172A] pb-2 font-mono text-[10px] uppercase tracking-[0.18em] text-[#475569]"
                            >
                                {{ group.topic }}
                            </h3>

                            <details
                                v-for="(item, index) in group.items"
                                :key="item.question"
                                class="group border-b border-[#E2E8F0]"
                            >
                                <summary
                                    class="flex cursor-pointer list-none items-start justify-between gap-6 py-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] focus-visible:ring-offset-2 [&::-webkit-details-marker]:hidden"
                                >
                                    <span class="flex gap-3">
                                        <span
                                            class="mt-0.5 font-mono text-[9px] tabular-nums text-[#0052CC]"
                                            aria-hidden="true"
                                            >{{
                                                String(index + 1).padStart(
                                                    2,
                                                    '0',
                                                )
                                            }}</span
                                        >
                                        <span
                                            class="text-[15px] font-semibold leading-snug"
                                            >{{ item.question }}</span
                                        >
                                    </span>
                                    <span
                                        class="mt-0.5 font-mono text-lg leading-none text-[#0052CC] transition-transform group-open:rotate-45"
                                        aria-hidden="true"
                                        >+</span
                                    >
                                </summary>
                                <p
                                    class="mb-4 max-w-2xl pl-8 text-[13px] leading-relaxed text-[#475569]"
                                >
                                    {{ item.answer }}
                                </p>
                            </details>
                        </div>

                        <p class="mt-2 text-[13px] text-[#475569]">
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
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section class="border-t border-[#0F172A]">
                <div
                    class="mx-auto max-w-6xl px-4 py-14 text-center sm:px-6 lg:px-8 lg:py-20"
                >
                    <p
                        class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#0052CC]"
                    >
                        Masih ada yang belum terjawab?
                    </p>
                    <h2
                        class="mx-auto mt-4 max-w-2xl font-serif text-4xl leading-[1.02] tracking-tight sm:text-5xl"
                    >
                        Tanya langsung ke admin.
                    </h2>
                    <p
                        class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-[#475569]"
                    >
                        Balasan paling cepat lewat WhatsApp pada jam operasional.
                        Untuk booking, langsung pilih lapangan dan slot yang
                        kosong.
                    </p>
                    <div
                        class="mt-7 flex flex-wrap items-center justify-center gap-3"
                    >
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 bg-[#0A192F] px-6 py-3.5 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-[#C6FF00] transition-colors hover:bg-[#0D2138] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2"
                        >
                            WhatsApp admin
                            <span aria-hidden="true">→</span>
                        </a>
                        <Link
                            :href="bookingUrl"
                            class="inline-flex items-center gap-2 border border-[#0A192F] px-6 py-3.5 font-mono text-[10px] font-bold uppercase tracking-[0.16em] transition-colors hover:bg-[#0A192F] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A192F] focus-visible:ring-offset-2"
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
