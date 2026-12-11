<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DonutChart from '@/Components/DonutChart.vue';
import Panel from '@/Components/Panel.vue';
import StatCard from '@/Components/StatCard.vue';
import TrendChart from '@/Components/TrendChart.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const pad = (value) => String(value).padStart(2, '0');

const dateFor = (daysAgo = 0) => {
    const date = new Date();
    date.setDate(date.getDate() - daysAgo);
    return date;
};

const toISODate = (date) =>
    `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

const shortDate = (date) =>
    date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

const longDate = (date) =>
    date.toLocaleDateString('id-ID', {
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

const compactRupiah = (value) =>
    `Rp ${(value / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
const millions = (value) => Number((value / 1e6).toFixed(1));

const categories = [
    { key: 'court', label: 'Sewa lapangan', color: '#0052CC' },
    { key: 'equipment', label: 'Sewa alat', color: '#16A34A' },
    { key: 'coaching', label: 'Kelas coaching', color: '#92400E' },
    { key: 'event', label: 'Tiket turnamen', color: '#1E40AF' },
];

const methods = [
    { key: 'qris', label: 'QRIS', channel: 'Gateway', color: '#0052CC' },
    { key: 'va', label: 'Virtual Account', channel: 'Gateway', color: '#3D82F0' },
    { key: 'card', label: 'Kartu kredit', channel: 'Gateway', color: '#1E40AF' },
    { key: 'cash', label: 'Tunai', channel: 'Kasir', color: '#16A34A' },
    { key: 'edc', label: 'Mesin EDC', channel: 'Kasir', color: '#92400E' },
];

const statusMeta = {
    paid: { label: 'Lunas', badge: 'bg-status-booked text-status-booked-ink' },
    pending: { label: 'Menunggu', badge: 'bg-status-pending text-status-pending-ink' },
    refunded: { label: 'Refund', badge: 'bg-rose-50 text-rose-600' },
};

const transactions = [
    { id: 1, daysAgo: 0, time: '20:11', customer: 'Reza Pratama', ref: 'EDC-3320', category: 'court', method: 'edc', amount: 260000, status: 'paid' },
    { id: 2, daysAgo: 0, time: '19:12', customer: 'Maya Kusuma', ref: 'INV-7713', category: 'court', method: 'va', amount: 180000, status: 'pending' },
    { id: 3, daysAgo: 0, time: '18:32', customer: 'Hanna Putri', ref: 'QRIS-2401', category: 'court', method: 'qris', amount: 240000, status: 'paid' },
    { id: 4, daysAgo: 0, time: '16:05', customer: 'Terry Halim', ref: 'INV-7712', category: 'court', method: 'va', amount: 240000, status: 'paid' },
    { id: 5, daysAgo: 0, time: '10:24', customer: 'Dinda Ayu', ref: 'CASH-0912', category: 'equipment', method: 'cash', amount: 45000, status: 'paid' },
    { id: 6, daysAgo: 0, time: '09:15', customer: 'Sari Melati', ref: 'QRIS-2402', category: 'coaching', method: 'qris', amount: 175000, status: 'paid' },
    { id: 7, daysAgo: 1, time: '19:50', customer: 'Wilson Prasetyo', ref: 'QRIS-2395', category: 'court', method: 'qris', amount: 240000, status: 'paid' },
    { id: 8, daysAgo: 1, time: '15:02', customer: 'Nadia Suryani', ref: 'INV-7698', category: 'equipment', method: 'va', amount: 35000, status: 'paid' },
    { id: 9, daysAgo: 1, time: '13:30', customer: 'Bagas Wirawan', ref: 'CARD-2396', category: 'event', method: 'card', amount: 300000, status: 'paid' },
    { id: 10, daysAgo: 1, time: '08:40', customer: 'Fajar Nugroho', ref: 'CASH-0905', category: 'court', method: 'cash', amount: 180000, status: 'paid' },
    { id: 11, daysAgo: 2, time: '20:05', customer: 'Kevin Tanoto', ref: 'QRIS-2380', category: 'court', method: 'qris', amount: 260000, status: 'paid' },
    { id: 12, daysAgo: 2, time: '18:20', customer: 'Clara Halim', ref: 'INV-7680', category: 'coaching', method: 'va', amount: 350000, status: 'paid' },
    { id: 13, daysAgo: 2, time: '16:40', customer: 'Yoga Pratama', ref: 'EDC-3311', category: 'court', method: 'edc', amount: 240000, status: 'paid' },
    { id: 14, daysAgo: 2, time: '09:30', customer: 'Tia Lestari', ref: 'QRIS-2381', category: 'equipment', method: 'qris', amount: 45000, status: 'paid' },
    { id: 15, daysAgo: 3, time: '19:15', customer: 'Andi Kurniawan', ref: 'CARD-2375', category: 'court', method: 'card', amount: 360000, status: 'paid' },
    { id: 16, daysAgo: 3, time: '16:10', customer: 'Melisa Tan', ref: 'INV-7662', category: 'coaching', method: 'va', amount: 175000, status: 'paid' },
    { id: 17, daysAgo: 3, time: '12:45', customer: 'Steven Chandra', ref: 'CASH-0898', category: 'event', method: 'cash', amount: 500000, status: 'paid' },
    { id: 18, daysAgo: 4, time: '20:20', customer: 'Farah Nabila', ref: 'QRIS-2360', category: 'court', method: 'qris', amount: 240000, status: 'paid' },
    { id: 19, daysAgo: 4, time: '17:35', customer: 'Ivan Santosa', ref: 'EDC-3301', category: 'court', method: 'edc', amount: 180000, status: 'paid' },
    { id: 20, daysAgo: 4, time: '11:00', customer: 'Rudi Hartono', ref: 'INV-7640', category: 'coaching', method: 'va', amount: 350000, status: 'refunded' },
    { id: 21, daysAgo: 5, time: '18:55', customer: 'Nadine Wijaya', ref: 'QRIS-2340', category: 'event', method: 'qris', amount: 250000, status: 'paid' },
    { id: 22, daysAgo: 5, time: '14:25', customer: 'Rendy Gunawan', ref: 'INV-7621', category: 'court', method: 'va', amount: 240000, status: 'paid' },
    { id: 23, daysAgo: 5, time: '10:10', customer: 'Oscar Pratama', ref: 'QRIS-2341', category: 'equipment', method: 'qris', amount: 60000, status: 'pending' },
    { id: 24, daysAgo: 6, time: '19:40', customer: 'Gaby Sutanto', ref: 'CASH-0880', category: 'court', method: 'cash', amount: 240000, status: 'paid' },
    { id: 25, daysAgo: 6, time: '15:15', customer: 'Andini Putri', ref: 'QRIS-2320', category: 'coaching', method: 'qris', amount: 175000, status: 'paid' },
    { id: 26, daysAgo: 8, time: '20:00', customer: 'Hendra Kusuma', ref: 'QRIS-2300', category: 'court', method: 'qris', amount: 240000, status: 'paid' },
    { id: 27, daysAgo: 8, time: '13:20', customer: 'Sinta Dewi', ref: 'INV-7580', category: 'event', method: 'va', amount: 300000, status: 'paid' },
    { id: 28, daysAgo: 8, time: '09:45', customer: 'Bayu Aji', ref: 'EDC-3280', category: 'equipment', method: 'edc', amount: 50000, status: 'paid' },
    { id: 29, daysAgo: 10, time: '19:30', customer: 'Larissa Wijaya', ref: 'CARD-2270', category: 'court', method: 'card', amount: 520000, status: 'paid' },
    { id: 30, daysAgo: 10, time: '16:00', customer: 'Bimo Santoso', ref: 'CASH-0860', category: 'coaching', method: 'cash', amount: 175000, status: 'paid' },
    { id: 31, daysAgo: 10, time: '10:35', customer: 'Nadia Suryani', ref: 'INV-7551', category: 'court', method: 'va', amount: 180000, status: 'refunded' },
    { id: 32, daysAgo: 12, time: '18:10', customer: 'Kevin Tanoto', ref: 'QRIS-2240', category: 'event', method: 'qris', amount: 500000, status: 'paid' },
    { id: 33, daysAgo: 12, time: '14:50', customer: 'Tia Lestari', ref: 'INV-7520', category: 'coaching', method: 'va', amount: 350000, status: 'paid' },
    { id: 34, daysAgo: 15, time: '20:15', customer: 'Maya Kusuma', ref: 'QRIS-2200', category: 'court', method: 'qris', amount: 260000, status: 'paid' },
    { id: 35, daysAgo: 15, time: '11:25', customer: 'Fajar Nugroho', ref: 'EDC-3240', category: 'court', method: 'edc', amount: 180000, status: 'paid' },
    { id: 36, daysAgo: 18, time: '16:30', customer: 'Sari Melati', ref: 'INV-7460', category: 'event', method: 'va', amount: 300000, status: 'paid' },
    { id: 37, daysAgo: 18, time: '09:05', customer: 'Rudi Hartono', ref: 'CASH-0820', category: 'equipment', method: 'cash', amount: 45000, status: 'paid' },
    { id: 38, daysAgo: 21, time: '18:45', customer: 'Hanna Putri', ref: 'QRIS-2160', category: 'coaching', method: 'qris', amount: 175000, status: 'paid' },
    { id: 39, daysAgo: 21, time: '13:00', customer: 'Bagas Wirawan', ref: 'INV-7420', category: 'court', method: 'va', amount: 360000, status: 'paid' },
    { id: 40, daysAgo: 25, time: '10:20', customer: 'Clara Halim', ref: 'CARD-2110', category: 'event', method: 'card', amount: 250000, status: 'paid' },
];

const periods = [
    { key: 'today', label: 'Hari ini', days: 1 },
    { key: 'week', label: '7 hari', days: 7 },
    { key: 'month', label: '30 hari', days: 30 },
];

const period = ref('month');
const search = ref('');
const methodFilter = ref('');
const statusFilter = ref('');

const activePeriod = computed(() =>
    periods.find((item) => item.key === period.value),
);

const periodTransactions = computed(() =>
    transactions.filter((item) => item.daysAgo < activePeriod.value.days),
);

const periodLabel = computed(() => {
    if (period.value === 'today') {
        return longDate(dateFor(0));
    }

    return `${shortDate(dateFor(activePeriod.value.days - 1))} – ${longDate(dateFor(0))}`;
});

const paidTransactions = computed(() =>
    periodTransactions.value.filter((item) => item.status === 'paid'),
);

const sumAmount = (rows) => rows.reduce((total, item) => total + item.amount, 0);

const revenue = computed(() => sumAmount(paidTransactions.value));
const pendingTotal = computed(() =>
    sumAmount(periodTransactions.value.filter((item) => item.status === 'pending')),
);
const refundTotal = computed(() =>
    sumAmount(periodTransactions.value.filter((item) => item.status === 'refunded')),
);
const averageTicket = computed(() =>
    paidTransactions.value.length
        ? revenue.value / paidTransactions.value.length
        : 0,
);

const transactionLog = computed(() => {
    const query = search.value.trim().toLowerCase();

    return periodTransactions.value
        .filter((item) => {
            const matchesQuery =
                !query ||
                item.customer.toLowerCase().includes(query) ||
                item.ref.toLowerCase().includes(query);

            return (
                matchesQuery &&
                (!methodFilter.value || item.method === methodFilter.value) &&
                (!statusFilter.value || item.status === statusFilter.value)
            );
        })
        .sort((a, b) => a.daysAgo - b.daysAgo || b.time.localeCompare(a.time));
});

const methodByKey = (key) => methods.find((method) => method.key === key);
const categoryLabel = (key) => categories.find((item) => item.key === key)?.label ?? key;
const methodLabel = (key) => methodByKey(key)?.label ?? key;
const methodChannel = (key) => methodByKey(key)?.channel ?? '—';

const methodRows = computed(() =>
    methods
        .map((method) => ({
            label: method.label,
            color: method.color,
            value: sumAmount(
                paidTransactions.value.filter((item) => item.method === method.key),
            ),
        }))
        .filter((row) => row.value > 0),
);

const categoryRows = computed(() =>
    categories.map((category) => {
        const rows = paidTransactions.value.filter(
            (item) => item.category === category.key,
        );
        const total = sumAmount(rows);

        return {
            ...category,
            count: rows.length,
            total,
            share: revenue.value ? (total / revenue.value) * 100 : 0,
        };
    }),
);

const reconcileRows = computed(() =>
    [
        {
            key: 'gateway',
            label: 'Payment gateway',
            hint: 'QRIS · Virtual Account · Kartu kredit',
            methods: ['qris', 'va', 'card'],
        },
        {
            key: 'cashier',
            label: 'Kasir di tempat',
            hint: 'Tunai · Mesin EDC',
            methods: ['cash', 'edc'],
        },
    ].map((channel) => {
        const rows = periodTransactions.value.filter((item) =>
            channel.methods.includes(item.method),
        );
        const sumByStatus = (status) =>
            sumAmount(rows.filter((item) => item.status === status));

        return {
            ...channel,
            count: rows.length,
            received: sumByStatus('paid'),
            pending: sumByStatus('pending'),
            refunded: sumByStatus('refunded'),
        };
    }),
);

const gatewaySettleRate = computed(() => {
    const channel = reconcileRows.value.find((row) => row.key === 'gateway');
    const total = channel.received + channel.pending + channel.refunded;

    return total ? Math.round((channel.received / total) * 100) : 0;
});

const trendSeries = computed(() => [
    {
        name: 'Pendapatan',
        color: '#0052CC',
        points: Array.from({ length: 7 }, (_, index) => {
            const offset = 6 - index;
            const total = transactions
                .filter((item) => item.status === 'paid' && item.daysAgo === offset)
                .reduce((sum, item) => sum + item.amount, 0);

            return millions(total);
        }),
    },
]);

const trendLabels = computed(() =>
    Array.from({ length: 7 }, (_, index) =>
        shortDate(dateFor(6 - index)),
    ),
);

const stats = computed(() => [
    {
        label: 'Pendapatan diterima',
        value: rupiah(revenue.value),
        tone: 'violet',
        points: [18, 22, 20, 26, 24, 31, 29, 38],
        icon: [
            'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Transaksi lunas',
        value: `${paidTransactions.value.length} transaksi`,
        tone: 'emerald',
        points: [12, 16, 15, 21, 19, 24, 23, 27],
        icon: [
            'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Menunggu pembayaran',
        value: rupiah(pendingTotal.value),
        tone: 'amber',
        points: [8, 12, 10, 14, 11, 16, 13, 15],
        icon: [
            'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    },
    {
        label: 'Rata-rata transaksi',
        value: rupiah(averageTicket.value),
        tone: 'pink',
        points: [20, 24, 22, 27, 26, 30, 29, 33],
        icon: [
            'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
        ],
    },
]);

const escapeHtml = (value) =>
    String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;');

const escapeCsv = (value) => `"${String(value ?? '').replaceAll('"', '""')}"`;

const exportBase = () => `laporan-keuangan-padelsync-${period.value}-${toISODate(dateFor(0))}`;

const download = (blob, filename) => {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
    URL.revokeObjectURL(url);
};

const reportRows = () => [
    ['Laporan keuangan PadelSync'],
    ['Periode', periodLabel.value],
    ['Dibuat', longDate(dateFor(0))],
    [],
    ['Ringkasan'],
    ['Pendapatan diterima', revenue.value],
    ['Menunggu pembayaran', pendingTotal.value],
    ['Refund', refundTotal.value],
    ['Transaksi lunas', paidTransactions.value.length],
    [],
    ['Log transaksi'],
    ['Tanggal', 'Referensi', 'Pelanggan', 'Kategori', 'Metode', 'Kanal', 'Status', 'Nominal (IDR)'],
    ...transactionLog.value.map((item) => [
        shortDate(dateFor(item.daysAgo)),
        item.ref,
        item.customer,
        categoryLabel(item.category),
        methodLabel(item.method),
        methodChannel(item.method),
        statusMeta[item.status].label,
        item.amount,
    ]),
    [],
    ['Rekap pendapatan per kategori'],
    ['Kategori', 'Transaksi', 'Pendapatan (IDR)', 'Porsi (%)'],
    ...categoryRows.value.map((row) => [
        row.label,
        row.count,
        row.total,
        row.share.toFixed(1),
    ]),
    ['Total', paidTransactions.value.length, revenue.value, '100'],
    [],
    ['Rekonsiliasi pembayaran'],
    ['Kanal', 'Diterima (IDR)', 'Menunggu (IDR)', 'Refund (IDR)'],
    ...reconcileRows.value.map((row) => [
        row.label,
        row.received,
        row.pending,
        row.refunded,
    ]),
];

const exportCsv = () => {
    const csv =
        '\uFEFF' +
        reportRows()
            .map((row) => row.map(escapeCsv).join(';'))
            .join('\r\n');

    download(
        new Blob([csv], { type: 'text/csv;charset=utf-8' }),
        `${exportBase()}.csv`,
    );
};

const exportExcel = () => {
    const rows = reportRows()
        .map(
            (row) =>
                `<tr>${row.map((cell) => `<td>${escapeHtml(cell)}</td>`).join('')}</tr>`,
        )
        .join('');

    const html = `<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body><table border="1">${rows}</table></body></html>`;

    download(
        new Blob(['\uFEFF' + html], {
            type: 'application/vnd.ms-excel;charset=utf-8',
        }),
        `${exportBase()}.xls`,
    );
};

const pdfTable = (headers, rows) => `
    <table>
        <thead><tr>${headers.map((header) => `<th>${escapeHtml(header)}</th>`).join('')}</tr></thead>
        <tbody>${rows
            .map(
                (row) =>
                    `<tr>${row.map((cell) => `<td>${escapeHtml(cell)}</td>`).join('')}</tr>`,
            )
            .join('')}</tbody>
    </table>`;

const exportPdf = () => {
    const win = window.open('', '_blank', 'width=960,height=1000');

    if (!win) {
        return;
    }

    const categoryTable = pdfTable(
        ['Kategori', 'Transaksi', 'Pendapatan', 'Porsi'],
        categoryRows.value.map((row) => [
            row.label,
            row.count,
            rupiah(row.total),
            `${row.share.toFixed(1)}%`,
        ]),
    );

    const reconcileTable = pdfTable(
        ['Kanal', 'Diterima', 'Menunggu', 'Refund'],
        reconcileRows.value.map((row) => [
            row.label,
            rupiah(row.received),
            rupiah(row.pending),
            rupiah(row.refunded),
        ]),
    );

    const logTable = pdfTable(
        ['Tanggal', 'Referensi', 'Pelanggan', 'Kategori', 'Metode', 'Status', 'Nominal'],
        transactionLog.value.map((item) => [
            shortDate(dateFor(item.daysAgo)),
            item.ref,
            item.customer,
            categoryLabel(item.category),
            methodLabel(item.method),
            statusMeta[item.status].label,
            rupiah(item.amount),
        ]),
    );

    win.document.write(`<!doctype html>
        <html><head><meta charset="utf-8"><title>Laporan keuangan PadelSync</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 32px; color: #0f172a; }
            h1 { font-size: 20px; margin: 0 0 4px; }
            h2 { font-size: 14px; margin: 24px 0 8px; }
            p { font-size: 12px; color: #64748b; margin: 0; }
            table { width: 100%; border-collapse: collapse; font-size: 11px; }
            th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
            th { background: #f1f5f9; }
            .summary { display: flex; gap: 12px; margin-top: 16px; }
            .summary div { flex: 1; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; }
            .summary span { display: block; font-size: 10px; color: #64748b; }
            .summary strong { font-size: 14px; }
            @media print { body { margin: 12mm; } }
        </style></head>
        <body>
            <h1>Laporan keuangan PadelSync</h1>
            <p>Periode ${escapeHtml(periodLabel.value)} · dibuat ${escapeHtml(longDate(dateFor(0)))}</p>
            <div class="summary">
                <div><span>Pendapatan diterima</span><strong>${escapeHtml(rupiah(revenue.value))}</strong></div>
                <div><span>Menunggu pembayaran</span><strong>${escapeHtml(rupiah(pendingTotal.value))}</strong></div>
                <div><span>Refund</span><strong>${escapeHtml(rupiah(refundTotal.value))}</strong></div>
                <div><span>Transaksi lunas</span><strong>${paidTransactions.value.length}</strong></div>
            </div>
            <h2>Rekap pendapatan per kategori</h2>${categoryTable}
            <h2>Rekonsiliasi pembayaran</h2>${reconcileTable}
            <h2>Log transaksi (${transactionLog.value.length} baris)</h2>${logTable}
        </body></html>`);
    win.document.close();
    win.focus();
    setTimeout(() => win.print(), 200);
};
</script>

<template>
    <Head title="Keuangan & laporan" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Keuangan & laporan
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Rekonsiliasi pembayaran & laporan pendapatan · {{ periodLabel }}
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <div class="flex flex-1 gap-1.5">
                    <button
                        v-for="item in periods"
                        :key="item.key"
                        type="button"
                        :class="[
                            'rounded-full px-3.5 py-1.5 text-xs font-bold transition',
                            period === item.key
                                ? 'bg-brand-500 text-white shadow-card'
                                : 'bg-white text-slate-500 ring-1 ring-slate-900/5 hover:text-brand-600',
                        ]"
                        @click="period = item.key"
                    >
                        {{ item.label }}
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <span class="hidden text-[10px] font-bold uppercase tracking-wide text-slate-400 sm:block">
                        Ekspor
                    </span>
                    <button
                        type="button"
                        class="rounded-full bg-white px-3.5 py-1.5 text-xs font-bold text-slate-600 ring-1 ring-slate-900/5 transition hover:text-brand-600"
                        @click="exportCsv"
                    >
                        CSV
                    </button>
                    <button
                        type="button"
                        class="rounded-full bg-white px-3.5 py-1.5 text-xs font-bold text-slate-600 ring-1 ring-slate-900/5 transition hover:text-brand-600"
                        @click="exportExcel"
                    >
                        Excel
                    </button>
                    <button
                        type="button"
                        class="rounded-full bg-brand-500 px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-brand-600"
                        @click="exportPdf"
                    >
                        PDF
                    </button>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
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
                    class="xl:col-span-7"
                    title="Pendapatan 7 hari terakhir"
                    subtitle="Pembayaran lunas · juta rupiah"
                >
                    <template #actions>
                        <span class="text-[11px] font-bold text-slate-900">
                            {{ compactRupiah(revenue) }}
                        </span>
                    </template>
                    <TrendChart :series="trendSeries" :labels="trendLabels" />
                </Panel>

                <Panel
                    class="xl:col-span-5"
                    title="Metode pembayaran"
                    subtitle="Porsi penerimaan periode ini"
                >
                    <div class="flex flex-col items-center gap-4">
                        <DonutChart
                            :segments="methodRows"
                            :center-value="compactRupiah(revenue)"
                            center-label="Terkumpul"
                        />
                        <div class="w-full space-y-2.5">
                            <div
                                v-for="row in methodRows"
                                :key="row.label"
                                class="flex items-center gap-2 text-xs"
                            >
                                <span
                                    class="h-2.5 w-2.5 shrink-0 rounded-full"
                                    :style="{ backgroundColor: row.color }"
                                />
                                <span class="font-medium text-slate-500">
                                    {{ row.label }}
                                </span>
                                <span class="ms-auto font-bold text-slate-900">
                                    {{ compactRupiah(row.value) }}
                                </span>
                            </div>
                            <p v-if="!methodRows.length" class="text-center text-xs text-slate-400">
                                Belum ada pembayaran lunas pada periode ini.
                            </p>
                        </div>
                    </div>
                </Panel>
            </div>

            <Panel
                title="Log transaksi"
                :subtitle="`Pembayaran gateway & kasir · ${periodLabel}`"
            >
                <template #actions>
                    <span class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                        {{ transactionLog.length }} transaksi
                    </span>
                </template>

                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari pelanggan atau referensi…"
                        class="w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:max-w-xs"
                    />
                    <select
                        v-model="methodFilter"
                        class="rounded-xl border-slate-200 bg-white text-xs font-semibold text-slate-700 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    >
                        <option value="">Semua metode</option>
                        <option
                            v-for="method in methods"
                            :key="method.key"
                            :value="method.key"
                        >
                            {{ method.label }}
                        </option>
                    </select>
                    <select
                        v-model="statusFilter"
                        class="rounded-xl border-slate-200 bg-white text-xs font-semibold text-slate-700 shadow-sm focus:border-brand-500 focus:ring-brand-500"
                    >
                        <option value="">Semua status</option>
                        <option
                            v-for="(meta, key) in statusMeta"
                            :key="key"
                            :value="key"
                        >
                            {{ meta.label }}
                        </option>
                    </select>
                    <span class="text-[10px] font-semibold text-slate-400 sm:ms-auto">
                        Nominal lunas: {{ rupiah(revenue) }}
                    </span>
                </div>

                <div class="-mx-5 overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="px-5 pb-3 font-bold">Waktu</th>
                                <th class="px-3 pb-3 font-bold">Pelanggan</th>
                                <th class="px-3 pb-3 font-bold">Kategori</th>
                                <th class="px-3 pb-3 font-bold">Metode</th>
                                <th class="px-3 pb-3 font-bold">Status</th>
                                <th class="px-5 pb-3 text-right font-bold">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="item in transactionLog"
                                :key="item.id"
                                class="border-t border-slate-100"
                            >
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-slate-700">
                                        {{ shortDate(dateFor(item.daysAgo)) }}
                                    </p>
                                    <p class="text-[10px] text-slate-400">{{ item.time }}</p>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-semibold text-slate-800">{{ item.customer }}</p>
                                    <p class="font-mono text-[10px] text-slate-400">{{ item.ref }}</p>
                                </td>
                                <td class="px-3 py-3 text-slate-500">
                                    {{ categoryLabel(item.category) }}
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-semibold text-slate-700">{{ methodLabel(item.method) }}</p>
                                    <p class="text-[10px] text-slate-400">{{ methodChannel(item.method) }}</p>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            statusMeta[item.status].badge,
                                        ]"
                                    >
                                        {{ statusMeta[item.status].label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-slate-800">
                                    {{ rupiah(item.amount) }}
                                </td>
                            </tr>
                            <tr v-if="!transactionLog.length">
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">
                                    Tidak ada transaksi yang cocok dengan filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>

            <div class="grid gap-5 xl:grid-cols-12">
                <Panel
                    class="xl:col-span-7"
                    title="Laporan pendapatan"
                    subtitle="Rekap kategori · hanya transaksi lunas"
                >
                    <template #actions>
                        <span class="text-[11px] font-bold text-slate-900">
                            {{ rupiah(revenue) }}
                        </span>
                    </template>

                    <ul class="space-y-3">
                        <li v-for="row in categoryRows" :key="row.key">
                            <div class="flex items-center gap-2 text-xs">
                                <span
                                    class="h-2.5 w-2.5 shrink-0 rounded-full"
                                    :style="{ backgroundColor: row.color }"
                                />
                                <span class="font-semibold text-slate-800">{{ row.label }}</span>
                                <span class="text-[10px] text-slate-400">
                                    {{ row.count }} transaksi
                                </span>
                                <span class="ms-auto font-bold text-slate-900">
                                    {{ rupiah(row.total) }}
                                </span>
                                <span class="w-10 text-right text-[10px] font-bold text-slate-400">
                                    {{ row.share.toFixed(0) }}%
                                </span>
                            </div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-slate-100">
                                <div
                                    class="h-full rounded-full"
                                    :style="{
                                        width: `${row.share}%`,
                                        backgroundColor: row.color,
                                    }"
                                />
                            </div>
                        </li>
                    </ul>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                        <span class="font-bold uppercase tracking-wide text-slate-400">Total</span>
                        <span class="font-bold text-slate-900">{{ rupiah(revenue) }}</span>
                    </div>
                </Panel>

                <Panel
                    class="xl:col-span-5"
                    title="Rekonsiliasi pembayaran"
                    subtitle="Gateway otomatis vs kasir di tempat"
                >
                    <ul class="space-y-3">
                        <li
                            v-for="channel in reconcileRows"
                            :key="channel.key"
                            class="rounded-xl bg-slate-50 p-4 ring-1 ring-inset ring-slate-900/5"
                        >
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <p class="text-xs font-bold text-slate-800">{{ channel.label }}</p>
                                    <p class="text-[10px] text-slate-400">{{ channel.hint }}</p>
                                </div>
                                <p class="text-sm font-bold text-slate-900">
                                    {{ rupiah(channel.received) }}
                                </p>
                            </div>
                            <p class="mt-2 text-[10px] font-semibold text-slate-500">
                                {{ channel.count }} transaksi ·
                                menunggu {{ rupiah(channel.pending) }} ·
                                refund {{ rupiah(channel.refunded) }}
                            </p>
                        </li>
                    </ul>
                    <p class="mt-3 text-[10px] leading-relaxed text-slate-400">
                        {{ gatewaySettleRate }}% transaksi gateway sudah tersettle pada periode ini.
                        Pembayaran tunai & EDC dicocokkan dengan setoran kasir harian.
                    </p>
                </Panel>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
