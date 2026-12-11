<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    membership: { type: Object, required: true },
    wallet: { type: Object, required: true },
    vouchers: { type: Array, default: () => [] },
    topUpOptions: { type: Array, default: () => [] },
});

const whatsappNumber = '6281234567890';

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
        label: 'Belum member',
        chip: 'bg-status-maintenance text-status-maintenance-ink',
    },
};

const planTypeLabels = {
    subscription: 'Langganan bulanan',
    credit: 'Paket kredit jam',
};

const benefitIcons = {
    discount: 'M9 14.25l6-6m4.5 3a9 9 0 11-18 0 9 9 0 0118 0z',
    calendar:
        'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
    clock: 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
    wallet:
        'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3',
    ticket:
        'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-12v.75m0 3v.75m0 3v.75m0 3V18M3.375 6.75h17.25A1.125 1.125 0 0121.75 7.875v2.25c-1.243 0-2.25 1.007-2.25 2.25s1.007 2.25 2.25 2.25v2.25a1.125 1.125 0 01-1.125 1.125H3.375A1.125 1.125 0 012.25 16.875v-2.25c1.243 0 2.25-1.007 2.25-2.25s-1.007-2.25-2.25-2.25v-2.25A1.125 1.125 0 013.375 6.75z',
};

const hasMembership = computed(() => props.membership.status !== 'none');
const isExpired = computed(() => props.membership.status === 'expired');

const balanceLabel = computed(() =>
    formatHours(props.wallet.balance),
);

const topUpForm = ref({ open: false, planId: null });

const selectedPlan = computed(
    () =>
        props.topUpOptions.find(
            (plan) => plan.id === topUpForm.value.planId,
        ) ?? null,
);

const topUpUrl = computed(() => {
    const plan = selectedPlan.value;
    const lines = [
        'Halo PadelSync, saya mau top up saldo jam.',
        plan
            ? `Paket: ${plan.name} (${formatHours(plan.credit_hours)}) — ${formatPrice(plan.price)}`
            : '',
    ].filter(Boolean);

    return `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
});

const openTopUp = () => {
    topUpForm.value.planId = props.topUpOptions[0]?.id ?? null;
    topUpForm.value.open = true;
};

const closeTopUp = () => {
    topUpForm.value.open = false;
};

const copiedCode = ref(null);

const copyCode = async (code) => {
    try {
        await navigator.clipboard.writeText(code);
        copiedCode.value = code;
        setTimeout(() => {
            copiedCode.value = null;
        }, 2000);
    } catch {
        copiedCode.value = null;
    }
};

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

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
        month: 'long',
        year: 'numeric',
    });
}

function formatDateTime(value) {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function discountLabel(voucher) {
    return voucher.discount_type === 'percentage'
        ? `${voucher.value}%`
        : formatPrice(voucher.value);
}
</script>

<template>
    <Head title="Membership & Saldo" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Membership & saldo
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Keanggotaan, saldo jam, dan voucher pribadi Anda
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-5 xl:grid-cols-12">
                <section
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-brand-800 p-6 text-white shadow-card xl:col-span-7"
                >
                    <div
                        class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-brand-400/20 blur-3xl"
                    />
                    <div
                        class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-accent-400/10 blur-3xl"
                    />

                    <div class="relative flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">
                                Status keanggotaan
                            </p>
                            <h2 class="mt-2 text-2xl font-bold tracking-tight">
                                {{ membership.plan?.name ?? 'Belum ada paket aktif' }}
                            </h2>
                            <p class="mt-1 text-xs text-slate-300">
                                {{
                                    membership.plan
                                        ? planTypeLabels[membership.plan.type]
                                        : 'Pilih paket untuk menikmati tarif member'
                                }}
                            </p>
                        </div>

                        <span
                            :class="[
                                'rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wide',
                                membershipStyles[membership.status].chip,
                            ]"
                        >
                            {{ membershipStyles[membership.status].label }}
                        </span>
                    </div>

                    <div class="relative mt-6 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Masa berlaku
                            </p>
                            <p class="mt-1 text-sm font-bold">
                                {{ formatDate(membership.expires_at) }}
                            </p>
                            <p
                                v-if="membership.days_left !== null"
                                class="mt-0.5 text-[11px] text-slate-400"
                            >
                                {{
                                    isExpired
                                        ? 'Paket sudah berakhir'
                                        : `Tersisa ${membership.days_left} hari`
                                }}
                            </p>
                            <p v-else class="mt-0.5 text-[11px] text-slate-400">
                                Tanpa masa berlaku
                            </p>
                        </div>

                        <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Diskon member
                            </p>
                            <p class="mt-1 text-sm font-bold">
                                {{ membership.plan?.discount_percent ?? 0 }}%
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                Otomatis dipakai saat checkout
                            </p>
                        </div>
                    </div>

                    <div v-if="membership.benefits.length" class="relative mt-5">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                            Keuntungan aktif
                        </p>
                        <ul class="mt-2 grid gap-2 sm:grid-cols-2">
                            <li
                                v-for="benefit in membership.benefits"
                                :key="benefit.label"
                                class="flex items-center gap-2 text-xs text-slate-200"
                            >
                                <span
                                    class="grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-white/10 text-brand-200"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        class="h-3.5 w-3.5"
                                        aria-hidden="true"
                                    >
                                        <path
                                            :d="benefitIcons[benefit.icon] ?? benefitIcons.ticket"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                                {{ benefit.label }}
                            </li>
                        </ul>
                    </div>

                    <div v-if="!hasMembership || isExpired" class="relative mt-6">
                        <Link
                            :href="route('pricing.index')"
                            class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-slate-900 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                        >
                            {{ isExpired ? 'Perpanjang keanggotaan' : 'Lihat paket membership' }}
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-4 w-4"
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
                </section>

                <section
                    class="flex flex-col rounded-2xl bg-white p-6 shadow-card ring-1 ring-slate-900/5 xl:col-span-5"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">
                                Club wallet
                            </p>
                            <p class="mt-1 text-sm font-bold text-slate-900">
                                Saldo jam prabayar
                            </p>
                        </div>
                        <span
                            class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-600"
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
                                    :d="benefitIcons.wallet"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                    </div>

                    <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                        {{ balanceLabel }}
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Saldo dipotong otomatis saat checkout booking. Berlaku 12
                        bulan sejak top-up terakhir.
                    </p>

                    <div class="mt-auto pt-5">
                        <button
                            type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-3 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                            @click="openTopUp"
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
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4.5v15m7.5-7.5h-15"
                                />
                            </svg>
                            Top up saldo
                        </button>

                        <p class="mt-3 text-center text-[11px] text-slate-400">
                            Pembayaran dikonfirmasi front desk, saldo masuk otomatis.
                        </p>
                    </div>
                </section>
            </div>

            <div class="grid gap-5 xl:grid-cols-12">
                <Panel
                    class="xl:col-span-7"
                    title="Riwayat mutasi saldo"
                    subtitle="20 transaksi terakhir"
                >
                    <template #actions>
                        <span
                            class="rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-slate-400"
                        >
                            {{ formatHours(wallet.balance) }}
                        </span>
                    </template>

                    <ul
                        v-if="wallet.transactions.length"
                        class="divide-y divide-slate-100"
                    >
                        <li
                            v-for="transaction in wallet.transactions"
                            :key="transaction.id"
                            class="flex items-center gap-3 py-3"
                        >
                            <span
                                :class="[
                                    'grid h-9 w-9 shrink-0 place-items-center rounded-xl',
                                    transaction.amount < 0
                                        ? 'bg-status-pending text-status-pending-ink'
                                        : 'bg-status-available text-status-available-ink',
                                ]"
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
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 4.5v15m0 0l-6-6m6 6l6-6"
                                        :transform="
                                            transaction.amount < 0
                                                ? 'rotate(180 12 12)'
                                                : undefined
                                        "
                                    />
                                </svg>
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">
                                    {{ transaction.description }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-400">
                                    {{ formatDateTime(transaction.created_at) }}
                                </p>
                            </div>

                            <p
                                :class="[
                                    'shrink-0 text-xs font-bold',
                                    transaction.amount < 0
                                        ? 'text-status-pending-ink'
                                        : 'text-status-available-ink',
                                ]"
                            >
                                {{ transaction.amount > 0 ? '+' : ''
                                }}{{ formatHours(transaction.amount) }}
                            </p>
                        </li>
                    </ul>

                    <div
                        v-else
                        class="flex flex-col items-center gap-2 py-10 text-center"
                    >
                        <span
                            class="grid h-10 w-10 place-items-center rounded-2xl bg-slate-50 text-slate-400"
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
                                    :d="benefitIcons.wallet"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <p class="text-xs font-semibold text-slate-700">
                            Belum ada mutasi saldo
                        </p>
                        <p class="max-w-xs text-[11px] leading-relaxed text-slate-500">
                            Top up jam prabayar untuk mulai booking lebih cepat.
                        </p>
                    </div>
                </Panel>

                <Panel
                    class="xl:col-span-5"
                    title="Voucher & rewards"
                    subtitle="Kupon yang bisa dipakai saat checkout"
                >
                    <ul v-if="vouchers.length" class="space-y-3">
                        <li
                            v-for="voucher in vouchers"
                            :key="voucher.id"
                            class="rounded-xl border border-dashed border-slate-200 bg-canvas/60 p-4"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-slate-900">
                                        {{ voucher.name }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{
                                            voucher.ends_at
                                                ? `Berlaku s.d. ${formatDate(voucher.ends_at)}`
                                                : 'Tanpa batas waktu'
                                        }}
                                    </p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full bg-status-available px-2.5 py-1 text-[10px] font-bold text-status-available-ink"
                                >
                                    {{ discountLabel(voucher) }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-center gap-2">
                                <code
                                    class="min-w-0 flex-1 truncate rounded-lg bg-white px-3 py-2 text-[11px] font-bold tracking-wider text-slate-700 ring-1 ring-slate-200"
                                >
                                    {{ voucher.code }}
                                </code>
                                <button
                                    type="button"
                                    class="rounded-lg bg-slate-900 px-3 py-2 text-[11px] font-bold text-white transition hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                    :aria-label="`Salin kode ${voucher.code}`"
                                    @click="copyCode(voucher.code)"
                                >
                                    {{ copiedCode === voucher.code ? 'Tersalin' : 'Salin' }}
                                </button>
                            </div>
                        </li>
                    </ul>

                    <div
                        v-else
                        class="flex flex-col items-center gap-2 py-10 text-center"
                    >
                        <span
                            class="grid h-10 w-10 place-items-center rounded-2xl bg-slate-50 text-slate-400"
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
                                    :d="benefitIcons.ticket"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <p class="text-xs font-semibold text-slate-700">
                            Belum ada voucher aktif
                        </p>
                        <p class="max-w-xs text-[11px] leading-relaxed text-slate-500">
                            Voucher baru otomatis muncul di sini saat promo berjalan.
                        </p>
                    </div>
                </Panel>
            </div>
        </div>

        <Modal :show="topUpForm.open" max-width="lg" @close="closeTopUp">
            <div class="p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">
                            Top up saldo jam
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Pilih paket, lalu konfirmasi ke front desk. Saldo
                            ditambahkan setelah pembayaran diterima.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-50 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                        aria-label="Tutup dialog top up"
                        @click="closeTopUp"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-5 w-5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <div v-if="topUpOptions.length" class="mt-5 space-y-2">
                    <button
                        v-for="plan in topUpOptions"
                        :key="plan.id"
                        type="button"
                        :class="[
                            'flex w-full items-center justify-between gap-3 rounded-xl border p-4 text-left transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300',
                            topUpForm.planId === plan.id
                                ? 'border-brand-500 bg-brand-50/60 ring-1 ring-brand-500'
                                : 'border-slate-200 hover:border-brand-200 hover:bg-slate-50',
                        ]"
                        :aria-pressed="topUpForm.planId === plan.id"
                        @click="topUpForm.planId = plan.id"
                    >
                        <div>
                            <p class="text-xs font-bold text-slate-900">
                                {{ plan.name }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500">
                                {{ formatHours(plan.credit_hours) }} prabayar
                            </p>
                        </div>
                        <p class="text-xs font-bold text-slate-900">
                            {{ formatPrice(plan.price) }}
                        </p>
                    </button>
                </div>

                <p v-else class="mt-5 rounded-xl bg-slate-50 p-4 text-xs text-slate-500">
                    Paket top up belum tersedia. Hubungi front desk untuk
                    menambah saldo jam.
                </p>

                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        class="rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                        @click="closeTopUp"
                    >
                        Batal
                    </button>
                    <a
                        :href="topUpUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300"
                    >
                        Konfirmasi via WhatsApp
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"
                            />
                        </svg>
                    </a>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
