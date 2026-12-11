<script setup>
import Avatar from '@/Components/Avatar.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    hours: { type: Array, required: true },
    holidays: { type: Array, required: true },
    staff: { type: Array, required: true },
    roles: { type: Array, required: true },
});

const page = usePage();
const flash = computed(() => page.props.flash?.success);

const tabs = [
    { key: 'hours', label: 'Jam operasional' },
    { key: 'holidays', label: 'Hari libur' },
    { key: 'staff', label: 'Staf & akses' },
];
const activeTab = ref('hours');

const hoursForm = useForm({
    hours: props.hours.map((hour) => ({ ...hour })),
});

const saveHours = () =>
    hoursForm.put(route('admin.settings.hours.update'), {
        preserveScroll: true,
    });

const openDays = computed(
    () => hoursForm.hours.filter((hour) => !hour.is_closed).length,
);

const holidayForm = useForm({ date: '', name: '' });

const addHoliday = () =>
    holidayForm.post(route('admin.settings.holidays.store'), {
        preserveScroll: true,
        onSuccess: () => holidayForm.reset(),
    });

const removeHoliday = (holiday) => {
    if (confirm(`Hapus hari libur ${holiday.name}?`)) {
        router.delete(route('admin.settings.holidays.destroy', holiday.id), {
            preserveScroll: true,
        });
    }
};

const longDate = (iso) =>
    new Date(`${iso}T00:00:00`).toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

const todayISO = new Date().toISOString().slice(0, 10);

const staffModal = ref(false);
const staffForm = useForm({
    name: '',
    email: '',
    password: '',
    role: 'front-desk',
});

const openStaffModal = () => {
    staffForm.reset();
    staffForm.clearErrors();
    staffModal.value = true;
};

const createStaff = () =>
    staffForm.post(route('admin.settings.staff.store'), {
        preserveScroll: true,
        onSuccess: () => {
            staffModal.value = false;
            staffForm.reset();
        },
    });

const updateStaff = (member, changes) =>
    router.patch(
        route('admin.settings.staff.update', member.id),
        { role: member.role, is_active: member.is_active, ...changes },
        { preserveScroll: true },
    );

const activeStaff = computed(
    () => props.staff.filter((member) => member.is_active).length,
);
</script>

<template>
    <Head title="Pengaturan & akses" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Pengaturan & akses
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Jam operasional, hari libur, dan hak akses staf
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div
                v-if="flash"
                class="rounded-xl bg-accent-50 px-4 py-2.5 text-xs font-semibold text-accent-700 ring-1 ring-accent-200"
            >
                {{ flash }}
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex gap-1 rounded-xl bg-white p-1 shadow-card ring-1 ring-slate-900/5">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        :class="[
                            'rounded-lg px-3 py-2 text-xs font-bold transition',
                            activeTab === tab.key
                                ? 'bg-brand-500 text-white shadow-md shadow-brand-500/25'
                                : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                        ]"
                        @click="activeTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </div>

                <p class="text-[11px] font-semibold text-slate-400">
                    {{ openDays }} hari buka · {{ holidays.length }} hari libur · {{ activeStaff }} staf aktif
                </p>
            </div>

            <Panel
                v-if="activeTab === 'hours'"
                title="Jam operasional"
                subtitle="Jadwal buka-tutup klub per hari"
            >
                <div class="space-y-1.5">
                    <div
                        v-for="hour in hoursForm.hours"
                        :key="hour.day"
                        class="flex flex-wrap items-center gap-3 rounded-xl px-3 py-2.5 ring-1 ring-inset ring-slate-100"
                    >
                        <span class="w-20 text-xs font-bold text-slate-700">
                            {{ hour.label }}
                        </span>

                        <div
                            v-if="!hour.is_closed"
                            class="flex items-center gap-1.5"
                        >
                            <input
                                v-model="hour.opens_at"
                                type="time"
                                class="rounded-lg border-slate-200 bg-white text-xs text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                                :aria-label="`Jam buka ${hour.label}`"
                            />
                            <span class="text-[10px] font-bold text-slate-400">
                                s.d.
                            </span>
                            <input
                                v-model="hour.closes_at"
                                type="time"
                                class="rounded-lg border-slate-200 bg-white text-xs text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                                :aria-label="`Jam tutup ${hour.label}`"
                            />
                        </div>

                        <span
                            v-else
                            class="rounded-full bg-status-maintenance px-2.5 py-1 text-[10px] font-bold text-status-maintenance-ink"
                        >
                            Tutup
                        </span>

                        <label class="ms-auto flex cursor-pointer items-center gap-2 text-[11px] font-semibold text-slate-500">
                            <input
                                v-model="hour.is_closed"
                                type="checkbox"
                                class="rounded border-slate-300 text-brand-500 focus:ring-brand-500"
                            />
                            Libur mingguan
                        </label>
                    </div>
                </div>

                <InputError class="mt-3" :message="hoursForm.errors.hours" />

                <div class="mt-4 flex items-center justify-end gap-3">
                    <p class="text-[10px] text-slate-400">
                        Perubahan berlaku untuk jadwal slot booking.
                    </p>
                    <button
                        type="button"
                        :disabled="hoursForm.processing || !hoursForm.isDirty"
                        class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="saveHours"
                    >
                        Simpan jadwal
                    </button>
                </div>
            </Panel>

            <div v-else-if="activeTab === 'holidays'" class="grid gap-5 lg:grid-cols-5">
                <Panel
                    class="lg:col-span-2"
                    title="Tambah hari libur"
                    subtitle="Klub tutup pada tanggal ini"
                >
                    <form class="space-y-3" @submit.prevent="addHoliday">
                        <div>
                            <label class="text-[11px] font-bold text-slate-600" for="holiday-date">
                                Tanggal
                            </label>
                            <input
                                id="holiday-date"
                                v-model="holidayForm.date"
                                type="date"
                                required
                                class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="holidayForm.errors.date" />
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-slate-600" for="holiday-name">
                                Keterangan
                            </label>
                            <input
                                id="holiday-name"
                                v-model="holidayForm.name"
                                type="text"
                                required
                                maxlength="100"
                                placeholder="Contoh: Libur Idul Fitri"
                                class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="holidayForm.errors.name" />
                        </div>

                        <button
                            type="submit"
                            :disabled="holidayForm.processing"
                            class="w-full rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-50"
                        >
                            Tambah hari libur
                        </button>
                    </form>
                </Panel>

                <Panel
                    class="lg:col-span-3"
                    title="Jadwal libur"
                    :subtitle="`${holidays.length} tanggal terdaftar`"
                >
                    <ul v-if="holidays.length" class="divide-y divide-slate-100">
                        <li
                            v-for="holiday in holidays"
                            :key="holiday.id"
                            class="flex items-center gap-3 py-2.5 first:pt-0 last:pb-0"
                        >
                            <span
                                :class="[
                                    'grid h-9 w-9 shrink-0 place-items-center rounded-xl text-[10px] font-bold',
                                    holiday.date >= todayISO
                                        ? 'bg-brand-50 text-brand-600'
                                        : 'bg-slate-100 text-slate-400',
                                ]"
                            >
                                {{ new Date(`${holiday.date}T00:00:00`).getDate() }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">
                                    {{ holiday.name }}
                                </p>
                                <p class="truncate text-[11px] text-slate-500">
                                    {{ longDate(holiday.date) }}
                                </p>
                            </div>
                            <button
                                type="button"
                                class="rounded-lg px-2 py-1 text-[11px] font-bold text-slate-400 hover:bg-rose-50 hover:text-rose-600"
                                @click="removeHoliday(holiday)"
                            >
                                Hapus
                            </button>
                        </li>
                    </ul>
                    <p v-else class="py-8 text-center text-xs text-slate-400">
                        Belum ada hari libur terdaftar.
                    </p>
                </Panel>
            </div>

            <template v-else>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-900/5">
                        <p class="text-xs font-bold text-slate-900">Super Admin / Owner</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500">
                            Akses penuh: keuangan & laporan, pelanggan, lapangan, akademi,
                            konten website, dan pengaturan akses.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-card ring-1 ring-slate-900/5">
                        <p class="text-xs font-bold text-slate-900">Front Desk / Kasir</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500">
                            Hanya jadwal & booking: input walk-in, pindah jadwal,
                            check-in tiket. Laporan keuangan tidak terlihat.
                        </p>
                    </div>
                </div>

                <Panel
                    title="Staf & hak akses"
                    :subtitle="`${staff.length} akun staf terdaftar`"
                >
                    <template #actions>
                        <button
                            type="button"
                            class="rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600"
                            @click="openStaffModal"
                        >
                            Tambah staf
                        </button>
                    </template>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    <th class="pb-2 pe-3">Staf</th>
                                    <th class="pb-2 pe-3">Peran</th>
                                    <th class="pb-2 pe-3">Status</th>
                                    <th class="pb-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="member in staff" :key="member.id">
                                    <td class="py-3 pe-3">
                                        <div class="flex items-center gap-2.5">
                                            <Avatar :name="member.name" size="sm" />
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-800">
                                                    {{ member.name }}
                                                    <span
                                                        v-if="member.is_self"
                                                        class="text-[10px] font-bold text-brand-600"
                                                    >
                                                        · Anda
                                                    </span>
                                                </p>
                                                <p class="truncate text-[10px] text-slate-400">
                                                    {{ member.email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 pe-3">
                                        <select
                                            :value="member.role"
                                            :disabled="member.is_self"
                                            class="rounded-lg border-slate-200 bg-white py-1 pe-7 text-[11px] font-semibold text-slate-700 shadow-sm focus:border-brand-500 focus:ring-brand-500 disabled:opacity-50"
                                            :aria-label="`Peran ${member.name}`"
                                            @change="updateStaff(member, { role: $event.target.value })"
                                        >
                                            <option
                                                v-for="role in roles"
                                                :key="role.value"
                                                :value="role.value"
                                            >
                                                {{ role.label }}
                                            </option>
                                        </select>
                                    </td>
                                    <td class="py-3 pe-3">
                                        <span
                                            :class="[
                                                'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                                member.is_active
                                                    ? 'bg-status-available text-status-available-ink'
                                                    : 'bg-status-maintenance text-status-maintenance-ink',
                                            ]"
                                        >
                                            {{ member.is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <button
                                            type="button"
                                            :disabled="member.is_self"
                                            :class="[
                                                'rounded-lg px-2 py-1 text-[11px] font-bold',
                                                member.is_active
                                                    ? 'text-slate-400 hover:bg-rose-50 hover:text-rose-600'
                                                    : 'text-accent-600 hover:bg-accent-50',
                                                member.is_self ? 'cursor-not-allowed opacity-40' : '',
                                            ]"
                                            @click="updateStaff(member, { is_active: !member.is_active })"
                                        >
                                            {{ member.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="!staff.length">
                                    <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                                        Belum ada akun staf.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <InputError class="mt-3" :message="page.props.errors.staff" />
                </Panel>
            </template>
        </div>

        <Modal :show="staffModal" max-width="lg" @close="staffModal = false">
            <form class="p-6" @submit.prevent="createStaff">
                <h2 class="text-sm font-bold text-slate-900">Tambah akun staf</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Staf dapat langsung masuk setelah akun dibuat.
                </p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-600" for="staff-name">
                            Nama lengkap
                        </label>
                        <input
                            id="staff-name"
                            v-model="staffForm.name"
                            type="text"
                            required
                            autofocus
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="staffForm.errors.name" />
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-[11px] font-bold text-slate-600" for="staff-email">
                            Email
                        </label>
                        <input
                            id="staff-email"
                            v-model="staffForm.email"
                            type="email"
                            required
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="staffForm.errors.email" />
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="staff-password">
                            Kata sandi awal
                        </label>
                        <input
                            id="staff-password"
                            v-model="staffForm.password"
                            type="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="staffForm.errors.password" />
                    </div>

                    <div>
                        <label class="text-[11px] font-bold text-slate-600" for="staff-role">
                            Peran
                        </label>
                        <select
                            id="staff-role"
                            v-model="staffForm.role"
                            class="mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option
                                v-for="role in roles"
                                :key="role.value"
                                :value="role.value"
                            >
                                {{ role.label }}
                            </option>
                        </select>
                        <InputError class="mt-1" :message="staffForm.errors.role" />
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700"
                        @click="staffModal = false"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="staffForm.processing"
                        class="rounded-full bg-brand-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-50"
                    >
                        Buat akun
                    </button>
                </div>
            </form>
        </Modal>
    </AuthenticatedLayout>
</template>
