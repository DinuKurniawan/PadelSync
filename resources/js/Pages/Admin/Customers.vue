<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    customers: { type: Object, required: true },
    plans: { type: Array, required: true },
    promos: { type: Array, required: true },
    stats: { type: Object, required: true },
    filters: { type: Object, required: true },
});

const page = usePage();
const successMessage = computed(() => page.props.flash?.success);

const activeTab = ref('directory');

const tabs = computed(() => [
    {
        key: 'directory',
        label: 'Direktori pemain',
        count: props.stats.total_customers,
    },
    { key: 'plans', label: 'Paket & wallet', count: props.plans.length },
    {
        key: 'promos',
        label: 'Promo & voucher',
        count: props.promos.filter((promo) => promo.is_running).length,
    },
]);

const icons = {
    users: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
    wallet: 'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3',
    badge: 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
    ticket: 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-12v.75m0 3v.75m0 3v.75m0 3V18M3.375 6.75h17.25A1.125 1.125 0 0121.75 7.875v2.25c-1.243 0-2.25 1.007-2.25 2.25s1.007 2.25 2.25 2.25v2.25a1.125 1.125 0 01-1.125 1.125H3.375A1.125 1.125 0 012.25 16.875v-2.25c1.243 0 2.25-1.007 2.25-2.25s-1.007-2.25-2.25-2.25v-2.25A1.125 1.125 0 013.375 6.75z',
    search: 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
    plus: 'M12 4.5v15m7.5-7.5h-15',
    check: 'M4.5 12.75l6 6 9-13.5',
    pause: 'M15.75 5.25v13.5m-7.5-13.5v13.5',
    arrowLeft: 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18',
    arrowRight: 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3',
};

const statTiles = computed(() => [
    {
        label: 'Pelanggan terdaftar',
        value: formatNumber(props.stats.total_customers),
        hint: 'Database pemain klub',
        icon: icons.users,
        tone: 'bg-brand-50 text-brand-600',
    },
    {
        label: 'Member aktif',
        value: formatNumber(props.stats.active_members),
        hint: 'Langganan atau paket kredit',
        icon: icons.badge,
        tone: 'bg-status-available text-status-available-ink',
    },
    {
        label: 'Saldo jam tersimpan',
        value: formatHours(props.stats.wallet_hours),
        hint: 'Total credit system pemain',
        icon: icons.wallet,
        tone: 'bg-status-booked text-status-booked-ink',
    },
    {
        label: 'Promo berjalan',
        value: formatNumber(props.stats.active_promos),
        hint: 'Voucher aktif saat ini',
        icon: icons.ticket,
        tone: 'bg-status-pending text-status-pending-ink',
    },
]);

const membershipStyles = {
    active: {
        label: 'Member aktif',
        chip: 'bg-status-available text-status-available-ink',
    },
    expired: {
        label: 'Kedaluwarsa',
        chip: 'bg-status-pending text-status-pending-ink',
    },
    none: {
        label: 'Non-member',
        chip: 'bg-status-maintenance text-status-maintenance-ink',
    },
};

const levelOptions = [
    { value: 'beginner', label: 'Beginner' },
    { value: 'bronze', label: 'Bronze' },
    { value: 'silver', label: 'Silver' },
    { value: 'gold', label: 'Gold' },
];

const updateLevel = (customer, level) => {
    router.patch(
        route('admin.customers.level', customer.id),
        { level },
        { preserveScroll: true },
    );
};

const search = ref(props.filters.search ?? '');

const applySearch = () => {
    const term = search.value.trim();

    router.get(
        route('admin.customers'),
        term ? { search: term } : {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const resetSearch = () => {
    search.value = '';
    applySearch();
};

const goToPage = (pageNumber) => {
    const query = { page: pageNumber };

    if (props.filters.search) {
        query.search = props.filters.search;
    }

    router.get(route('admin.customers'), query, {
        preserveState: true,
        preserveScroll: true,
    });
};

const topUpCustomer = ref(null);
const topUpForm = useForm({ amount: '1', description: '' });

const openTopUp = (customer) => {
    topUpCustomer.value = customer;
    topUpForm.reset();
    topUpForm.clearErrors();
    topUpForm.amount = '1';
};

const submitTopUp = () => {
    topUpForm.post(route('admin.customers.top-up', topUpCustomer.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            topUpCustomer.value = null;
        },
    });
};

const membershipCustomer = ref(null);
const membershipForm = useForm({ membership_plan_id: '' });

const openMembership = (customer) => {
    membershipCustomer.value = customer;
    membershipForm.reset();
    membershipForm.clearErrors();
    membershipForm.membership_plan_id =
        props.plans.find((plan) => plan.is_active)?.id ?? '';
};

const submitMembership = () => {
    membershipForm.post(
        route('admin.customers.membership', membershipCustomer.value.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                membershipCustomer.value = null;
            },
        },
    );
};

const toggleStatus = (customer) => {
    router.patch(route('admin.customers.status', customer.id), {}, {
        preserveScroll: true,
        preserveState: true,
    });
};

const showPlanModal = ref(false);
const planForm = useForm({
    name: '',
    type: 'subscription',
    price: '',
    duration_days: 30,
    credit_hours: '',
    discount_percent: 0,
});

const openPlanModal = () => {
    planForm.reset();
    planForm.clearErrors();
    showPlanModal.value = true;
};

const submitPlan = () => {
    planForm.post(route('admin.customers.plans.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showPlanModal.value = false;
            planForm.reset();
        },
    });
};

const togglePlan = (plan) => {
    router.patch(route('admin.customers.plans.toggle', plan.id), {}, {
        preserveScroll: true,
        preserveState: true,
    });
};

const showPromoModal = ref(false);
const promoForm = useForm({
    name: '',
    code: '',
    discount_type: 'percentage',
    value: 10,
    starts_at: '',
    ends_at: '',
    max_uses: '',
});

const openPromoModal = () => {
    promoForm.reset();
    promoForm.clearErrors();
    showPromoModal.value = true;
};

const submitPromo = () => {
    promoForm.post(route('admin.customers.promos.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showPromoModal.value = false;
            promoForm.reset();
        },
    });
};

const togglePromo = (promo) => {
    router.patch(route('admin.customers.promos.toggle', promo.id), {}, {
        preserveScroll: true,
        preserveState: true,
    });
};

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

function formatNumber(value) {
    return Number(value).toLocaleString('id-ID');
}

function formatPrice(value) {
    return rupiah.format(value);
}

function formatHours(value) {
    return `${Number(value).toLocaleString('id-ID', {
        maximumFractionDigits: 1,
    })} jam`;
}

function formatDate(value) {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function promoDiscount(promo) {
    return promo.discount_type === 'percentage'
        ? `${promo.value}%`
        : formatPrice(promo.value);
}
</script>

<template>
    <Head title="Pelanggan & Member" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Pelanggan & Member
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Direktori pemain, membership, wallet, dan promo klub
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div
                v-if="successMessage"
                role="status"
                class="flex items-center gap-2 rounded-xl bg-status-available px-4 py-3 text-xs font-semibold text-status-available-ink"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="h-4 w-4 shrink-0"
                    aria-hidden="true"
                >
                    <path
                        :d="icons.check"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                {{ successMessage }}
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div
                    v-for="tile in statTiles"
                    :key="tile.label"
                    class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                >
                    <div class="flex items-start justify-between gap-3">
                        <span
                            :class="[
                                'grid h-10 w-10 place-items-center rounded-xl',
                                tile.tone,
                            ]"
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
                                    :d="tile.icon"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <span
                            class="rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400"
                        >
                            {{ tile.hint }}
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-slate-500">
                        {{ tile.label }}
                    </p>
                    <p class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900">
                        {{ tile.value }}
                    </p>
                </div>
            </div>

            <div
                class="flex flex-wrap items-center gap-1 rounded-2xl bg-white p-1.5 shadow-card ring-1 ring-slate-900/5"
                role="tablist"
                aria-label="Modul pelanggan dan member"
            >
                <button
                    v-for="tab in tabs"
                    :key="tab.key"
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === tab.key"
                    :class="[
                        'inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400',
                        activeTab === tab.key
                            ? 'bg-brand-500 text-white shadow-md shadow-brand-500/25'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800',
                    ]"
                    @click="activeTab = tab.key"
                >
                    {{ tab.label }}
                    <span
                        :class="[
                            'rounded-full px-1.5 py-0.5 text-[10px] font-bold',
                            activeTab === tab.key
                                ? 'bg-white/20 text-white'
                                : 'bg-slate-100 text-slate-500',
                        ]"
                    >
                        {{ tab.count }}
                    </span>
                </button>
            </div>

            <section
                v-if="activeTab === 'directory'"
                class="min-w-0 rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                role="tabpanel"
            >
                <header
                    class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"
                >
                    <div>
                        <h2 class="text-sm font-bold tracking-tight text-slate-900">
                            Direktori pemain
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Riwayat saldo jam, paket aktif, dan status akun
                        </p>
                    </div>

                    <form
                        class="flex w-full items-center gap-2 sm:w-auto"
                        @submit.prevent="applySearch"
                    >
                        <label class="sr-only" for="customer-search">
                            Cari pelanggan
                        </label>
                        <div class="relative w-full sm:w-64">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                aria-hidden="true"
                            >
                                <path
                                    :d="icons.search"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <input
                                id="customer-search"
                                v-model="search"
                                type="search"
                                placeholder="Nama, email, atau telepon"
                                class="w-full rounded-xl border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500"
                            />
                        </div>
                        <button
                            v-if="filters.search"
                            type="button"
                            class="rounded-xl px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800"
                            @click="resetSearch"
                        >
                            Reset
                        </button>
                        <button
                            type="submit"
                            class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                        >
                            Cari
                        </button>
                    </form>
                </header>

                <div class="-mx-5 overflow-x-auto">
                    <table class="min-w-[1000px] w-full text-left">
                        <thead>
                            <tr class="border-y border-slate-100 bg-slate-50/60 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 py-2.5">Pemain</th>
                                <th class="px-3 py-2.5">Level</th>
                                <th class="px-3 py-2.5">Paket</th>
                                <th class="px-3 py-2.5">Saldo jam</th>
                                <th class="px-3 py-2.5">Bergabung</th>
                                <th class="px-3 py-2.5">Akun</th>
                                <th class="px-5 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="customer in customers.data"
                                :key="customer.id"
                                class="align-middle transition hover:bg-slate-50/60"
                            >
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <Avatar :name="customer.name" size="sm" />
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-slate-800">
                                                {{ customer.name }}
                                            </p>
                                            <p class="truncate text-[11px] text-slate-500">
                                                {{ customer.email }}
                                            </p>
                                            <p class="truncate text-[11px] text-slate-400">
                                                {{ customer.phone || 'Telepon belum diisi' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <label class="sr-only" :for="`level-${customer.id}`">
                                        Level {{ customer.name }}
                                    </label>
                                    <select
                                        :id="`level-${customer.id}`"
                                        :value="customer.level"
                                        class="rounded-lg border-slate-200 py-1 text-[11px] font-semibold text-slate-700 focus:border-brand-500 focus:ring-brand-500"
                                        @change="updateLevel(customer, $event.target.value)"
                                    >
                                        <option
                                            v-for="option in levelOptions"
                                            :key="option.value"
                                            :value="option.value"
                                        >
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="text-xs font-semibold text-slate-800">
                                        {{ customer.plan?.name ?? 'Belum ada paket' }}
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        <span
                                            :class="[
                                                'rounded-full px-2 py-0.5 text-[10px] font-bold',
                                                membershipStyles[customer.membership_status].chip,
                                            ]"
                                        >
                                            {{ membershipStyles[customer.membership_status].label }}
                                        </span>
                                        <span
                                            v-if="customer.membership_expires_at"
                                            class="text-[10px] font-medium text-slate-400"
                                        >
                                            s.d. {{ formatDate(customer.membership_expires_at) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="text-xs font-bold text-slate-900">
                                        {{ formatHours(customer.wallet_balance) }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ formatNumber(customer.transactions_count) }} transaksi
                                    </p>
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-500">
                                    {{ formatDate(customer.joined_at) }}
                                </td>
                                <td class="px-3 py-3">
                                    <button
                                        type="button"
                                        role="switch"
                                        :aria-checked="customer.is_active"
                                        :aria-label="`${customer.is_active ? 'Suspend' : 'Aktifkan'} akun ${customer.name}`"
                                        :class="[
                                            'relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2',
                                            customer.is_active ? 'bg-accent-500' : 'bg-slate-300',
                                        ]"
                                        @click="toggleStatus(customer)"
                                    >
                                        <span
                                            :class="[
                                                'pointer-events-none inline-block h-4 w-4 rounded-full bg-white shadow transition',
                                                customer.is_active ? 'translate-x-4' : 'translate-x-0',
                                            ]"
                                        />
                                    </button>
                                    <p
                                        :class="[
                                            'mt-1 text-[10px] font-bold',
                                            customer.is_active ? 'text-accent-600' : 'text-slate-400',
                                        ]"
                                    >
                                        {{ customer.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </p>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            class="rounded-lg bg-brand-50 px-2.5 py-1.5 text-[11px] font-bold text-brand-600 transition hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                            @click="openTopUp(customer)"
                                        >
                                            Top up
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                            @click="openMembership(customer)"
                                        >
                                            Paket
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="!customers.data.length"
                        class="px-5 py-12 text-center"
                    >
                        <p class="text-sm font-semibold text-slate-800">
                            Tidak ada pelanggan ditemukan
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Coba kata kunci lain atau nonaktifkan filter pencarian.
                        </p>
                    </div>
                </div>

                <footer
                    class="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4 text-[11px] text-slate-500 sm:flex-row sm:items-center sm:justify-between"
                >
                    <p>
                        Menampilkan {{ customers.from ?? 0 }}–{{ customers.to ?? 0 }}
                        dari {{ customers.total }} pelanggan
                    </p>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-semibold transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                            :disabled="customers.current_page <= 1"
                            @click="goToPage(customers.current_page - 1)"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-3.5 w-3.5"
                                aria-hidden="true"
                            >
                                <path
                                    :d="icons.arrowLeft"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            Sebelumnya
                        </button>
                        <span class="px-2 font-bold text-slate-700">
                            {{ customers.current_page }} / {{ customers.last_page }}
                        </span>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 font-semibold transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                            :disabled="customers.current_page >= customers.last_page"
                            @click="goToPage(customers.current_page + 1)"
                        >
                            Berikutnya
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-3.5 w-3.5"
                                aria-hidden="true"
                            >
                                <path
                                    :d="icons.arrowRight"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>
                    </div>
                </footer>
            </section>

            <section
                v-else-if="activeTab === 'plans'"
                class="space-y-4"
                role="tabpanel"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold tracking-tight text-slate-900">
                            Paket membership & wallet
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Langganan bulanan, paket kredit jam, dan diskon member
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                        @click="openPlanModal"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                            aria-hidden="true"
                        >
                            <path
                                :d="icons.plus"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Buat paket
                    </button>
                </div>

                <div
                    v-if="plans.length"
                    class="grid gap-5 md:grid-cols-2 xl:grid-cols-3"
                >
                    <article
                        v-for="plan in plans"
                        :key="plan.id"
                        class="flex flex-col rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <span
                                class="rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-brand-600"
                            >
                                {{ plan.type_label }}
                            </span>
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                    plan.is_active
                                        ? 'bg-status-available text-status-available-ink'
                                        : 'bg-status-maintenance text-status-maintenance-ink',
                                ]"
                            >
                                {{ plan.is_active ? 'Dijual' : 'Diarsipkan' }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-sm font-bold text-slate-900">
                            {{ plan.name }}
                        </h3>
                        <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                            {{ formatPrice(plan.price) }}
                            <span class="text-xs font-medium text-slate-400">
                                / {{ plan.type === 'subscription' ? 'bulan' : 'paket' }}
                            </span>
                        </p>

                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-center gap-2">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="h-3.5 w-3.5 text-accent-500"
                                    aria-hidden="true"
                                >
                                    <path
                                        :d="icons.check"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                                {{
                                    plan.type === 'subscription'
                                        ? `Aktif ${plan.duration_days} hari`
                                        : `${plan.credit_hours} jam kredit`
                                }}
                            </li>
                            <li class="flex items-center gap-2">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="h-3.5 w-3.5 text-accent-500"
                                    aria-hidden="true"
                                >
                                    <path
                                        :d="icons.check"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                                Diskon member {{ plan.discount_percent }}%
                            </li>
                            <li class="flex items-center gap-2">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="h-3.5 w-3.5 text-accent-500"
                                    aria-hidden="true"
                                >
                                    <path
                                        :d="icons.check"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                                {{ formatNumber(plan.customers_count) }} pelanggan
                            </li>
                        </ul>

                        <button
                            type="button"
                            class="mt-5 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                            @click="togglePlan(plan)"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-4 w-4"
                                aria-hidden="true"
                            >
                                <path
                                    :d="plan.is_active ? icons.pause : icons.check"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            {{ plan.is_active ? 'Arsipkan paket' : 'Aktifkan paket' }}
                        </button>
                    </article>
                </div>

                <div
                    v-else
                    class="rounded-2xl bg-white px-5 py-12 text-center shadow-card ring-1 ring-slate-900/5"
                >
                    <p class="text-sm font-semibold text-slate-800">
                        Belum ada paket membership
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Buat paket langganan bulanan atau paket kredit jam untuk
                        mulai menjual membership.
                    </p>
                </div>
            </section>

            <section
                v-else
                class="min-w-0 rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                role="tabpanel"
            >
                <header
                    class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"
                >
                    <div>
                        <h2 class="text-sm font-bold tracking-tight text-slate-900">
                            Promo & voucher
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Kode diskon grand opening, jam sepi, dan kampanye lain
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                        @click="openPromoModal"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                            aria-hidden="true"
                        >
                            <path
                                :d="icons.plus"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Buat promo
                    </button>
                </header>

                <div class="-mx-5 overflow-x-auto">
                    <table class="min-w-[860px] w-full text-left">
                        <thead>
                            <tr class="border-y border-slate-100 bg-slate-50/60 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 py-2.5">Kode</th>
                                <th class="px-3 py-2.5">Promo</th>
                                <th class="px-3 py-2.5">Diskon</th>
                                <th class="px-3 py-2.5">Periode</th>
                                <th class="px-3 py-2.5">Pemakaian</th>
                                <th class="px-3 py-2.5">Status</th>
                                <th class="px-5 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="promo in promos"
                                :key="promo.id"
                                class="transition hover:bg-slate-50/60"
                            >
                                <td class="px-5 py-3">
                                    <span
                                        class="inline-flex rounded-lg bg-slate-900 px-2.5 py-1 font-mono text-[11px] font-semibold tracking-wide text-white"
                                    >
                                        {{ promo.code }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-xs font-semibold text-slate-800">
                                    {{ promo.name }}
                                </td>
                                <td class="px-3 py-3">
                                    <p class="text-xs font-bold text-slate-900">
                                        {{ promoDiscount(promo) }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ promo.discount_type === 'percentage' ? 'Persen' : 'Potongan tetap' }}
                                    </p>
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-500">
                                    {{ formatDate(promo.starts_at) }} –
                                    {{ promo.ends_at ? formatDate(promo.ends_at) : 'seterusnya' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-600">
                                    {{ formatNumber(promo.used_count) }}
                                    <span class="text-slate-400">
                                        / {{ promo.max_uses ? formatNumber(promo.max_uses) : '∞' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            promo.is_running
                                                ? 'bg-status-available text-status-available-ink'
                                                : 'bg-status-maintenance text-status-maintenance-ink',
                                        ]"
                                    >
                                        {{ promo.is_running ? 'Berjalan' : promo.is_active ? 'Terjadwal / berakhir' : 'Dijeda' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button
                                        type="button"
                                        class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                        @click="togglePromo(promo)"
                                    >
                                        {{ promo.is_active ? 'Jeda' : 'Aktifkan' }}
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="!promos.length"
                        class="px-5 py-12 text-center"
                    >
                        <p class="text-sm font-semibold text-slate-800">
                            Belum ada kode promo
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Buat voucher pertama untuk mendorong kunjungan di jam
                            sepi atau grand opening.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <Modal :show="Boolean(topUpCustomer)" max-width="md" @close="topUpCustomer = null">
            <div class="p-6">
                <h2 class="text-sm font-bold text-slate-900">
                    Top up saldo jam
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ topUpCustomer?.name }} · saldo saat ini
                    {{ formatHours(topUpCustomer?.wallet_balance ?? 0) }}
                </p>

                <form class="mt-5 space-y-4" @submit.prevent="submitTopUp">
                    <div>
                        <label for="topup-amount" class="block text-xs font-semibold text-slate-600">
                            Jumlah jam
                        </label>
                        <input
                            id="topup-amount"
                            v-model="topUpForm.amount"
                            type="number"
                            min="0.5"
                            max="100"
                            step="0.5"
                            required
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="topUpForm.errors.amount" />
                    </div>
                    <div>
                        <label for="topup-description" class="block text-xs font-semibold text-slate-600">
                            Catatan
                        </label>
                        <input
                            id="topup-description"
                            v-model="topUpForm.description"
                            type="text"
                            maxlength="100"
                            placeholder="Top up tunai di front office"
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="topUpForm.errors.description" />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50"
                            @click="topUpCustomer = null"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="topUpForm.processing"
                            class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-60"
                        >
                            Tambah saldo
                        </button>
                    </div>
                </form>
            </div>
        </Modal>

        <Modal
            :show="Boolean(membershipCustomer)"
            max-width="md"
            @close="membershipCustomer = null"
        >
            <div class="p-6">
                <h2 class="text-sm font-bold text-slate-900">
                    Beri paket membership
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ membershipCustomer?.name }} · paket aktif
                    {{ membershipCustomer?.plan?.name ?? 'belum ada' }}
                </p>

                <form class="mt-5 space-y-4" @submit.prevent="submitMembership">
                    <div>
                        <label
                            for="membership-plan"
                            class="block text-xs font-semibold text-slate-600"
                        >
                            Paket
                        </label>
                        <select
                            id="membership-plan"
                            v-model="membershipForm.membership_plan_id"
                            required
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option value="" disabled>Pilih paket aktif</option>
                            <option
                                v-for="plan in plans.filter((item) => item.is_active)"
                                :key="plan.id"
                                :value="plan.id"
                            >
                                {{ plan.name }} · {{ formatPrice(plan.price) }}
                            </option>
                        </select>
                        <InputError
                            class="mt-1"
                            :message="membershipForm.errors.membership_plan_id"
                        />
                        <p class="mt-2 text-[11px] leading-relaxed text-slate-400">
                            Langganan mengatur masa aktif. Paket kredit langsung
                            menambah saldo jam pelanggan.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50"
                            @click="membershipCustomer = null"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="membershipForm.processing"
                            class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-60"
                        >
                            Terapkan paket
                        </button>
                    </div>
                </form>
            </div>
        </Modal>

        <Modal :show="showPlanModal" max-width="lg" @close="showPlanModal = false">
            <div class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Buat paket membership</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Paket langganan bulanan atau paket kredit jam bermain
                </p>

                <form class="mt-5 space-y-4" @submit.prevent="submitPlan">
                    <div>
                        <label for="plan-name" class="block text-xs font-semibold text-slate-600">
                            Nama paket
                        </label>
                        <input
                            id="plan-name"
                            v-model="planForm.name"
                            type="text"
                            maxlength="100"
                            required
                            placeholder="Premium Bulanan"
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="planForm.errors.name" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="plan-type" class="block text-xs font-semibold text-slate-600">
                                Jenis paket
                            </label>
                            <select
                                id="plan-type"
                                v-model="planForm.type"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            >
                                <option value="subscription">Langganan bulanan</option>
                                <option value="credit">Paket kredit jam</option>
                            </select>
                            <InputError class="mt-1" :message="planForm.errors.type" />
                        </div>
                        <div>
                            <label for="plan-price" class="block text-xs font-semibold text-slate-600">
                                Harga (Rp)
                            </label>
                            <input
                                id="plan-price"
                                v-model="planForm.price"
                                type="number"
                                min="0"
                                step="1000"
                                required
                                placeholder="450000"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="planForm.errors.price" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div v-if="planForm.type === 'subscription'">
                            <label for="plan-duration" class="block text-xs font-semibold text-slate-600">
                                Masa aktif (hari)
                            </label>
                            <input
                                id="plan-duration"
                                v-model="planForm.duration_days"
                                type="number"
                                min="1"
                                max="365"
                                required
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="planForm.errors.duration_days" />
                        </div>
                        <div v-else>
                            <label for="plan-credit" class="block text-xs font-semibold text-slate-600">
                                Jam kredit
                            </label>
                            <input
                                id="plan-credit"
                                v-model="planForm.credit_hours"
                                type="number"
                                min="0.5"
                                max="500"
                                step="0.5"
                                required
                                placeholder="10"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="planForm.errors.credit_hours" />
                        </div>
                        <div>
                            <label for="plan-discount" class="block text-xs font-semibold text-slate-600">
                                Diskon member (%)
                            </label>
                            <input
                                id="plan-discount"
                                v-model="planForm.discount_percent"
                                type="number"
                                min="0"
                                max="100"
                                required
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="planForm.errors.discount_percent" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50"
                            @click="showPlanModal = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="planForm.processing"
                            class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-60"
                        >
                            Simpan paket
                        </button>
                    </div>
                </form>
            </div>
        </Modal>

        <Modal :show="showPromoModal" max-width="lg" @close="showPromoModal = false">
            <div class="p-6">
                <h2 class="text-sm font-bold text-slate-900">Buat kode promo</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Voucher diskon untuk booking lapangan atau event klub
                </p>

                <form class="mt-5 space-y-4" @submit.prevent="submitPromo">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="promo-name" class="block text-xs font-semibold text-slate-600">
                                Nama promo
                            </label>
                            <input
                                id="promo-name"
                                v-model="promoForm.name"
                                type="text"
                                maxlength="100"
                                required
                                placeholder="Grand Opening"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="promoForm.errors.name" />
                        </div>
                        <div>
                            <label for="promo-code" class="block text-xs font-semibold text-slate-600">
                                Kode
                            </label>
                            <input
                                id="promo-code"
                                v-model="promoForm.code"
                                type="text"
                                maxlength="30"
                                required
                                placeholder="GRANDOPENING"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white font-mono text-sm uppercase text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="promoForm.errors.code" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="promo-type" class="block text-xs font-semibold text-slate-600">
                                Jenis diskon
                            </label>
                            <select
                                id="promo-type"
                                v-model="promoForm.discount_type"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            >
                                <option value="percentage">Persen (%)</option>
                                <option value="fixed">Potongan tetap (Rp)</option>
                            </select>
                            <InputError class="mt-1" :message="promoForm.errors.discount_type" />
                        </div>
                        <div>
                            <label for="promo-value" class="block text-xs font-semibold text-slate-600">
                                {{ promoForm.discount_type === 'percentage' ? 'Diskon (%)' : 'Potongan (Rp)' }}
                            </label>
                            <input
                                id="promo-value"
                                v-model="promoForm.value"
                                type="number"
                                min="1"
                                :max="promoForm.discount_type === 'percentage' ? 100 : 10000000"
                                required
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="promoForm.errors.value" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="promo-start" class="block text-xs font-semibold text-slate-600">
                                Mulai (opsional)
                            </label>
                            <input
                                id="promo-start"
                                v-model="promoForm.starts_at"
                                type="date"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="promoForm.errors.starts_at" />
                        </div>
                        <div>
                            <label for="promo-end" class="block text-xs font-semibold text-slate-600">
                                Berakhir (opsional)
                            </label>
                            <input
                                id="promo-end"
                                v-model="promoForm.ends_at"
                                type="date"
                                class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                            />
                            <InputError class="mt-1" :message="promoForm.errors.ends_at" />
                        </div>
                    </div>

                    <div>
                        <label for="promo-max" class="block text-xs font-semibold text-slate-600">
                            Batas pemakaian (opsional)
                        </label>
                        <input
                            id="promo-max"
                            v-model="promoForm.max_uses"
                            type="number"
                            min="1"
                            max="100000"
                            placeholder="Tanpa batas"
                            class="mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                        />
                        <InputError class="mt-1" :message="promoForm.errors.max_uses" />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50"
                            @click="showPromoModal = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="promoForm.processing"
                            class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-brand-600 disabled:opacity-60"
                        >
                            Simpan promo
                        </button>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
