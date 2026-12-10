<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import DonutChart from '@/Components/DonutChart.vue';
import Panel from '@/Components/Panel.vue';
import StatCard from '@/Components/StatCard.vue';
import TrendChart from '@/Components/TrendChart.vue';
import { Head, Link } from '@inertiajs/vue3';

const stats = [
    {
        label: 'Sesi mendatang',
        value: '4',
        delta: '1',
        trend: 'up',
        tone: 'violet',
        points: [1, 2, 2, 3, 2, 3, 3, 4],
        icon: [
            'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        ],
    },
    {
        label: 'Jam di lapangan',
        value: '18j',
        delta: '12,5%',
        trend: 'up',
        tone: 'pink',
        points: [6, 8, 7, 11, 10, 14, 13, 18],
        icon: ['M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
    },
    {
        label: 'Pengeluaran bulan ini',
        value: 'Rp 1,2 jt',
        delta: '8,2%',
        trend: 'down',
        tone: 'amber',
        points: [18, 16, 17, 14, 15, 13, 12, 11],
        icon: [
            'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Rasio menang',
        value: '64%',
        delta: '5,1%',
        trend: 'up',
        tone: 'emerald',
        points: [48, 51, 49, 55, 57, 55, 61, 64],
        icon: [
            'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        ],
    },
];

const playSegments = [
    { label: 'Ganda', value: 58, color: '#0052CC' },
    { label: 'Tunggal', value: 27, color: '#166534' },
    { label: 'Kelas', value: 15, color: '#92400E' },
];

const bookings = [
    { court: 'Court 1 · Indoor', date: 'Sel, 10 Des', time: '19:00 – 20:30', status: 'Terkonfirmasi', price: 'Rp 240rb' },
    { court: 'Court 3 · Outdoor', date: 'Jum, 13 Des', time: '17:00 – 18:30', status: 'Menunggu', price: 'Rp 180rb' },
    { court: 'Centre court', date: 'Min, 15 Des', time: '09:00 – 10:30', status: 'Terkonfirmasi', price: 'Rp 260rb' },
    { court: 'Court 2 · Indoor', date: 'Sen, 9 Des', time: '20:00 – 21:30', status: 'Selesai', price: 'Rp 240rb' },
];

const statusStyles = {
    Terkonfirmasi: 'bg-status-available text-status-available-ink',
    Menunggu: 'bg-status-pending text-status-pending-ink',
    Selesai: 'bg-status-maintenance text-status-maintenance-ink',
};

const requests = [
    { name: 'Maya Kusuma', message: 'Cari partner ganda, Kamis jam 7 malam.', time: '12m' },
    { name: 'Arif Nugroho', message: 'Butuh satu pemain lagi untuk Sabtu pagi.', time: '45m' },
    { name: 'Coach Dimas', message: 'Dua slot klinik terbuka untuk pemula.', time: '2j' },
];

const chartSeries = [
    { name: 'Sesi', color: '#0052CC', points: [4, 6, 5, 9, 7, 12] },
    { name: 'Jam', color: '#166534', points: [6, 9, 8, 14, 11, 18] },
];

const chartLabels = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const favouriteCourts = [
    { name: 'Court 1 · Indoor', plays: 14, share: 65 },
    { name: 'Centre court', plays: 8, share: 37 },
    { name: 'Court 3 · Outdoor', plays: 5, share: 23 },
];
</script>

<template>
    <Head title="Permainan saya" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Permainan saya
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Sesi, pengeluaran, dan lapangan favorit Anda
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-5 xl:grid-cols-12">
                <div class="grid gap-5 sm:grid-cols-2 xl:col-span-9 xl:grid-cols-4">
                    <StatCard
                        v-for="stat in stats"
                        :key="stat.label"
                        v-bind="stat"
                    >
                        <template #icon>
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                class="h-5 w-5"
                                aria-hidden="true"
                            >
                                <path
                                    v-for="d in stat.icon"
                                    :key="d"
                                    :d="d"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </template>
                    </StatCard>
                </div>

                <Panel
                    class="xl:col-span-3"
                    title="Komposisi permainan"
                    subtitle="Musim ini · 28 sesi"
                >
                    <div class="flex flex-col items-center gap-4">
                        <DonutChart
                            :segments="playSegments"
                            center-value="28"
                            center-label="Sesi"
                        />
                        <div class="w-full space-y-3">
                            <div
                                v-for="segment in playSegments"
                                :key="segment.label"
                                class="flex items-center gap-2 text-xs"
                            >
                                <span
                                    class="h-2.5 w-2.5 rounded-full"
                                    :style="{ backgroundColor: segment.color }"
                                />
                                <span class="font-medium text-slate-500">
                                    {{ segment.label }}
                                </span>
                                <span class="ms-auto font-bold text-slate-900">
                                    {{ segment.value }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </Panel>
            </div>

            <div class="grid gap-5 xl:grid-cols-12">
                <Panel
                    class="xl:col-span-8"
                    title="Booking saya"
                    subtitle="Sesi mendatang dan terakhir"
                >
                    <template #actions>
                        <span
                            class="rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400"
                        >
                            Bulan ini
                        </span>
                    </template>

                    <div class="-mx-5 overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[10px] font-bold uppercase tracking-wide text-slate-400"
                                >
                                    <th class="px-5 pb-3 font-bold">Lapangan</th>
                                    <th class="px-3 pb-3 font-bold">Tanggal</th>
                                    <th class="px-3 pb-3 font-bold">Waktu</th>
                                    <th class="px-3 pb-3 font-bold">Status</th>
                                    <th class="px-5 pb-3 text-right font-bold">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="booking in bookings"
                                    :key="booking.court + booking.date"
                                    class="border-t border-slate-100"
                                >
                                    <td class="px-5 py-3 font-semibold text-slate-800">
                                        {{ booking.court }}
                                    </td>
                                    <td class="px-3 py-3 text-slate-500">
                                        {{ booking.date }}
                                    </td>
                                    <td class="px-3 py-3 font-medium text-slate-600">
                                        {{ booking.time }}
                                    </td>
                                    <td class="px-3 py-3">
                                        <span
                                            :class="[
                                                'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                                statusStyles[booking.status],
                                            ]"
                                        >
                                            {{ booking.status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right font-bold text-slate-800">
                                        {{ booking.price }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </Panel>

                <Panel
                    class="xl:col-span-4"
                    title="Cari partner"
                    subtitle="Pemain di sekitar Anda"
                >
                    <ul class="space-y-4">
                        <li
                            v-for="request in requests"
                            :key="request.name"
                            class="flex gap-3"
                        >
                            <Avatar :name="request.name" size="sm" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-baseline justify-between gap-2">
                                    <p class="truncate text-xs font-semibold text-slate-800">
                                        {{ request.name }}
                                    </p>
                                    <span class="shrink-0 text-[10px] text-slate-400">
                                        {{ request.time }}
                                    </span>
                                </div>
                                <p class="mt-0.5 line-clamp-2 text-[11px] leading-relaxed text-slate-500">
                                    {{ request.message }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </Panel>
            </div>

            <div class="grid gap-5 xl:grid-cols-12">
                <Panel
                    class="xl:col-span-7"
                    title="Aktivitas Anda"
                    subtitle="Sesi dan jam per bulan"
                >
                    <template #actions>
                        <div class="flex gap-3">
                            <span
                                v-for="series in chartSeries"
                                :key="series.name"
                                class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-500"
                            >
                                <span
                                    class="h-2 w-2 rounded-full"
                                    :style="{ backgroundColor: series.color }"
                                />
                                {{ series.name }}
                            </span>
                        </div>
                    </template>
                    <TrendChart :series="chartSeries" :labels="chartLabels" />
                </Panel>

                <Panel
                    class="xl:col-span-5"
                    title="Lapangan favorit"
                    subtitle="Paling sering Anda main"
                >
                    <ul class="space-y-4">
                        <li v-for="court in favouriteCourts" :key="court.name">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="truncate text-xs font-semibold text-slate-700">
                                    {{ court.name }}
                                </p>
                                <span class="shrink-0 text-[11px] font-bold text-slate-900">
                                    {{ court.plays }} kali
                                </span>
                            </div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-slate-100">
                                <div
                                    class="h-full rounded-full bg-brand-500"
                                    :style="{ width: `${court.share}%` }"
                                />
                            </div>
                        </li>
                    </ul>

                    <Link
                        :href="route('profile.edit')"
                        class="mt-6 flex items-center justify-between rounded-2xl bg-canvas p-4 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                    >
                        <div>
                            <p class="text-xs font-bold text-slate-800">
                                Perbarui profil Anda
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500">
                                Level dan preferensi membantu kami menemukan lawan.
                            </p>
                        </div>
                        <span class="ms-3 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white text-brand-600 shadow-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </Link>
                </Panel>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
