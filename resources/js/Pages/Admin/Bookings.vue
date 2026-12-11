<script setup>
import Avatar from '@/Components/Avatar.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, nextTick, reactive, ref, watch } from 'vue';

const courts = [
    { id: 'c1', name: 'Court 1', type: 'Indoor', price: 240000 },
    { id: 'c2', name: 'Court 2', type: 'Indoor', price: 240000 },
    { id: 'c3', name: 'Court 3', type: 'Outdoor', price: 180000 },
    { id: 'c4', name: 'Centre court', type: 'Indoor', price: 260000 },
];

const slots = [
    '07:00 – 08:30',
    '08:30 – 10:00',
    '10:00 – 11:30',
    '11:30 – 13:00',
    '13:00 – 14:30',
    '14:30 – 16:00',
    '16:00 – 17:30',
    '17:30 – 19:00',
    '19:00 – 20:30',
    '20:30 – 22:00',
];

const statusMeta = {
    pending: {
        label: 'Menunggu bayar',
        badge: 'bg-status-pending text-status-pending-ink',
        cell: 'bg-status-pending text-status-pending-ink ring-1 ring-inset ring-amber-200/70',
    },
    booked: {
        label: 'Lunas',
        badge: 'bg-status-booked text-status-booked-ink',
        cell: 'bg-status-booked text-status-booked-ink ring-1 ring-inset ring-brand-200/70',
    },
    'checked-in': {
        label: 'Sudah hadir',
        badge: 'bg-accent-100 text-accent-600',
        cell: 'bg-accent-100 text-accent-600 ring-1 ring-inset ring-accent-200',
    },
    cancelled: {
        label: 'Dibatalkan',
        badge: 'bg-status-maintenance text-status-maintenance-ink',
        cell: 'bg-status-maintenance text-status-maintenance-ink',
    },
};

const pad = (value) => String(value).padStart(2, '0');
const toISODate = (date) =>
    `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
const todayISO = toISODate(new Date());

const days = Array.from({ length: 7 }, (_, index) => {
    const date = new Date();
    date.setDate(date.getDate() + index);

    return {
        iso: toISODate(date),
        weekday: date.toLocaleDateString('id-ID', { weekday: 'short' }),
        short: date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
        }),
    };
});

const longDate = (iso) =>
    new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', {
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

const courtById = (id) => courts.find((court) => court.id === id);

const selectedDate = ref(days[0].iso);
const view = ref('day');
const seq = ref(1040);
const lastTicket = ref('');

const makeBooking = (
    day,
    courtId,
    slot,
    name,
    phone,
    status,
    source,
    id = ++seq.value,
) => ({
    id,
    code: `PS-${id}`,
    date: days[day].iso,
    courtId,
    slot,
    name,
    phone,
    status,
    source,
    amount: courtById(courtId).price,
});

const bookings = ref([
    makeBooking(0, 'c1', 0, 'Hanna Putri', '0812-3456-7801', 'booked', 'Online'),
    makeBooking(0, 'c1', 3, 'Terry Halim', '0812-3456-7802', 'booked', 'Online'),
    makeBooking(0, 'c1', 5, 'Maya Kusuma', '0812-3456-7803', 'pending', 'WhatsApp'),
    makeBooking(0, 'c1', 8, 'Adison Saputra', '0812-3456-7804', 'booked', 'Online'),
    makeBooking(0, 'c2', 1, 'Wilson Prasetyo', '0812-3456-7805', 'booked', 'Walk-in'),
    makeBooking(0, 'c2', 4, 'Dinda Ayu', '0812-3456-7806', 'checked-in', 'Walk-in'),
    makeBooking(0, 'c2', 6, 'Reza Pratama', '0812-3456-7807', 'booked', 'Online'),
    makeBooking(0, 'c2', 8, 'Sari Melati', '0812-3456-7808', 'pending', 'WhatsApp'),
    makeBooking(0, 'c3', 2, 'Bagas Wirawan', '0812-3456-7809', 'booked', 'Online'),
    makeBooking(0, 'c3', 5, 'Nadia Suryani', '0812-3456-7810', 'booked', 'Walk-in'),
    makeBooking(0, 'c3', 7, 'Fajar Nugroho', '0812-3456-7811', 'pending', 'WhatsApp'),
    makeBooking(0, 'c4', 0, 'Kevin Tanoto', '0812-3456-7812', 'booked', 'Online'),
    makeBooking(0, 'c4', 3, 'Larissa Wijaya', '0812-3456-7813', 'booked', 'Online'),
    makeBooking(0, 'c4', 6, 'Bimo Santoso', '0812-3456-7814', 'checked-in', 'Walk-in'),
    makeBooking(1, 'c1', 2, 'Tia Lestari', '0812-3456-7815', 'pending', 'WhatsApp'),
    makeBooking(1, 'c2', 5, 'Andi Kurniawan', '0812-3456-7816', 'booked', 'Online'),
    makeBooking(1, 'c3', 0, 'Clara Halim', '0812-3456-7817', 'booked', 'Online'),
    makeBooking(1, 'c4', 4, 'Yoga Pratama', '0812-3456-7818', 'booked', 'Online'),
    makeBooking(2, 'c1', 1, 'Rendy Gunawan', '0812-3456-7819', 'booked', 'Online'),
    makeBooking(2, 'c2', 7, 'Melisa Tan', '0812-3456-7820', 'pending', 'WhatsApp'),
    makeBooking(2, 'c3', 3, 'Ivan Santosa', '0812-3456-7821', 'booked', 'Walk-in'),
    makeBooking(3, 'c1', 6, 'Farah Nabila', '0812-3456-7822', 'booked', 'Online'),
    makeBooking(3, 'c2', 2, 'Steven Chandra', '0812-3456-7823', 'booked', 'Online'),
    makeBooking(4, 'c1', 4, 'Andini Putri', '0812-3456-7824', 'booked', 'Online'),
    makeBooking(4, 'c3', 8, 'Rudi Hartono', '0812-3456-7825', 'booked', 'Walk-in'),
    makeBooking(5, 'c2', 3, 'Nadine Wijaya', '0812-3456-7826', 'booked', 'Online'),
    makeBooking(5, 'c3', 6, 'Oscar Pratama', '0812-3456-7827', 'pending', 'WhatsApp'),
    makeBooking(6, 'c1', 8, 'Gaby Sutanto', '0812-3456-7828', 'pending', 'WhatsApp'),
    makeBooking(6, 'c4', 0, 'Hendra Kusuma', '0812-3456-7829', 'booked', 'Online'),
]);

const occupant = (courtId, slot, date = selectedDate.value, ignoreId = null) =>
    bookings.value.find(
        (booking) =>
            booking.status !== 'cancelled' &&
            booking.id !== ignoreId &&
            booking.date === date &&
            booking.courtId === courtId &&
            booking.slot === slot,
    );

const isSlotFree = (courtId, slot, date, ignoreId = null) =>
    !occupant(courtId, slot, date, ignoreId);

const firstFreeSlot = (courtId, date) =>
    slots.findIndex((_, index) => isSlotFree(courtId, index, date));

const dayBookings = computed(() =>
    bookings.value.filter((booking) => booking.date === selectedDate.value),
);

const sortedDayBookings = computed(() =>
    [...dayBookings.value].sort(
        (a, b) =>
            a.slot - b.slot ||
            courts.findIndex((court) => court.id === a.courtId) -
                courts.findIndex((court) => court.id === b.courtId),
    ),
);

const dayOccupancy = computed(() => {
    const active = dayBookings.value.filter(
        (booking) => booking.status !== 'cancelled',
    ).length;

    return Math.round((active / (courts.length * slots.length)) * 100);
});

const weekBookingsFor = (courtId, date) =>
    bookings.value.filter(
        (booking) =>
            booking.date === date &&
            booking.courtId === courtId &&
            booking.status !== 'cancelled',
    ).length;

const gridStyle = {
    gridTemplateColumns: `5.5rem repeat(${courts.length}, minmax(8.5rem, 1fr))`,
};

const weekGridStyle = {
    gridTemplateColumns: `6.5rem repeat(${days.length}, minmax(7rem, 1fr))`,
};

const walkIn = ref({ show: false });
const form = reactive({
    courtId: 'c1',
    date: days[0].iso,
    slot: 0,
    name: '',
    phone: '',
    source: 'Walk-in',
    paid: true,
});

const openWalkIn = (courtId = 'c1', slot = null, date = selectedDate.value) => {
    form.courtId = courtId;
    form.date = date;
    form.slot =
        slot !== null && isSlotFree(courtId, slot, date)
            ? slot
            : firstFreeSlot(courtId, date);
    form.name = '';
    form.phone = '';
    form.source = 'Walk-in';
    form.paid = true;
    walkIn.value.show = true;
};

watch(
    () => [form.courtId, form.date],
    ([courtId, date]) => {
        if (!isSlotFree(courtId, form.slot, date)) {
            form.slot = firstFreeSlot(courtId, date);
        }
    },
);

const formAmount = computed(() =>
    rupiah(courtById(form.courtId)?.price ?? 0),
);

const submitWalkIn = () => {
    if (!form.name.trim() || !form.phone.trim() || form.slot < 0) {
        return;
    }

    const booking = makeBooking(
        days.findIndex((day) => day.iso === form.date),
        form.courtId,
        form.slot,
        form.name.trim(),
        form.phone.trim(),
        form.paid ? 'booked' : 'pending',
        form.source,
    );

    bookings.value.push(booking);
    lastTicket.value = booking.code;
    walkIn.value.show = false;
};

const detail = ref(null);
const confirmCancel = ref(false);

const openDetail = (booking) => {
    detail.value = booking;
    confirmCancel.value = false;
};

const canCheckIn = (booking) =>
    ['pending', 'booked'].includes(booking.status) &&
    booking.date === todayISO;

const canManage = (booking) =>
    ['pending', 'booked'].includes(booking.status);

const markCheckedIn = (booking) => {
    if (!canCheckIn(booking)) {
        return;
    }

    booking.status = 'checked-in';
};

const cancelBooking = (booking) => {
    if (!canManage(booking)) {
        return;
    }

    booking.status = 'cancelled';
    confirmCancel.value = false;
};

const reschedule = reactive({
    show: false,
    booking: null,
    courtId: '',
    date: '',
    slot: null,
});

const openReschedule = (booking) => {
    reschedule.booking = booking;
    reschedule.courtId = booking.courtId;
    reschedule.date = booking.date;
    reschedule.slot = null;
    reschedule.show = true;
};

const saveReschedule = () => {
    const booking = reschedule.booking;

    if (!booking || reschedule.slot === null) {
        return;
    }

    booking.courtId = reschedule.courtId;
    booking.date = reschedule.date;
    booking.slot = reschedule.slot;
    reschedule.show = false;
};

watch(
    () => [reschedule.courtId, reschedule.date],
    () => {
        reschedule.slot = null;
    },
);

const ticket = reactive({ show: false, code: '', found: null, error: '', message: '' });
const ticketInput = ref(null);

const openTicketScanner = () => {
    ticket.show = true;
    ticket.code = '';
    ticket.found = null;
    ticket.error = '';
    ticket.message = '';
    nextTick(() => ticketInput.value?.focus());
};

const findTicket = () => {
    ticket.found = null;
    ticket.error = '';
    ticket.message = '';

    const code = ticket.code.trim().toUpperCase();

    if (!code) {
        return;
    }

    ticket.found = bookings.value.find((booking) => booking.code === code);

    if (!ticket.found) {
        ticket.error = 'Tiket tidak ditemukan. Periksa kode lalu coba lagi.';
    }
};

const checkInBlockedReason = (booking) => {
    if (booking.status === 'checked-in') {
        return 'Tiket ini sudah check-in.';
    }

    if (booking.status === 'cancelled') {
        return 'Booking ini sudah dibatalkan.';
    }

    if (booking.date !== todayISO) {
        return 'Check-in hanya untuk jadwal hari ini.';
    }

    return null;
};

const confirmCheckIn = () => {
    if (!ticket.found || checkInBlockedReason(ticket.found)) {
        return;
    }

    ticket.found.status = 'checked-in';
    ticket.message = `${ticket.found.name} sudah check-in.`;
};
</script>

<template>
    <Head title="Booking & jadwal" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Booking & jadwal
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Reservasi lapangan · {{ longDate(selectedDate) }}
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <div class="flex flex-1 gap-1.5 overflow-x-auto pb-1">
                    <button
                        v-for="day in days"
                        :key="day.iso"
                        type="button"
                        :class="[
                            'shrink-0 rounded-xl px-3 py-1.5 text-center transition',
                            selectedDate === day.iso
                                ? 'bg-brand-500 text-white shadow-card'
                                : 'bg-white text-slate-500 ring-1 ring-slate-900/5 hover:text-brand-600',
                        ]"
                        @click="selectedDate = day.iso"
                    >
                        <span class="block text-[10px] font-bold uppercase tracking-wide opacity-75">
                            {{ day.weekday }}
                        </span>
                        <span class="block text-xs font-bold">{{ day.short }}</span>
                    </button>
                </div>

                <div class="flex gap-2">
                    <button
                        type="button"
                        class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-600 ring-1 ring-slate-900/5 transition hover:text-brand-600"
                        @click="openTicketScanner"
                    >
                        Pindai tiket QR
                    </button>
                    <button
                        type="button"
                        class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600"
                        @click="openWalkIn()"
                    >
                        + Booking baru
                    </button>
                </div>
            </div>

            <div
                v-if="lastTicket"
                class="flex items-center gap-2 rounded-xl bg-accent-50 px-4 py-2.5 text-xs font-semibold text-accent-700 ring-1 ring-accent-200"
            >
                Booking {{ lastTicket }} dibuat. Tiket siap dikirim ke pelanggan.
                <button
                    type="button"
                    class="ms-auto text-[10px] font-bold uppercase tracking-wide text-accent-600 hover:underline"
                    @click="lastTicket = ''"
                >
                    Tutup
                </button>
            </div>

            <Panel
                title="Matriks lapangan"
                :subtitle="`${dayOccupancy}% terisi · ${dayBookings.filter((b) => b.status !== 'cancelled').length} booking aktif`"
            >
                <template #actions>
                    <div class="flex items-center gap-2">
                        <div class="flex rounded-full bg-slate-100 p-0.5 text-[10px] font-bold">
                            <button
                                type="button"
                                :class="[
                                    'rounded-full px-2.5 py-1 transition',
                                    view === 'day' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500',
                                ]"
                                @click="view = 'day'"
                            >
                                Hari
                            </button>
                            <button
                                type="button"
                                :class="[
                                    'rounded-full px-2.5 py-1 transition',
                                    view === 'week' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500',
                                ]"
                                @click="view = 'week'"
                            >
                                7 hari
                            </button>
                        </div>
                    </div>
                </template>

                <div class="-mx-5 overflow-x-auto px-5">
                    <div v-if="view === 'day'" class="min-w-[760px]">
                        <div class="grid gap-1.5" :style="gridStyle">
                            <div />
                            <div
                                v-for="court in courts"
                                :key="court.id"
                                class="rounded-xl bg-slate-50 px-3 py-2 text-center ring-1 ring-inset ring-slate-900/5"
                            >
                                <p class="text-xs font-bold text-slate-800">{{ court.name }}</p>
                                <p class="text-[10px] text-slate-400">
                                    {{ court.type }} · {{ rupiah(court.price) }}
                                </p>
                            </div>

                            <template v-for="(slot, slotIndex) in slots" :key="slot">
                                <div class="flex items-center justify-end pr-1 text-[10px] font-semibold text-slate-400">
                                    {{ slot }}
                                </div>

                                <button
                                    v-for="court in courts"
                                    :key="`${court.id}-${slotIndex}`"
                                    type="button"
                                    :class="[
                                        'flex h-14 flex-col justify-center gap-0.5 rounded-xl px-2.5 text-left transition',
                                        occupant(court.id, slotIndex)
                                            ? statusMeta[occupant(court.id, slotIndex).status].cell
                                            : 'bg-slate-50/70 text-slate-300 ring-1 ring-inset ring-slate-200/70 hover:bg-brand-50 hover:text-brand-500 hover:ring-brand-200',
                                    ]"
                                    @click="
                                        occupant(court.id, slotIndex)
                                            ? openDetail(occupant(court.id, slotIndex))
                                            : openWalkIn(court.id, slotIndex)
                                    "
                                >
                                    <template v-if="occupant(court.id, slotIndex)">
                                        <span class="truncate text-[11px] font-bold leading-tight">
                                            {{ occupant(court.id, slotIndex).name }}
                                        </span>
                                        <span class="truncate text-[10px] opacity-75">
                                            {{ statusMeta[occupant(court.id, slotIndex).status].label }}
                                            · {{ occupant(court.id, slotIndex).source }}
                                        </span>
                                    </template>
                                    <template v-else>
                                        <span class="text-[11px] font-semibold opacity-80">Kosong</span>
                                        <span class="text-[10px] opacity-60">+ Tambah booking</span>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div v-else class="min-w-[860px]">
                        <div class="grid gap-1.5" :style="weekGridStyle">
                            <div />
                            <button
                                v-for="day in days"
                                :key="day.iso"
                                type="button"
                                :class="[
                                    'rounded-xl px-2 py-2 text-center transition',
                                    selectedDate === day.iso
                                        ? 'bg-brand-500 text-white'
                                        : 'bg-slate-50 text-slate-600 ring-1 ring-inset ring-slate-900/5 hover:text-brand-600',
                                ]"
                                @click="
                                    selectedDate = day.iso;
                                    view = 'day';
                                "
                            >
                                <p class="text-[10px] font-bold uppercase tracking-wide opacity-75">
                                    {{ day.weekday }}
                                </p>
                                <p class="text-xs font-bold">{{ day.short }}</p>
                            </button>

                            <template v-for="court in courts" :key="court.id">
                                <div class="flex items-center justify-end pr-1 text-[10px] font-semibold text-slate-400">
                                    {{ court.name }}
                                </div>
                                <button
                                    v-for="day in days"
                                    :key="`${court.id}-${day.iso}`"
                                    type="button"
                                    class="rounded-xl bg-slate-50/70 px-2 py-3 text-left ring-1 ring-inset ring-slate-200/70 transition hover:bg-brand-50 hover:ring-brand-200"
                                    @click="
                                        selectedDate = day.iso;
                                        view = 'day';
                                    "
                                >
                                    <div class="flex items-baseline justify-between gap-1">
                                        <span class="text-[11px] font-bold text-slate-800">
                                            {{ weekBookingsFor(court.id, day.iso) }}/{{ slots.length }}
                                        </span>
                                        <span class="text-[10px] text-slate-400">slot</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 rounded-full bg-slate-200/80">
                                        <div
                                            class="h-full rounded-full bg-brand-500"
                                            :style="{
                                                width: `${(weekBookingsFor(court.id, day.iso) / slots.length) * 100}%`,
                                            }"
                                        />
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3 text-[10px] font-semibold text-slate-500">
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-status-pending" />
                        Menunggu bayar
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-status-booked" />
                        Lunas
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-accent-100 ring-1 ring-accent-400" />
                        Sudah hadir
                    </span>
                    <span class="ms-auto text-slate-400">
                        Klik slot kosong untuk walk-in · klik booking untuk kelola
                    </span>
                </div>
            </Panel>

            <Panel
                title="Reservasi"
                :subtitle="`Daftar booking · ${longDate(selectedDate)}`"
            >
                <template #actions>
                    <span class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                        {{ dayBookings.length }} reservasi
                    </span>
                </template>

                <div class="-mx-5 overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 pb-3 font-bold">Pemain</th>
                                <th class="px-3 pb-3 font-bold">Lapangan</th>
                                <th class="px-3 pb-3 font-bold">Waktu</th>
                                <th class="px-3 pb-3 font-bold">Sumber</th>
                                <th class="px-3 pb-3 font-bold">Status</th>
                                <th class="px-3 pb-3 text-right font-bold">Nominal</th>
                                <th class="px-5 pb-3 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="booking in sortedDayBookings"
                                :key="booking.id"
                                class="border-t border-slate-100"
                            >
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <Avatar :name="booking.name" size="sm" />
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-800">
                                                {{ booking.name }}
                                            </p>
                                            <p class="text-[10px] text-slate-400">
                                                {{ booking.code }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-slate-500">
                                    {{ courtById(booking.courtId).name }}
                                </td>
                                <td class="px-3 py-3 font-medium text-slate-600">
                                    {{ slots[booking.slot] }}
                                </td>
                                <td class="px-3 py-3 text-slate-500">{{ booking.source }}</td>
                                <td class="px-3 py-3">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            statusMeta[booking.status].badge,
                                        ]"
                                    >
                                        {{ statusMeta[booking.status].label }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right font-bold text-slate-800">
                                    {{ rupiah(booking.amount) }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button
                                        type="button"
                                        class="text-[11px] font-bold text-brand-600 hover:underline"
                                        @click="openDetail(booking)"
                                    >
                                        Kelola
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!sortedDayBookings.length">
                                <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-400">
                                    Belum ada reservasi pada tanggal ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>

        <Modal :show="walkIn.show" max-width="lg" @close="walkIn.show = false">
            <form class="p-6" @submit.prevent="submitWalkIn">
                <h2 class="text-sm font-bold text-slate-900">Booking walk-in / manual</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Input cepat untuk pelanggan di lokasi atau pemesanan via WhatsApp.
                </p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-name">Nama pelanggan</label>
                        <input
                            id="walkin-name"
                            v-model="form.name"
                            type="text"
                            required
                            autofocus
                            placeholder="Nama lengkap"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-phone">No. HP / WhatsApp</label>
                        <input
                            id="walkin-phone"
                            v-model="form.phone"
                            type="tel"
                            required
                            placeholder="08xx-xxxx-xxxx"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-source">Sumber</label>
                        <select
                            id="walkin-source"
                            v-model="form.source"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option>Walk-in</option>
                            <option>WhatsApp</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-court">Lapangan</label>
                        <select
                            id="walkin-court"
                            v-model="form.courtId"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option v-for="court in courts" :key="court.id" :value="court.id">
                                {{ court.name }} · {{ court.type }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-date">Tanggal</label>
                        <select
                            id="walkin-date"
                            v-model="form.date"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option v-for="day in days" :key="day.iso" :value="day.iso">
                                {{ day.weekday }}, {{ day.short }}
                            </option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-slot">Slot waktu</label>
                        <select
                            id="walkin-slot"
                            v-model.number="form.slot"
                            required
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option
                                v-for="(slot, index) in slots"
                                :key="slot"
                                :value="index"
                                :disabled="!isSlotFree(form.courtId, index, form.date)"
                            >
                                {{ slot }}{{ isSlotFree(form.courtId, index, form.date) ? '' : ' · terisi' }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="walkin-payment">Pembayaran</label>
                        <select
                            id="walkin-payment"
                            v-model="form.paid"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option :value="true">Lunas</option>
                            <option :value="false">Bayar di tempat</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <div class="w-full rounded-xl bg-slate-50 px-3 py-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Total</p>
                            <p class="text-sm font-bold text-slate-900">{{ formAmount }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700"
                        @click="walkIn.show = false"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.slot < 0"
                        class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Simpan booking
                    </button>
                </div>
            </form>
        </Modal>

        <Modal :show="!!detail" max-width="lg" @close="detail = null">
            <div v-if="detail" class="p-6">
                <div class="flex items-start gap-3">
                    <Avatar :name="detail.name" />
                    <div class="min-w-0 flex-1">
                        <h2 class="text-sm font-bold text-slate-900">{{ detail.name }}</h2>
                        <p class="text-xs text-slate-500">{{ detail.phone }} · {{ detail.code }}</p>
                    </div>
                    <span
                        :class="[
                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                            statusMeta[detail.status].badge,
                        ]"
                    >
                        {{ statusMeta[detail.status].label }}
                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-4 text-xs">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Lapangan</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">
                            {{ courtById(detail.courtId).name }} · {{ courtById(detail.courtId).type }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Jadwal</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">
                            {{ longDate(detail.date) }} · {{ slots[detail.slot] }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Sumber</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ detail.source }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Nominal</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ rupiah(detail.amount) }}</dd>
                    </div>
                </dl>

                <div class="mt-4 rounded-xl border border-dashed border-slate-200 px-4 py-3">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Kode tiket QR</p>
                    <p class="mt-1 font-mono text-lg font-bold tracking-[0.2em] text-slate-800">
                        {{ detail.code }}
                    </p>
                    <p class="mt-1 text-[10px] text-slate-400">
                        Pelanggan menunjukkan QR berisi kode ini saat tiba di lapangan.
                    </p>
                </div>

                <div v-if="confirmCancel" class="mt-4 rounded-xl bg-rose-50 p-4 ring-1 ring-rose-200">
                    <p class="text-xs font-semibold text-rose-700">
                        Batalkan booking {{ detail.name }}? Slot akan dibebaskan untuk pelanggan lain.
                    </p>
                    <div class="mt-3 flex gap-2">
                        <button
                            type="button"
                            class="rounded-full bg-rose-600 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-rose-700"
                            @click="cancelBooking(detail)"
                        >
                            Ya, batalkan
                        </button>
                        <button
                            type="button"
                            class="rounded-full px-3 py-1.5 text-[11px] font-bold text-slate-500 hover:text-slate-700"
                            @click="confirmCancel = false"
                        >
                            Kembali
                        </button>
                    </div>
                </div>

                <div v-else class="mt-5 flex flex-wrap justify-end gap-2">
                    <button
                        v-if="canCheckIn(detail)"
                        type="button"
                        class="rounded-full bg-accent-600 px-4 py-2 text-xs font-bold text-white hover:bg-accent-700"
                        @click="markCheckedIn(detail)"
                    >
                        Check-in pelanggan
                    </button>
                    <template v-if="canManage(detail)">
                        <button
                            type="button"
                            class="rounded-full bg-white px-4 py-2 text-xs font-bold text-brand-600 ring-1 ring-brand-200 hover:bg-brand-50"
                            @click="openReschedule(detail)"
                        >
                            Pindah jadwal
                        </button>
                        <button
                            type="button"
                            class="rounded-full bg-white px-4 py-2 text-xs font-bold text-rose-600 ring-1 ring-rose-200 hover:bg-rose-50"
                            @click="confirmCancel = true"
                        >
                            Batalkan
                        </button>
                    </template>
                    <span
                        v-else-if="detail.status === 'checked-in'"
                        class="text-[11px] font-semibold text-accent-600"
                    >
                        Pelanggan sudah hadir.
                    </span>
                </div>
            </div>
        </Modal>

        <Modal :show="reschedule.show" max-width="lg" @close="reschedule.show = false">
            <div v-if="reschedule.booking" class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Pindah jadwal</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    {{ reschedule.booking.name }} · {{ reschedule.booking.code }}
                </p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="reschedule-court">Lapangan</label>
                        <select
                            id="reschedule-court"
                            v-model="reschedule.courtId"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option v-for="court in courts" :key="court.id" :value="court.id">
                                {{ court.name }} · {{ court.type }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="reschedule-date">Tanggal</label>
                        <select
                            id="reschedule-date"
                            v-model="reschedule.date"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option v-for="day in days" :key="day.iso" :value="day.iso">
                                {{ day.weekday }}, {{ day.short }}
                            </option>
                        </select>
                    </div>
                </div>

                <p class="mt-4 text-[11px] font-bold text-slate-600">Slot kosong</p>
                <div class="mt-1.5 grid grid-cols-2 gap-1.5 sm:grid-cols-3">
                    <button
                        v-for="(slot, index) in slots"
                        :key="slot"
                        type="button"
                        :disabled="!isSlotFree(reschedule.courtId, index, reschedule.date, reschedule.booking.id)"
                        :class="[
                            'rounded-xl px-3 py-2 text-left text-[11px] font-semibold transition',
                            reschedule.slot === index
                                ? 'bg-brand-500 text-white'
                                : 'bg-slate-50 text-slate-600 ring-1 ring-inset ring-slate-200 hover:text-brand-600',
                            !isSlotFree(reschedule.courtId, index, reschedule.date, reschedule.booking.id)
                                ? 'cursor-not-allowed opacity-40'
                                : '',
                        ]"
                        @click="reschedule.slot = index"
                    >
                        {{ slot }}
                    </button>
                </div>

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

        <Modal :show="ticket.show" max-width="md" @close="ticket.show = false">
            <div class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Scan tiket & check-in</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Arahkan pemindai QR ke tiket pelanggan, atau ketik kode tiket lalu tekan Enter.
                </p>

                <form class="mt-4 flex gap-2" @submit.prevent="findTicket">
                    <input
                        ref="ticketInput"
                        v-model="ticket.code"
                        type="text"
                        placeholder="PS-1041"
                        class="w-full rounded-xl border-slate-200 bg-white font-mono text-sm uppercase text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    />
                    <button
                        type="submit"
                        class="shrink-0 rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600"
                    >
                        Cari
                    </button>
                </form>

                <p v-if="ticket.error" class="mt-2 text-xs font-semibold text-rose-600">
                    {{ ticket.error }}
                </p>

                <div
                    v-if="ticket.found"
                    class="mt-4 rounded-xl bg-slate-50 p-4 ring-1 ring-inset ring-slate-900/5"
                >
                    <div class="flex items-center gap-3">
                        <Avatar :name="ticket.found.name" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-bold text-slate-800">
                                {{ ticket.found.name }}
                            </p>
                            <p class="text-[10px] text-slate-500">
                                {{ ticket.found.code }} · {{ courtById(ticket.found.courtId).name }}
                                · {{ slots[ticket.found.slot] }}
                            </p>
                        </div>
                        <span
                            :class="[
                                'rounded-full px-2 py-0.5 text-[10px] font-bold',
                                statusMeta[ticket.found.status].badge,
                            ]"
                        >
                            {{ statusMeta[ticket.found.status].label }}
                        </span>
                    </div>

                    <p v-if="checkInBlockedReason(ticket.found)" class="mt-3 text-[11px] font-semibold text-slate-500">
                        {{ checkInBlockedReason(ticket.found) }}
                    </p>
                    <button
                        v-else
                        type="button"
                        class="mt-3 w-full rounded-full bg-accent-600 px-4 py-2 text-xs font-bold text-white hover:bg-accent-700"
                        @click="confirmCheckIn"
                    >
                        Check-in sekarang
                    </button>
                </div>

                <p v-if="ticket.message" class="mt-3 rounded-xl bg-accent-50 px-3 py-2 text-xs font-semibold text-accent-700">
                    {{ ticket.message }}
                </p>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
