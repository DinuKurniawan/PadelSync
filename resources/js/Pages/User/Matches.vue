<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Panel from '@/Components/Panel.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    level: { type: Object, required: true },
    stats: { type: Object, required: true },
    events: { type: Array, required: true },
    matches: { type: Array, required: true },
});

const levelMeta = {
    beginner: { chip: 'bg-slate-100 text-slate-600' },
    bronze: { chip: 'bg-status-pending text-status-pending-ink' },
    silver: { chip: 'bg-status-maintenance text-status-maintenance-ink' },
    gold: { chip: 'bg-status-available text-status-available-ink' },
};

const typeMeta = {
    americano: { label: 'Americano' },
    mexicano: { label: 'Mexicano' },
};

const tournamentLevelMeta = {
    beginner: 'Pemula',
    intermediate: 'Menengah',
    advanced: 'Mahir',
    open: 'Terbuka',
};

const statusMeta = {
    scheduled: { label: 'Terjadwal', chip: 'bg-status-booked text-status-booked-ink' },
    confirmed: { label: 'Terkonfirmasi', chip: 'bg-status-available text-status-available-ink' },
    pending: { label: 'Menunggu', chip: 'bg-status-pending text-status-pending-ink' },
    waitlisted: { label: 'Daftar tunggu', chip: 'bg-slate-100 text-slate-600' },
};

const statTiles = [
    { key: 'upcoming_events', label: 'Event mendatang', suffix: '' },
    { key: 'matches_played', label: 'Pertandingan', suffix: '' },
    { key: 'wins', label: 'Kemenangan', suffix: '' },
    { key: 'win_rate', label: 'Rasio menang', suffix: '%' },
];

const formatDate = (iso) =>
    new Date(iso).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });

const formatTime = (iso) =>
    new Date(iso).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
    });

const formatPrice = (value) =>
    value > 0 ? `Rp ${value.toLocaleString('id-ID')}` : 'Gratis';

const eventKind = (event) =>
    event.kind === 'tournament'
        ? `Turnamen · ${tournamentLevelMeta[event.level] ?? 'Terbuka'}`
        : `Open play · ${typeMeta[event.type]?.label ?? 'Americano'}`;

const roundLabel = (match) =>
    match.round === match.total_rounds ? 'Final' : `Babak ${match.round}`;
</script>

<template>
    <Head title="Match & turnamen" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Match & turnamen
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Aktivitas komunitas, hasil pertandingan, dan level Anda
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-5 xl:grid-cols-12">
                <div
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-600 to-brand-500 p-5 text-white shadow-card xl:col-span-4"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-white/70">
                                Level pemain
                            </p>
                            <p class="mt-1 text-2xl font-bold tracking-tight">
                                {{ level.label }}
                            </p>
                        </div>
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/15">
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
                                    d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497"
                                />
                            </svg>
                        </span>
                    </div>
                    <span
                        :class="[
                            'mt-4 inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold',
                            levelMeta[level.key]?.chip ?? levelMeta.beginner.chip,
                        ]"
                    >
                        Kategori klub
                    </span>
                    <p class="mt-3 text-[11px] leading-relaxed text-white/70">
                        Level ditetapkan oleh klub berdasarkan hasil dan
                        keikutsertaan Anda.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 xl:col-span-8 xl:grid-cols-4">
                    <div
                        v-for="tile in statTiles"
                        :key="tile.key"
                        class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                    >
                        <p class="text-xs font-medium text-slate-500">
                            {{ tile.label }}
                        </p>
                        <p class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900">
                            {{ stats[tile.key] }}{{ tile.suffix }}
                        </p>
                    </div>
                </div>
            </div>

            <Panel
                title="Event terdaftar"
                subtitle="Sesi open play dan turnamen mendatang"
            >
                <div
                    v-if="events.length === 0"
                    class="rounded-xl bg-canvas px-4 py-10 text-center"
                >
                    <p class="text-sm font-semibold text-slate-800">
                        Belum ada event terdaftar
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Ikuti sesi Americano, Mexicano, atau turnamen klub untuk
                        melihatnya di sini.
                    </p>
                </div>

                <div v-else class="-mx-5 overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 pb-3 font-bold">Event</th>
                                <th class="px-3 pb-3 font-bold">Jadwal</th>
                                <th class="px-3 pb-3 font-bold">Harga</th>
                                <th class="px-5 pb-3 text-right font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="event in events"
                                :key="event.key"
                                class="border-t border-slate-100"
                            >
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-slate-800">
                                        {{ event.title }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{ eventKind(event) }}
                                    </p>
                                </td>
                                <td class="px-3 py-3 text-slate-500">
                                    <p class="font-medium text-slate-600">
                                        {{ formatDate(event.starts_at) }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">
                                        {{ formatTime(event.starts_at) }}
                                        <template v-if="event.ends_at">
                                            – {{ formatTime(event.ends_at) }}
                                        </template>
                                    </p>
                                </td>
                                <td class="px-3 py-3 font-semibold text-slate-700">
                                    {{ formatPrice(event.price) }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            statusMeta[event.status]?.chip ?? statusMeta.pending.chip,
                                        ]"
                                    >
                                        {{ statusMeta[event.status]?.label ?? 'Menunggu' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>

            <Panel
                title="Riwayat pertandingan"
                subtitle="Hasil skor pertandingan resmi klub"
            >
                <div
                    v-if="matches.length === 0"
                    class="rounded-xl bg-canvas px-4 py-10 text-center"
                >
                    <p class="text-sm font-semibold text-slate-800">
                        Belum ada pertandingan tercatat
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Skor pertandingan turnamen yang sudah dimainkan akan
                        tampil di sini.
                    </p>
                </div>

                <div v-else class="-mx-5 overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 pb-3 font-bold">Tanggal</th>
                                <th class="px-3 pb-3 font-bold">Turnamen</th>
                                <th class="px-3 pb-3 font-bold">Babak</th>
                                <th class="px-3 pb-3 font-bold">Lawan</th>
                                <th class="px-3 pb-3 font-bold">Skor</th>
                                <th class="px-5 pb-3 text-right font-bold">Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(match, index) in matches"
                                :key="`${match.tournament}-${match.round}-${index}`"
                                class="border-t border-slate-100"
                            >
                                <td class="px-5 py-3 text-slate-500">
                                    {{ formatDate(match.played_at) }}
                                </td>
                                <td class="px-3 py-3 font-semibold text-slate-800">
                                    {{ match.tournament }}
                                </td>
                                <td class="px-3 py-3 text-slate-500">
                                    {{ roundLabel(match) }}
                                </td>
                                <td class="px-3 py-3 text-slate-600">
                                    {{ match.opponent }}
                                </td>
                                <td class="px-3 py-3 font-bold text-slate-900">
                                    {{ match.score }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            match.won
                                                ? 'bg-status-available text-status-available-ink'
                                                : 'bg-rose-50 text-rose-600',
                                        ]"
                                    >
                                        {{ match.won ? 'Menang' : 'Kalah' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>
    </AuthenticatedLayout>
</template>
