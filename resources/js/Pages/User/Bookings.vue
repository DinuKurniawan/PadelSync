<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const slots = [
    '07:00 - 08:30',
    '08:30 - 10:00',
    '10:00 - 11:30',
    '11:30 - 13:00',
    '13:00 - 14:30',
    '14:30 - 16:00',
    '16:00 - 17:30',
    '17:30 - 19:00',
    '19:00 - 20:30',
    '20:30 - 22:00',
];

const pad = (value) => String(value).padStart(2, '0');
const iso = (date) =>
    `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
const addDays = (days) => {
    const date = new Date();
    date.setDate(date.getDate() + days);

    return iso(date);
};

const longDate = (value) =>
    new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

const rupiah = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);

const slotStart = (index) => slots[index].split(' - ')[0];
const startsAt = (booking) =>
    new Date(`${booking.date}T${slotStart(booking.slot)}:00`);

const CUTOFF_HOURS = 12;

const kindMeta = {
    lapangan: { label: 'Lapangan', badge: 'bg-brand-50 text-brand-600' },
    kelas: { label: 'Kelas', badge: 'bg-accent-50 text-accent-600' },
    mabar: { label: 'Mabar', badge: 'bg-amber-50 text-amber-700' },
};

const statusMeta = {
    upcoming: { label: 'Terkonfirmasi', badge: 'bg-status-booked text-status-booked-ink' },
    pending: { label: 'Menunggu bayar', badge: 'bg-status-pending text-status-pending-ink' },
    completed: { label: 'Selesai', badge: 'bg-status-maintenance text-status-maintenance-ink' },
    cancelled: { label: 'Dibatalkan', badge: 'bg-status-maintenance text-status-maintenance-ink' },
};

let nextId = 300;

const bookings = ref([
    {
        id: 1,
        code: 'PS-1041',
        kind: 'lapangan',
        title: 'Sewa lapangan · Ganda',
        court: 'Court 1 · Indoor',
        courtId: 'c1',
        date: addDays(2),
        slot: 8,
        status: 'upcoming',
        price: 240000,
    },
    {
        id: 2,
        code: 'PS-1044',
        kind: 'kelas',
        title: 'Kelas Fundamental · Coach Dimas',
        court: 'Court 2 · Indoor',
        courtId: 'c2',
        date: addDays(5),
        slot: 2,
        status: 'upcoming',
        price: 180000,
    },
    {
        id: 3,
        code: 'PS-1046',
        kind: 'mabar',
        title: 'Mabar Komunitas Selasa',
        court: 'Centre court',
        courtId: 'c4',
        date: addDays(9),
        slot: 7,
        status: 'upcoming',
        price: 260000,
    },
    {
        id: 4,
        code: 'PS-1048',
        kind: 'lapangan',
        title: 'Sewa lapangan · Tunggal',
        court: 'Court 3 · Outdoor',
        courtId: 'c3',
        date: addDays(1),
        slot: 4,
        status: 'pending',
        price: 180000,
        payment: {
            channel: 'QRIS',
            number: null,
            expiresAt: Date.now() + 47 * 60 * 1000,
        },
    },
    {
        id: 5,
        code: 'PS-1049',
        kind: 'kelas',
        title: 'Kelas Intermediate · Coach Sari',
        court: 'Court 1 · Indoor',
        courtId: 'c1',
        date: addDays(3),
        slot: 6,
        status: 'pending',
        price: 200000,
        payment: {
            channel: 'VA BCA',
            number: '8808 0812 3456 7890',
            expiresAt: Date.now() + 2 * 60 * 60 * 1000 + 12 * 1000,
        },
    },
    {
        id: 6,
        code: 'PS-1032',
        kind: 'lapangan',
        title: 'Sewa lapangan · Ganda',
        court: 'Court 1 · Indoor',
        courtId: 'c1',
        date: addDays(-6),
        slot: 8,
        status: 'completed',
        price: 240000,
    },
    {
        id: 7,
        code: 'PS-1021',
        kind: 'mabar',
        title: 'Mabar Komunitas Rabu',
        court: 'Court 3 · Outdoor',
        courtId: 'c3',
        date: addDays(-13),
        slot: 5,
        status: 'completed',
        price: 180000,
    },
    {
        id: 8,
        code: 'PS-1009',
        kind: 'kelas',
        title: 'Kelas Pemula · Coach Dimas',
        court: 'Court 2 · Indoor',
        courtId: 'c2',
        date: addDays(-20),
        slot: 1,
        status: 'cancelled',
        price: 150000,
    },
]);

const tab = ref('upcoming');
const toast = ref('');

const upcoming = computed(() =>
    bookings.value
        .filter((booking) => booking.status === 'upcoming')
        .sort((a, b) => a.date.localeCompare(b.date) || a.slot - b.slot),
);

const pending = computed(() =>
    bookings.value
        .filter((booking) => booking.status === 'pending')
        .sort((a, b) => a.payment.expiresAt - b.payment.expiresAt),
);

const history = computed(() =>
    bookings.value
        .filter((booking) => ['completed', 'cancelled'].includes(booking.status))
        .sort((a, b) => b.date.localeCompare(a.date)),
);

const tabs = computed(() => [
    { key: 'upcoming', label: 'Akan datang', count: upcoming.value.length },
    { key: 'pending', label: 'Menunggu bayar', count: pending.value.length },
    { key: 'history', label: 'Riwayat', count: history.value.length },
]);

const now = ref(Date.now());
let clock = null;

onMounted(() => {
    clock = setInterval(() => {
        now.value = Date.now();
    }, 1000);
});

onUnmounted(() => clearInterval(clock));

const countdown = (expiresAt) => {
    const remaining = expiresAt - now.value;

    if (remaining <= 0) {
        return null;
    }

    const total = Math.floor(remaining / 1000);

    return [Math.floor(total / 3600), Math.floor((total % 3600) / 60), total % 60]
        .map(pad)
        .join(':');
};

const canManage = (booking) =>
    startsAt(booking).getTime() - now.value > CUTOFF_HOURS * 60 * 60 * 1000;

const isSlotFree = (courtId, date, slot, ignoreId = null) =>
    !bookings.value.some(
        (booking) =>
            booking.id !== ignoreId &&
            booking.status !== 'cancelled' &&
            booking.courtId === courtId &&
            booking.date === date &&
            booking.slot === slot,
    );

const shareUrl = (booking) =>
    `https://wa.me/?text=${encodeURIComponent(
        [
            'Ayo main padel! 🎾',
            '',
            booking.title,
            `${longDate(booking.date)} · ${slots[booking.slot]}`,
            'PadelSync Arena, Jl. Sport Center No. 12, Jakarta Selatan',
            `Kode booking: ${booking.code}`,
        ].join('\n'),
    )}`;

const reschedule = ref({ show: false, booking: null, date: '', slot: null });

const rescheduleDates = Array.from({ length: 14 }, (_, index) => {
    const date = addDays(index + 1);

    return { value: date, label: longDate(date) };
});

const openReschedule = (booking) => {
    reschedule.value = {
        show: true,
        booking,
        date: rescheduleDates[0].value,
        slot: null,
    };
};

const saveReschedule = () => {
    const { booking, date, slot } = reschedule.value;

    if (!booking || slot === null) {
        return;
    }

    booking.date = date;
    booking.slot = slot;
    reschedule.value.show = false;
    toast.value = `Jadwal ${booking.code} dipindah ke ${longDate(date)} · ${slots[slot]}.`;
};

const cancelTarget = ref(null);

const confirmCancel = () => {
    if (!cancelTarget.value) {
        return;
    }

    cancelTarget.value.status = 'cancelled';
    toast.value = `Booking ${cancelTarget.value.code} dibatalkan. Slot sudah dibebaskan.`;
    cancelTarget.value = null;
};

const markPaid = (booking) => {
    booking.status = 'upcoming';
    booking.payment = null;
    tab.value = 'upcoming';
    toast.value = `Pembayaran ${booking.code} diterima. Jadwal masuk ke daftar akan datang.`;
};

const copied = ref(null);

const copyAccount = async (booking) => {
    try {
        await navigator.clipboard.writeText(
            booking.payment.number.replace(/\s/g, ''),
        );
        copied.value = booking.id;
        setTimeout(() => {
            copied.value = null;
        }, 1500);
    } catch {
        copied.value = null;
    }
};

const nextOccurrence = (booking) => {
    const target = new Date(`${booking.date}T00:00:00`).getDay();
    const base = new Date();
    base.setHours(0, 0, 0, 0);

    let offset = (target - base.getDay() + 7) % 7;
    offset = offset === 0 ? 7 : offset;

    const order = [
        booking.slot,
        ...slots.map((_, index) => index).filter((index) => index !== booking.slot),
    ];

    for (let week = 0; week < 8; week++) {
        const date = new Date(base.getTime() + (offset + week * 7) * 86400000);
        const value = iso(date);

        for (const slot of order) {
            if (isSlotFree(booking.courtId, value, slot)) {
                return { date: value, slot };
            }
        }
    }

    return null;
};

const bookAgain = (booking) => {
    const target = nextOccurrence(booking);

    if (!target) {
        toast.value = 'Belum ada slot kosong dalam 8 minggu ke depan untuk jadwal ini.';
        return;
    }

    const id = ++nextId;

    bookings.value.push({
        id,
        code: `PS-${1000 + id}`,
        kind: booking.kind,
        title: booking.title,
        court: booking.court,
        courtId: booking.courtId,
        date: target.date,
        slot: target.slot,
        status: 'upcoming',
        price: booking.price,
    });

    tab.value = 'upcoming';
    toast.value = `${slots[target.slot]} · ${longDate(target.date)} dipesan lagi.`;
};
</script>

<template>
    <Head title="Booking saya" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Booking saya
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Jadwal aktif, pembayaran tertunda, dan riwayat pemesanan
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div
                v-if="toast"
                class="flex items-start gap-2 rounded-xl bg-accent-50 px-4 py-2.5 text-xs font-semibold text-accent-700 ring-1 ring-accent-200"
            >
                <span>{{ toast }}</span>
                <button
                    type="button"
                    class="ms-auto shrink-0 text-[10px] font-bold uppercase tracking-wide text-accent-600 hover:underline"
                    @click="toast = ''"
                >
                    Tutup
                </button>
            </div>

            <div class="flex gap-1.5 overflow-x-auto pb-1">
                <button
                    v-for="item in tabs"
                    :key="item.key"
                    type="button"
                    :class="[
                        'shrink-0 rounded-full px-4 py-2 text-xs font-bold transition',
                        tab === item.key
                            ? 'bg-brand-500 text-white shadow-card'
                            : 'bg-white text-slate-500 ring-1 ring-slate-900/5 hover:text-brand-600',
                    ]"
                    @click="tab = item.key"
                >
                    {{ item.label }}
                    <span
                        :class="[
                            'ms-1.5 rounded-full px-1.5 py-0.5 text-[10px]',
                            tab === item.key ? 'bg-white/20' : 'bg-slate-100 text-slate-500',
                        ]"
                    >
                        {{ item.count }}
                    </span>
                </button>
            </div>

            <template v-if="tab === 'upcoming'">
                <div v-if="upcoming.length" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    <article
                        v-for="booking in upcoming"
                        :key="booking.id"
                        class="flex flex-col rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                    >
                        <div class="flex items-center gap-2">
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    kindMeta[booking.kind].badge,
                                ]"
                            >
                                {{ kindMeta[booking.kind].label }}
                            </span>
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    statusMeta[booking.status].badge,
                                ]"
                            >
                                {{ statusMeta[booking.status].label }}
                            </span>
                            <span class="ms-auto font-mono text-[10px] text-slate-400">
                                {{ booking.code }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-sm font-bold tracking-tight text-slate-900">
                            {{ booking.title }}
                        </h3>
                        <p class="text-[11px] text-slate-500">{{ booking.court }}</p>

                        <dl class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-canvas px-3 py-2.5 text-xs">
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    Tanggal
                                </dt>
                                <dd class="mt-0.5 font-semibold text-slate-800">
                                    {{ longDate(booking.date) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    Waktu
                                </dt>
                                <dd class="mt-0.5 font-semibold text-slate-800">
                                    {{ slots[booking.slot] }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-3 flex items-baseline justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Total
                            </span>
                            <span class="text-sm font-bold text-slate-900">
                                {{ rupiah(booking.price) }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                            <button
                                type="button"
                                :disabled="!canManage(booking)"
                                :title="canManage(booking) ? '' : `Reschedule ditutup ${CUTOFF_HOURS} jam sebelum jadwal`"
                                class="rounded-full bg-brand-50 px-3 py-1.5 text-[11px] font-bold text-brand-600 transition hover:bg-brand-100 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="openReschedule(booking)"
                            >
                                Reschedule
                            </button>
                            <button
                                type="button"
                                :disabled="!canManage(booking)"
                                :title="canManage(booking) ? '' : `Pembatalan ditutup ${CUTOFF_HOURS} jam sebelum jadwal`"
                                class="rounded-full bg-rose-50 px-3 py-1.5 text-[11px] font-bold text-rose-600 transition hover:bg-rose-100 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="cancelTarget = booking"
                            >
                                Cancel
                            </button>
                            <a
                                :href="shareUrl(booking)"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="ms-auto rounded-full bg-white px-3 py-1.5 text-[11px] font-bold text-slate-600 ring-1 ring-slate-900/10 transition hover:text-brand-600"
                            >
                                Share invite
                            </a>
                        </div>

                        <p
                            v-if="!canManage(booking)"
                            class="mt-2 text-[10px] leading-relaxed text-slate-400"
                        >
                            Perubahan jadwal ditutup {{ CUTOFF_HOURS }} jam sebelum
                            bermain.
                        </p>
                    </article>
                </div>

                <Panel v-else title="Belum ada jadwal aktif" subtitle="Saatnya pesan lapangan berikutnya">
                    <div class="flex flex-col items-center gap-3 py-10 text-center">
                        <p class="max-w-sm text-xs leading-relaxed text-slate-500">
                            Booking yang sudah dikonfirmasi akan muncul di sini
                            lengkap dengan tombol reschedule, pembatalan, dan
                            undangan WhatsApp.
                        </p>
                        <Link
                            :href="route('pricing.index')"
                            class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600"
                        >
                            Pesan lapangan
                        </Link>
                    </div>
                </Panel>
            </template>

            <template v-else-if="tab === 'pending'">
                <div v-if="pending.length" class="grid gap-5 md:grid-cols-2">
                    <article
                        v-for="booking in pending"
                        :key="booking.id"
                        class="flex flex-col rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                    >
                        <div class="flex items-center gap-2">
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    kindMeta[booking.kind].badge,
                                ]"
                            >
                                {{ kindMeta[booking.kind].label }}
                            </span>
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    statusMeta.pending.badge,
                                ]"
                            >
                                {{ statusMeta.pending.label }}
                            </span>
                            <span class="ms-auto font-mono text-[10px] text-slate-400">
                                {{ booking.code }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-sm font-bold tracking-tight text-slate-900">
                            {{ booking.title }}
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            {{ booking.court }} · {{ longDate(booking.date) }} ·
                            {{ slots[booking.slot] }}
                        </p>

                        <div class="mt-3 flex items-center justify-between gap-3 rounded-xl bg-status-pending px-3 py-2.5">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-status-pending-ink/70">
                                    Selesaikan pembayaran dalam
                                </p>
                                <p class="font-mono text-lg font-bold text-status-pending-ink">
                                    {{ countdown(booking.payment.expiresAt) ?? 'Kedaluwarsa' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-status-pending-ink/70">
                                    Total
                                </p>
                                <p class="text-sm font-bold text-status-pending-ink">
                                    {{ rupiah(booking.price) }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-3 rounded-xl border border-dashed border-slate-200 px-4 py-3">
                            <template v-if="booking.payment.number">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    {{ booking.payment.channel }}
                                </p>
                                <div class="mt-1 flex items-center gap-2">
                                    <p class="font-mono text-sm font-bold tracking-wider text-slate-800">
                                        {{ booking.payment.number }}
                                    </p>
                                    <button
                                        type="button"
                                        class="ms-auto rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600 transition hover:bg-slate-200"
                                        @click="copyAccount(booking)"
                                    >
                                        {{ copied === booking.id ? 'Tersalin' : 'Salin' }}
                                    </button>
                                </div>
                                <p class="mt-1 text-[10px] leading-relaxed text-slate-400">
                                    Transfer tepat sesuai nominal ke nomor virtual
                                    account di atas via m-banking atau ATM.
                                </p>
                            </template>
                            <template v-else>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    QRIS
                                </p>
                                <p class="mt-1 text-xs font-semibold text-slate-800">
                                    Pindai QRIS dari aplikasi bank atau e-wallet
                                </p>
                                <p class="mt-1 text-[10px] leading-relaxed text-slate-400">
                                    Kode QR tampil di layar konfirmasi pesanan.
                                    Bayar sebelum batas waktu agar slot tidak
                                    dilepas otomatis.
                                </p>
                            </template>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                            <button
                                type="button"
                                :disabled="!countdown(booking.payment.expiresAt)"
                                class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="markPaid(booking)"
                            >
                                Saya sudah bayar
                            </button>
                            <button
                                type="button"
                                class="rounded-full px-3 py-2 text-[11px] font-bold text-rose-600 transition hover:bg-rose-50"
                                @click="cancelTarget = booking"
                            >
                                Batalkan pesanan
                            </button>
                        </div>
                    </article>
                </div>

                <Panel v-else title="Tidak ada pembayaran tertunda" subtitle="Semua pesanan sudah lunas">
                    <p class="py-10 text-center text-xs text-slate-500">
                        Pesanan yang belum dibayar akan tampil di sini beserta
                        hitung mundur dan instruksi pembayaran.
                    </p>
                </Panel>
            </template>

            <template v-else>
                <Panel title="Riwayat selesai" subtitle="Arsip pertandingan dan kelas Anda">
                    <ul v-if="history.length" class="divide-y divide-slate-100">
                        <li
                            v-for="booking in history"
                            :key="booking.id"
                            class="flex flex-wrap items-center gap-3 py-3 first:pt-0 last:pb-0"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        :class="[
                                            'rounded-full px-2 py-0.5 text-[10px] font-bold',
                                            kindMeta[booking.kind].badge,
                                        ]"
                                    >
                                        {{ kindMeta[booking.kind].label }}
                                    </span>
                                    <span class="font-mono text-[10px] text-slate-400">
                                        {{ booking.code }}
                                    </span>
                                </div>
                                <p class="mt-1 truncate text-xs font-bold text-slate-800">
                                    {{ booking.title }}
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    {{ booking.court }} · {{ longDate(booking.date) }}
                                    · {{ slots[booking.slot] }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs font-bold text-slate-800">
                                    {{ rupiah(booking.price) }}
                                </p>
                                <span
                                    :class="[
                                        'mt-0.5 inline-block rounded-full px-2 py-0.5 text-[10px] font-bold',
                                        statusMeta[booking.status].badge,
                                    ]"
                                >
                                    {{ statusMeta[booking.status].label }}
                                </span>
                            </div>

                            <button
                                v-if="booking.status === 'completed'"
                                type="button"
                                class="rounded-full bg-brand-50 px-3 py-1.5 text-[11px] font-bold text-brand-600 transition hover:bg-brand-100"
                                @click="bookAgain(booking)"
                            >
                                Book again
                            </button>
                        </li>
                    </ul>

                    <p v-else class="py-10 text-center text-xs text-slate-500">
                        Belum ada riwayat. Booking yang selesai atau dibatalkan
                        akan diarsipkan di sini.
                    </p>
                </Panel>
            </template>
        </div>

        <Modal
            :show="reschedule.show"
            max-width="lg"
            @close="reschedule.show = false"
        >
            <div v-if="reschedule.booking" class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Pindah jadwal</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    {{ reschedule.booking.code }} · {{ reschedule.booking.court }}
                </p>

                <label
                    for="reschedule-date"
                    class="mt-4 block text-[11px] font-bold text-slate-600"
                >
                    Tanggal baru
                </label>
                <select
                    id="reschedule-date"
                    v-model="reschedule.date"
                    class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    @change="reschedule.slot = null"
                >
                    <option
                        v-for="day in rescheduleDates"
                        :key="day.value"
                        :value="day.value"
                    >
                        {{ day.label }}
                    </option>
                </select>

                <p class="mt-4 text-[11px] font-bold text-slate-600">Slot kosong</p>
                <div class="mt-1.5 grid grid-cols-2 gap-1.5 sm:grid-cols-3">
                    <button
                        v-for="(slot, index) in slots"
                        :key="slot"
                        type="button"
                        :disabled="!isSlotFree(reschedule.booking.courtId, reschedule.date, index, reschedule.booking.id)"
                        :class="[
                            'rounded-xl px-3 py-2 text-left text-[11px] font-semibold transition',
                            reschedule.slot === index
                                ? 'bg-brand-500 text-white'
                                : 'bg-slate-50 text-slate-600 ring-1 ring-inset ring-slate-200 hover:text-brand-600',
                            !isSlotFree(reschedule.booking.courtId, reschedule.date, index, reschedule.booking.id)
                                ? 'cursor-not-allowed opacity-40'
                                : '',
                        ]"
                        @click="reschedule.slot = index"
                    >
                        {{ slot }}
                    </button>
                </div>

                <p class="mt-3 text-[10px] leading-relaxed text-slate-400">
                    Reschedule gratis sampai {{ CUTOFF_HOURS }} jam sebelum
                    jadwal. Slot yang dipilih langsung menggantikan jadwal lama.
                </p>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700"
                        @click="reschedule.show = false"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        :disabled="reschedule.slot === null"
                        class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="saveReschedule"
                    >
                        Simpan jadwal baru
                    </button>
                </div>
            </div>
        </Modal>

        <Modal :show="!!cancelTarget" max-width="md" @close="cancelTarget = null">
            <div v-if="cancelTarget" class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Batalkan booking?</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    {{ cancelTarget.code }} · {{ cancelTarget.court }} ·
                    {{ longDate(cancelTarget.date) }} ·
                    {{ slots[cancelTarget.slot] }}. Slot akan dibebaskan untuk
                    pemain lain dan tindakan ini tidak bisa dibatalkan.
                </p>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700"
                        @click="cancelTarget = null"
                    >
                        Kembali
                    </button>
                    <button
                        type="button"
                        class="rounded-full bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700"
                        @click="confirmCancel"
                    >
                        Ya, batalkan
                    </button>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
