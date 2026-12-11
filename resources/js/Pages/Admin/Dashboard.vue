<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DonutChart from '@/Components/DonutChart.vue';
import Panel from '@/Components/Panel.vue';
import StatCard from '@/Components/StatCard.vue';
import TrendChart from '@/Components/TrendChart.vue';
import { Head } from '@inertiajs/vue3';

const stats = [
    {
        label: 'Pendapatan hari ini',
        value: 'Rp 12,4 jt',
        delta: '12,5%',
        trend: 'up',
        tone: 'violet',
        points: [18, 22, 20, 26, 24, 31, 29, 38],
        icon: [
            'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Pendapatan bulan ini',
        value: 'Rp 286 jt',
        delta: '8,4%',
        trend: 'up',
        tone: 'pink',
        points: [26, 31, 29, 36, 34, 42, 40, 48],
        icon: [
            'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941',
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
        label: 'Jam terpesan bulan ini',
        value: '1.284 jam',
        delta: '6,2%',
        trend: 'up',
        tone: 'emerald',
        points: [30, 34, 32, 39, 37, 44, 42, 49],
        icon: ['M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
    },
    {
        label: 'Pemain baru bulan ini',
        value: '124',
        delta: '2,3%',
        trend: 'down',
        tone: 'slate',
        points: [34, 30, 38, 36, 33, 35, 31, 29],
        icon: [
            'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        ],
    },
];

const slotSegments = [
    { label: 'Jam sibuk', value: 46, color: '#0052CC' },
    { label: 'Luar sibuk', value: 38, color: '#166534' },
    { label: 'Akhir pekan', value: 16, color: '#92400E' },
];

const courts = [
    {
        name: 'Court 1 · Indoor',
        detail: 'Hanna Putri · 19:00 – 20:30',
        state: 'inUse',
    },
    {
        name: 'Court 2 · Indoor',
        detail: 'Dedi Kurniawan · mulai 20:00',
        state: 'soon',
    },
    {
        name: 'Court 3 · Outdoor',
        detail: 'Slot 20:00 masih tersedia',
        state: 'available',
    },
    {
        name: 'Court 4 · Outdoor',
        detail: 'Maya Kusuma · 19:30 – 21:00',
        state: 'inUse',
    },
    {
        name: 'Court 5 · Indoor',
        detail: 'Klinik pemula · mulai 20:15',
        state: 'soon',
    },
    {
        name: 'Court 6 · Indoor',
        detail: 'Selesai 19:15 · kosong',
        state: 'available',
    },
];

const courtStyles = {
    inUse: {
        label: 'Dipakai',
        dot: 'bg-brand-500',
        chip: 'bg-status-booked text-status-booked-ink',
    },
    soon: {
        label: 'Mulai ≤30 mnt',
        dot: 'bg-status-pending-ink',
        chip: 'bg-status-pending text-status-pending-ink',
    },
    available: {
        label: 'Kosong',
        dot: 'bg-accent-500',
        chip: 'bg-status-available text-status-available-ink',
    },
};

const peakDays = [
    { day: 'Sen', prime: 72, offPeak: 38 },
    { day: 'Sel', prime: 68, offPeak: 34 },
    { day: 'Rab', prime: 75, offPeak: 41 },
    { day: 'Kam', prime: 80, offPeak: 45 },
    { day: 'Jum', prime: 92, offPeak: 58 },
    { day: 'Sab', prime: 88, offPeak: 72 },
    { day: 'Min', prime: 84, offPeak: 66 },
];

const revenueSeries = [
    {
        name: 'Pendapatan',
        color: '#0052CC',
        points: [16.2, 19.4, 17.8, 22.6, 24.1, 31.5, 28.9],
    },
];

const revenueLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

const updatedAt = new Date().toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
});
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
                    Pemantauan harian · Desember 2026
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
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

            <div class="grid gap-5 xl:grid-cols-12">
                <Panel
                    class="xl:col-span-8"
                    title="Status lapangan"
                    subtitle="Pemakaian langsung keenam lapangan"
                >
                    <template #actions>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400"
                        >
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-accent-500" />
                            Live · {{ updatedAt }}
                        </span>
                    </template>

                    <ul class="divide-y divide-slate-100">
                        <li
                            v-for="court in courts"
                            :key="court.name"
                            class="flex items-center gap-3 py-2.5 first:pt-0 last:pb-0"
                        >
                            <span
                                :class="[
                                    'h-2.5 w-2.5 shrink-0 rounded-full',
                                    courtStyles[court.state].dot,
                                ]"
                            />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">
                                    {{ court.name }}
                                </p>
                                <p class="truncate text-[11px] text-slate-500">
                                    {{ court.detail }}
                                </p>
                            </div>
                            <span
                                :class="[
                                    'shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    courtStyles[court.state].chip,
                                ]"
                            >
                                {{ courtStyles[court.state].label }}
                            </span>
                        </li>
                    </ul>
                </Panel>

                <Panel
                    class="xl:col-span-4"
                    title="Rincian slot"
                    subtitle="Komposisi jam terpesan bulan ini"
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
                    class="xl:col-span-7"
                    title="Jam sibuk vs luar sibuk"
                    subtitle="Okupansi rata-rata per hari · persen"
                >
                    <template #actions>
                        <div class="flex gap-3">
                            <span
                                class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-500"
                            >
                                <span class="h-2 w-2 rounded-full bg-brand-500" />
                                Prime time
                            </span>
                            <span
                                class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-500"
                            >
                                <span class="h-2 w-2 rounded-full bg-slate-300" />
                                Off-peak
                            </span>
                        </div>
                    </template>

                    <div class="grid grid-cols-7 gap-2">
                        <div
                            v-for="day in peakDays"
                            :key="day.day"
                            class="flex flex-col items-center gap-2"
                            role="img"
                            :aria-label="`${day.day}: prime time ${day.prime} persen, luar sibuk ${day.offPeak} persen`"
                        >
                            <div class="flex h-36 w-full items-end justify-center gap-1">
                                <div
                                    class="w-2.5 rounded-t bg-brand-500"
                                    :style="{ height: `${day.prime}%` }"
                                />
                                <div
                                    class="w-2.5 rounded-t bg-slate-300"
                                    :style="{ height: `${day.offPeak}%` }"
                                />
                            </div>
                            <span class="text-[10px] font-medium text-slate-400">
                                {{ day.day }}
                            </span>
                        </div>
                    </div>
                </Panel>

                <Panel
                    class="xl:col-span-5"
                    title="Pendapatan mingguan"
                    subtitle="Senin – Minggu ini · juta rupiah"
                >
                    <template #actions>
                        <span class="text-[11px] font-bold text-slate-900">
                            Rp 160,5 jt
                        </span>
                    </template>
                    <TrendChart :series="revenueSeries" :labels="revenueLabels" />
                </Panel>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
