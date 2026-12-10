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
        label: 'Booking hari ini',
        value: '38',
        delta: '12,5%',
        trend: 'up',
        tone: 'violet',
        points: [18, 22, 20, 26, 24, 31, 29, 38],
        icon: [
            'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        ],
    },
    {
        label: 'Pendapatan bulan ini',
        value: 'Rp 48,2 jt',
        delta: '8,4%',
        trend: 'up',
        tone: 'pink',
        points: [26, 31, 29, 36, 34, 42, 40, 48],
        icon: [
            'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Okupansi lapangan',
        value: '76%',
        delta: '4,1%',
        trend: 'up',
        tone: 'amber',
        points: [58, 62, 60, 68, 66, 72, 70, 76],
        icon: [
            'M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z',
            'M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z',
        ],
    },
    {
        label: 'Anggota baru',
        value: '124',
        delta: '2,3%',
        trend: 'down',
        tone: 'emerald',
        points: [34, 30, 38, 36, 33, 35, 31, 29],
        icon: [
            'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        ],
    },
];

const slotSegments = [
    { label: 'Jam sibuk', value: 52, color: '#0052CC' },
    { label: 'Luar sibuk', value: 31, color: '#166534' },
    { label: 'Akhir pekan', value: 17, color: '#92400E' },
];

const bookings = [
    { name: 'Hanna Putri', court: 'Court 1 · Indoor', time: '08:00 – 09:30', status: 'Lunas', amount: 'Rp 240rb' },
    { name: 'Terry Halim', court: 'Court 2 · Indoor', time: '10:00 – 11:30', status: 'Lunas', amount: 'Rp 240rb' },
    { name: 'Wilson Prasetyo', court: 'Centre court', time: '13:00 – 14:30', status: 'Menunggu', amount: 'Rp 260rb' },
    { name: 'Adison Saputra', court: 'Court 3 · Outdoor', time: '16:00 – 17:30', status: 'Lunas', amount: 'Rp 180rb' },
    { name: 'Maya Kusuma', court: 'Court 1 · Indoor', time: '19:00 – 20:30', status: 'Refund', amount: 'Rp 240rb' },
];

const statusStyles = {
    Lunas: 'bg-status-booked text-status-booked-ink',
    Menunggu: 'bg-status-pending text-status-pending-ink',
    Refund: 'bg-status-maintenance text-status-maintenance-ink',
};

const requests = [
    { name: 'Dinda Ayu', message: 'Bisa geser match jam 7 ke jam 8?', time: '2m' },
    { name: 'Reza Pratama', message: 'Menambah dua pemain untuk klinik besok.', time: '18m' },
    { name: 'Bagas Wirawan', message: 'Lampu Court 2 berkedip semalam.', time: '1j' },
    { name: 'Sari Melati', message: 'Minta refund untuk booking yang kehujanan.', time: '3j' },
];

const chartSeries = [
    { name: 'Booking', color: '#0052CC', points: [24, 30, 28, 38, 34, 46] },
    { name: 'Pemain ulang', color: '#166534', points: [10, 14, 13, 19, 17, 24] },
];

const chartLabels = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const courts = [
    { name: 'Court 1 · Indoor', bookings: 214, occupancy: 92 },
    { name: 'Court 2 · Indoor', bookings: 187, occupancy: 78 },
    { name: 'Court 3 · Outdoor', bookings: 156, occupancy: 64 },
    { name: 'Centre court', bookings: 121, occupancy: 51 },
];
</script>

<template>
    <Head title="Ikhtisar klub" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Ikhtisar klub
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Performa klub sekilas · Desember 2026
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
                    title="Rincian slot"
                    subtitle="Hari ini · 38 booking"
                >
                    <div class="flex flex-col items-center gap-4">
                        <DonutChart
                            :segments="slotSegments"
                            center-value="76%"
                            center-label="Terisi"
                        />
                        <div class="w-full space-y-3">
                            <div
                                v-for="segment in slotSegments"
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
                    title="Booking terbaru"
                    subtitle="Reservasi terakhir di semua lapangan"
                >
                    <template #actions>
                        <span
                            class="rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400"
                        >
                            Live
                        </span>
                    </template>

                    <div class="-mx-5 overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left text-xs">
                            <thead>
                                <tr
                                    class="text-[10px] font-bold uppercase tracking-wide text-slate-400"
                                >
                                    <th class="px-5 pb-3 font-bold">Pemain</th>
                                    <th class="px-3 pb-3 font-bold">Lapangan</th>
                                    <th class="px-3 pb-3 font-bold">Waktu</th>
                                    <th class="px-3 pb-3 font-bold">Status</th>
                                    <th class="px-5 pb-3 text-right font-bold">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="booking in bookings"
                                    :key="booking.name"
                                    class="border-t border-slate-100"
                                >
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <Avatar :name="booking.name" size="sm" />
                                            <span class="font-semibold text-slate-800">
                                                {{ booking.name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-slate-500">
                                        {{ booking.court }}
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
                                    <td
                                        class="px-5 py-3 text-right font-bold text-slate-800"
                                    >
                                        {{ booking.amount }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </Panel>

                <Panel
                    class="xl:col-span-4"
                    title="Permintaan tertunda"
                    subtitle="Menunggu balasan"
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
                    class="xl:col-span-5"
                    title="Tren booking"
                    subtitle="Musim ini"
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
                    class="xl:col-span-3"
                    title="Lapangan populer"
                    subtitle="Berdasarkan okupansi bulan ini"
                >
                    <ul class="space-y-4">
                        <li v-for="court in courts" :key="court.name">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="truncate text-xs font-semibold text-slate-700">
                                    {{ court.name }}
                                </p>
                                <span class="shrink-0 text-[11px] font-bold text-slate-900">
                                    {{ court.occupancy }}%
                                </span>
                            </div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-slate-100">
                                <div
                                    class="h-full rounded-full bg-brand-500"
                                    :style="{ width: `${court.occupancy}%` }"
                                />
                            </div>
                            <p class="mt-1 text-[10px] text-slate-400">
                                {{ court.bookings }} booking
                            </p>
                        </li>
                    </ul>
                </Panel>

                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-700 via-brand-600 to-brand-500 p-6 text-white shadow-card xl:col-span-4"
                >
                    <div
                        class="pointer-events-none absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10"
                    />
                    <div
                        class="pointer-events-none absolute -bottom-16 right-10 h-40 w-40 rounded-full bg-white/10"
                    />
                    <p class="relative text-[10px] font-bold uppercase tracking-[0.14em] text-white/70">
                        Tampilan pemain
                    </p>
                    <h3 class="relative mt-2 text-lg font-bold leading-snug">
                        Lihat klub dari sisi pemain
                    </h3>
                    <p class="relative mt-1 text-xs leading-relaxed text-white/75">
                        Cek sesi mendatang, pengeluaran, dan lapangan favorit
                        dari dashboard pemain.
                    </p>
                    <Link
                        :href="route('dashboard')"
                        class="relative mt-5 inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        Pratinjau tampilan pemain
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
