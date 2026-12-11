<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    nextBooking: { type: Object, default: null },
    wallet: { type: Object, required: true },
});

const quickActions = [
    {
        label: 'Book a Court',
        hint: 'Pilih lapangan & slot',
        href: route('bookings.index'),
        icon: 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
    },
    {
        label: 'Join Open Play',
        hint: 'Main bareng komunitas',
        href: route('matches.index'),
        icon: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
    },
    {
        label: 'Top Up Wallet',
        hint: 'Isi saldo jam main',
        href: route('membership.index'),
        icon: 'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3',
    },
];

const pad = (value) => String(value).padStart(2, '0');

const startsAt = computed(() =>
    props.nextBooking ? new Date(props.nextBooking.starts_at) : null,
);
const endsAt = computed(() =>
    props.nextBooking ? new Date(props.nextBooking.ends_at) : null,
);

const dateLabel = computed(() =>
    startsAt.value
        ? startsAt.value.toLocaleDateString('id-ID', {
              weekday: 'long',
              day: 'numeric',
              month: 'long',
              year: 'numeric',
          })
        : '',
);

const timeLabel = computed(() => {
    if (!startsAt.value || !endsAt.value) {
        return '';
    }

    const clock = (date) => `${pad(date.getHours())}:${pad(date.getMinutes())}`;

    return `${clock(startsAt.value)} – ${clock(endsAt.value)}`;
});

const now = ref(Date.now());
let timer = null;

onMounted(() => {
    timer = setInterval(() => {
        now.value = Date.now();
    }, 1000);
});

onBeforeUnmount(() => clearInterval(timer));

const countdown = computed(() => {
    if (!startsAt.value) {
        return '';
    }

    if (now.value >= endsAt.value.getTime()) {
        return 'Selesai';
    }

    const total = Math.floor((startsAt.value.getTime() - now.value) / 1000);

    if (total <= 0) {
        return 'Sedang berlangsung';
    }

    const days = Math.floor(total / 86400);
    const hours = Math.floor((total % 86400) / 3600);
    const minutes = Math.floor((total % 3600) / 60);
    const seconds = total % 60;

    return days > 0
        ? `${days} hari ${pad(hours)}:${pad(minutes)}:${pad(seconds)}`
        : `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
});

const qrDataUrl = ref('');

watch(
    () => props.nextBooking?.code,
    async (code) => {
        qrDataUrl.value = code
            ? await QRCode.toDataURL(code, { margin: 1, width: 320 })
            : '';
    },
    { immediate: true },
);

const balanceLabel = computed(
    () =>
        `${Number(props.wallet.balance ?? 0).toLocaleString('id-ID', {
            maximumFractionDigits: 1,
        })} jam`,
);
</script>

<template>
    <Head title="Ringkasan" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Ringkasan
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Jadwal main terdekat, saldo, dan aksi cepat Anda
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-5 xl:grid-cols-12">
                <section
                    class="relative overflow-hidden rounded-3xl bg-slate-900 text-white shadow-card xl:col-span-8"
                >
                    <div
                        class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl"
                        aria-hidden="true"
                    />
                    <div
                        class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-accent-400/10 blur-3xl"
                        aria-hidden="true"
                    />

                    <template v-if="nextBooking">
                        <div
                            class="relative grid sm:grid-cols-[1fr_auto]"
                        >
                            <div class="p-6 sm:p-7">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-200"
                                    >
                                        Tiket berikutnya
                                    </span>
                                    <span
                                        class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold text-white ring-1 ring-inset ring-white/15"
                                    >
                                        {{ nextBooking.status }}
                                    </span>
                                </div>

                                <h2
                                    class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl"
                                >
                                    {{ nextBooking.court }}
                                    <span class="font-medium text-slate-400">
                                        · {{ nextBooking.court_type }}
                                    </span>
                                </h2>

                                <p class="mt-1.5 text-sm text-slate-300">
                                    {{ dateLabel }}
                                </p>
                                <p
                                    class="mt-1 font-mono text-lg font-semibold tracking-tight text-white"
                                >
                                    {{ timeLabel }}
                                </p>

                                <div
                                    class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 ring-1 ring-inset ring-white/15"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-accent-400 motion-safe:animate-pulse"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="text-[11px] font-medium text-slate-300"
                                    >
                                        Mulai dalam
                                    </span>
                                    <span
                                        role="timer"
                                        class="font-mono text-sm font-bold tabular-nums text-white"
                                    >
                                        {{ countdown }}
                                    </span>
                                </div>
                            </div>

                            <div
                                class="relative flex flex-col items-center justify-center gap-2 border-t border-dashed border-white/15 p-6 sm:border-s sm:border-t-0"
                            >
                                <img
                                    v-if="qrDataUrl"
                                    :src="qrDataUrl"
                                    :alt="`QR check-in ${nextBooking.code}`"
                                    class="h-36 w-36 rounded-xl bg-white p-2"
                                    width="144"
                                    height="144"
                                />
                                <div
                                    v-else
                                    class="h-36 w-36 animate-pulse rounded-xl bg-white/10"
                                />
                                <p
                                    class="font-mono text-[11px] font-semibold tracking-[0.18em] text-slate-300"
                                >
                                    {{ nextBooking.code }}
                                </p>
                                <p
                                    class="max-w-[11rem] text-center text-[10px] leading-relaxed text-slate-400"
                                >
                                    Tunjukkan QR ini di resepsionis saat
                                    check-in.
                                </p>
                            </div>
                        </div>
                    </template>

                    <div
                        v-else
                        class="relative flex flex-col items-start gap-4 p-6 sm:p-7"
                    >
                        <span
                            class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-brand-200 ring-1 ring-inset ring-white/15"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                class="h-5 w-5"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"
                                />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-xl font-bold tracking-tight">
                                Belum ada jadwal berikutnya
                            </h2>
                            <p class="mt-1 text-sm text-slate-400">
                                Booking lapangan untuk melihat tiket dan QR
                                check-in di sini.
                            </p>
                        </div>
                        <Link
                            :href="route('bookings.index')"
                            class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-900 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            Book a Court
                        </Link>
                    </div>
                </section>

                <section
                    class="flex flex-col rounded-3xl bg-brand-500 p-6 text-white shadow-card xl:col-span-4"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p
                                class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-100"
                            >
                                Saldo jam bermain
                            </p>
                            <p
                                class="mt-2 text-3xl font-bold tracking-tight tabular-nums"
                            >
                                {{ balanceLabel }}
                            </p>
                        </div>
                        <span
                            class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15 text-white ring-1 ring-inset ring-white/20"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                class="h-5 w-5"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-brand-100">
                        Kredit jam otomatis terpakai saat Anda check-in di
                        lapangan.
                    </p>
                    <Link
                        :href="route('membership.index')"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-full bg-white px-4 py-2.5 text-xs font-bold text-brand-600 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        Top Up Wallet
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-3.5 w-3.5"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"
                            />
                        </svg>
                    </Link>
                </section>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <Link
                    v-for="action in quickActions"
                    :key="action.label"
                    :href="action.href"
                    class="group flex items-center gap-4 rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:ring-brand-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                >
                    <span
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-500"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            class="h-5 w-5"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                :d="action.icon"
                            />
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span
                            class="block text-sm font-bold text-slate-900 group-hover:text-brand-600"
                        >
                            {{ action.label }}
                        </span>
                        <span class="block text-[11px] text-slate-500">
                            {{ action.hint }}
                        </span>
                    </span>
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"
                        />
                    </svg>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
