<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    courts: { type: Array, default: () => [] },
    addOns: { type: Array, default: () => [] },
});

const page = usePage();
const flash = computed(() => page.props.flash?.success);

const typeLabels = {
    indoor: 'Indoor',
    'semi-outdoor': 'Semi-Outdoor',
    outdoor: 'Outdoor',
};

const categoryLabels = {
    rental: 'Sewa',
    purchase: 'Beli',
};

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;

const stats = computed(() => [
    { label: 'Total lapangan', value: props.courts.length, unit: 'unit' },
    {
        label: 'Siap dipesan',
        value: props.courts.filter((court) => court.status === 'available')
            .length,
        unit: 'lapangan',
    },
    {
        label: 'Perawatan',
        value: props.courts.filter((court) => court.status === 'maintenance')
            .length,
        unit: 'lapangan',
    },
    {
        label: 'Add-on aktif',
        value: props.addOns.filter((addOn) => addOn.is_active).length,
        unit: 'item',
    },
]);

const blankCourt = {
    name: '',
    slug: '',
    type: 'indoor',
    image: '/images/court-indoor.avif',
    image_file: null,
    description: '',
    price_offpeak: 180000,
    price_peak: 240000,
    price_weekend: 260000,
    sort_order: 1,
    rates: [],
};

const courtForm = useForm({
    ...blankCourt,
    rates: [],
});
const showCourtModal = ref(false);
const editingCourt = ref(null);
const imageInput = ref(null);

const openCourtForm = (court = null) => {
    editingCourt.value = court;
    courtForm.clearErrors();

    if (court) {
        Object.assign(courtForm, {
            name: court.name,
            slug: court.slug,
            type: court.type,
            image: court.image ?? '',
            image_file: null,
            description: court.description ?? '',
            price_offpeak: court.price_offpeak,
            price_peak: court.price_peak,
            price_weekend: court.price_weekend,
            sort_order: court.sort_order,
            rates: (court.rates ?? []).map((rate) => ({
                day_type: rate.day_type,
                start_time: String(rate.start_time).slice(0, 5),
                end_time: String(rate.end_time).slice(0, 5),
                price: rate.price,
            })),
        });
    } else {
        Object.assign(courtForm, blankCourt, {
            image_file: null,
            rates: [],
            sort_order: props.courts.length + 1,
        });
    }

    showCourtModal.value = true;
};

const MAX_IMAGE_EDGE = 1600;

const downscaleImage = (file) =>
    new Promise((resolve) => {
        if (!file.type.startsWith('image/')) {
            resolve(file);

            return;
        }

        const url = URL.createObjectURL(file);
        const image = new Image();

        image.onload = () => {
            URL.revokeObjectURL(url);

            const scale = Math.min(
                1,
                MAX_IMAGE_EDGE / Math.max(image.width, image.height),
            );

            if (scale === 1 && file.size <= 1_000_000) {
                resolve(file);

                return;
            }

            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.width * scale);
            canvas.height = Math.round(image.height * scale);

            const context = canvas.getContext('2d');
            context.fillStyle = '#FFFFFF';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(image, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(
                (blob) => {
                    resolve(
                        blob
                            ? new File(
                                  [blob],
                                  `${file.name.replace(/\.[^.]+$/, '')}.jpg`,
                                  { type: 'image/jpeg' },
                              )
                            : file,
                    );
                },
                'image/jpeg',
                0.85,
            );
        };

        image.onerror = () => {
            URL.revokeObjectURL(url);
            resolve(file);
        };

        image.src = url;
    });

const onImagePick = async (event) => {
    const file = event.target.files?.[0] ?? null;
    courtForm.image_file = file ? await downscaleImage(file) : null;
};

const addRate = () => {
    courtForm.rates.push({
        day_type: 'weekday',
        start_time: '07:00',
        end_time: '16:00',
        price: courtForm.price_offpeak,
    });
};

const removeRate = (index) => {
    courtForm.rates.splice(index, 1);
};

const rateError = computed(
    () =>
        Object.entries(courtForm.errors).find(([key]) =>
            key.startsWith('rates.'),
        )?.[1],
);

const closeCourtForm = () => {
    showCourtModal.value = false;
    courtForm.clearErrors();

    if (imageInput.value) {
        imageInput.value.value = '';
    }
};

const submitCourt = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => closeCourtForm(),
    };

    if (editingCourt.value) {
        courtForm.put(
            route('admin.courts.update', editingCourt.value.id),
            options,
        );
    } else {
        courtForm.post(route('admin.courts.store'), options);
    }
};

const toggleCourtStatus = (court) => {
    router.patch(route('admin.courts.status', court.id), {}, {
        preserveScroll: true,
    });
};

const destroyCourt = (court) => {
    if (
        window.confirm(
            `Hapus ${court.name}? Tarif dan profil lapangan ikut terhapus.`,
        )
    ) {
        router.delete(route('admin.courts.destroy', court.id), {
            preserveScroll: true,
        });
    }
};

const blankAddOn = {
    name: '',
    category: 'rental',
    price: 50000,
    unit: 'per sesi',
    stock: 0,
};

const addOnForm = useForm({ ...blankAddOn });
const showAddOnModal = ref(false);
const editingAddOn = ref(null);

const openAddOnForm = (addOn = null) => {
    editingAddOn.value = addOn;
    addOnForm.clearErrors();

    if (addOn) {
        Object.assign(addOnForm, {
            name: addOn.name,
            category: addOn.category,
            price: addOn.price,
            unit: addOn.unit,
            stock: addOn.stock,
        });
    } else {
        Object.assign(addOnForm, blankAddOn);
    }

    showAddOnModal.value = true;
};

const closeAddOnForm = () => {
    showAddOnModal.value = false;
    addOnForm.reset();
    addOnForm.clearErrors();
};

const submitAddOn = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => closeAddOnForm(),
    };

    if (editingAddOn.value) {
        addOnForm.put(
            route('admin.add-ons.update', editingAddOn.value.id),
            options,
        );
    } else {
        addOnForm.post(route('admin.add-ons.store'), options);
    }
};

const toggleAddOn = (addOn) => {
    router.patch(route('admin.add-ons.toggle', addOn.id), {}, {
        preserveScroll: true,
    });
};

const destroyAddOn = (addOn) => {
    if (window.confirm(`Hapus add-on ${addOn.name}?`)) {
        router.delete(route('admin.add-ons.destroy', addOn.id), {
            preserveScroll: true,
        });
    }
};

const inputClass =
    'mt-1 block w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 shadow-sm focus:border-brand-400 focus:ring-brand-400';
const labelClass =
    'text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500';
const actionClass =
    'rounded-lg px-2 py-1 text-[11px] font-bold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400';
</script>

<template>
    <Head title="Lapangan & Tarif" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Lapangan &amp; Tarif
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Inventaris lapangan, tarif dinamis, dan add-on rental.
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <p
                v-if="flash"
                class="rounded-2xl bg-accent-50 px-4 py-3 text-xs font-semibold text-accent-700 ring-1 ring-accent-500/20"
                role="status"
            >
                {{ flash }}
            </p>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                >
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">
                        {{ stat.label }}
                    </p>
                    <p class="mt-2 flex items-baseline gap-1.5">
                        <span class="text-3xl font-black tabular-nums tracking-tight text-slate-900">
                            {{ stat.value }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-400">
                            {{ stat.unit }}
                        </span>
                    </p>
                </div>
            </div>

            <Panel
                title="Inventaris lapangan"
                subtitle="Profil, foto, status, dan tarif per jam"
            >
                <template #actions>
                    <button
                        type="button"
                        class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                        @click="openCourtForm()"
                    >
                        + Tambah lapangan
                    </button>
                </template>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[920px] border-collapse text-left">
                        <caption class="sr-only">
                            Daftar lapangan, status, dan tarif per jam
                        </caption>
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] uppercase tracking-[0.12em] text-slate-400">
                                <th scope="col" class="py-2 pr-4 font-bold">Lapangan</th>
                                <th scope="col" class="px-3 py-2 font-bold">Off-peak</th>
                                <th scope="col" class="px-3 py-2 font-bold">Prime</th>
                                <th scope="col" class="px-3 py-2 font-bold">Weekend</th>
                                <th scope="col" class="px-3 py-2 font-bold">Status</th>
                                <th scope="col" class="px-3 py-2 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="court in props.courts"
                                :key="court.id"
                                class="border-b border-slate-100 align-middle last:border-b-0"
                            >
                                <th scope="row" class="py-3 pr-4 text-left font-normal">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="court.image"
                                            :src="court.image"
                                            :alt="`Foto ${court.name}`"
                                            class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-900/5"
                                            loading="lazy"
                                        />
                                        <span
                                            v-else
                                            class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-sm font-black text-brand-500"
                                            aria-hidden="true"
                                        >
                                            {{ court.name.charAt(0) }}
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-bold text-slate-900">
                                                {{ court.name }}
                                            </span>
                                            <span class="block font-mono text-[10px] text-slate-400">
                                                {{ typeLabels[court.type] ?? court.type }} ·
                                                {{ court.slug }}
                                                <span v-if="court.rates?.length" class="text-brand-500">
                                                    · {{ court.rates.length }} override
                                                </span>
                                            </span>
                                        </span>
                                    </div>
                                </th>
                                <td class="px-3 py-3 font-mono text-xs font-semibold tabular-nums text-slate-700">
                                    {{ rupiah(court.price_offpeak) }}
                                </td>
                                <td class="px-3 py-3 font-mono text-xs font-semibold tabular-nums text-slate-700">
                                    {{ rupiah(court.price_peak) }}
                                </td>
                                <td class="px-3 py-3 font-mono text-xs font-semibold tabular-nums text-slate-700">
                                    {{ rupiah(court.price_weekend) }}
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold"
                                        :class="
                                            court.status === 'available'
                                                ? 'bg-status-available text-status-available-ink'
                                                : 'bg-status-maintenance text-status-maintenance-ink'
                                        "
                                    >
                                        {{ court.status === 'available' ? 'Tersedia' : 'Perawatan' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button
                                            type="button"
                                            :class="actionClass"
                                            @click="openCourtForm(court)"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            :class="actionClass"
                                            @click="toggleCourtStatus(court)"
                                        >
                                            {{ court.status === 'available' ? 'Maintenance' : 'Aktifkan' }}
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-lg px-2 py-1 text-[11px] font-bold text-rose-500 transition hover:bg-rose-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400"
                                            @click="destroyCourt(court)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="props.courts.length === 0">
                                <td colspan="6" class="py-10 text-center text-xs text-slate-500">
                                    Belum ada lapangan. Tambahkan lapangan pertama.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>

            <Panel
                title="Add-on & rental gear"
                subtitle="Stok dan harga sewa raket, bola, handuk, dan minuman"
            >
                <template #actions>
                    <button
                        type="button"
                        class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                        @click="openAddOnForm()"
                    >
                        + Tambah add-on
                    </button>
                </template>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] border-collapse text-left">
                        <caption class="sr-only">
                            Daftar add-on, stok, dan harga
                        </caption>
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] uppercase tracking-[0.12em] text-slate-400">
                                <th scope="col" class="py-2 pr-4 font-bold">Item</th>
                                <th scope="col" class="px-3 py-2 font-bold">Jenis</th>
                                <th scope="col" class="px-3 py-2 font-bold">Harga</th>
                                <th scope="col" class="px-3 py-2 font-bold">Stok</th>
                                <th scope="col" class="px-3 py-2 font-bold">Status</th>
                                <th scope="col" class="px-3 py-2 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="addOn in props.addOns"
                                :key="addOn.id"
                                class="border-b border-slate-100 align-middle last:border-b-0"
                            >
                                <th scope="row" class="py-3 pr-4 text-left text-sm font-semibold text-slate-900">
                                    {{ addOn.name }}
                                </th>
                                <td class="px-3 py-3 text-xs text-slate-600">
                                    {{ categoryLabels[addOn.category] ?? addOn.category }}
                                </td>
                                <td class="px-3 py-3 font-mono text-xs font-semibold tabular-nums text-slate-700">
                                    {{ addOn.price ? rupiah(addOn.price) : 'Termasuk' }}
                                    <span class="block text-[10px] font-normal text-slate-400">{{ addOn.unit }}</span>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="font-mono text-xs font-bold tabular-nums"
                                        :class="addOn.stock > 0 ? 'text-slate-700' : 'text-rose-500'"
                                    >
                                        {{ addOn.stock }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold"
                                        :class="
                                            addOn.is_active
                                                ? 'bg-status-available text-status-available-ink'
                                                : 'bg-status-maintenance text-status-maintenance-ink'
                                        "
                                    >
                                        {{ addOn.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button
                                            type="button"
                                            :class="actionClass"
                                            @click="openAddOnForm(addOn)"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            :class="actionClass"
                                            @click="toggleAddOn(addOn)"
                                        >
                                            {{ addOn.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-lg px-2 py-1 text-[11px] font-bold text-rose-500 transition hover:bg-rose-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400"
                                            @click="destroyAddOn(addOn)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="props.addOns.length === 0">
                                <td colspan="6" class="py-10 text-center text-xs text-slate-500">
                                    Belum ada add-on.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>

        <Modal :show="showCourtModal" max-width="2xl" @close="closeCourtForm">
            <form class="space-y-5 p-6" @submit.prevent="submitCourt">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900">
                            {{ editingCourt ? 'Edit lapangan' : 'Lapangan baru' }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Profil ini tampil di halaman publik dan rate card.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tutup"
                        @click="closeCourtForm"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="court-name" :class="labelClass">Nama</label>
                        <input id="court-name" v-model="courtForm.name" type="text" :class="inputClass" required />
                        <InputError :message="courtForm.errors.name" class="mt-1" />
                    </div>
                    <div>
                        <label for="court-slug" :class="labelClass">Slug URL</label>
                        <input id="court-slug" v-model="courtForm.slug" type="text" placeholder="otomatis dari nama" :class="inputClass" />
                        <InputError :message="courtForm.errors.slug" class="mt-1" />
                    </div>
                    <div>
                        <label for="court-type" :class="labelClass">Tipe</label>
                        <select id="court-type" v-model="courtForm.type" :class="inputClass">
                            <option v-for="(label, value) in typeLabels" :key="value" :value="value">
                                {{ label }}
                            </option>
                        </select>
                        <InputError :message="courtForm.errors.type" class="mt-1" />
                    </div>
                    <div>
                        <label for="court-order" :class="labelClass">Urutan tampil</label>
                        <input id="court-order" v-model.number="courtForm.sort_order" type="number" min="0" :class="inputClass" required />
                        <InputError :message="courtForm.errors.sort_order" class="mt-1" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="court-image-file" :class="labelClass">Unggah foto</label>
                        <input
                            id="court-image-file"
                            ref="imageInput"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="mt-1 block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-brand-600 hover:file:bg-brand-100"
                            @change="onImagePick"
                        />
                        <InputError :message="courtForm.errors.image_file" class="mt-1" />
                        <p v-if="courtForm.image_file" class="mt-1 font-mono text-[10px] text-slate-400">
                            {{ courtForm.image_file.name }}
                        </p>
                        <label for="court-image" :class="`${labelClass} mt-3 block`">Atau path/URL</label>
                        <input id="court-image" v-model="courtForm.image" type="text" placeholder="/images/court-indoor.avif" :class="inputClass" />
                        <InputError :message="courtForm.errors.image" class="mt-1" />
                        <img
                            v-if="courtForm.image"
                            :src="courtForm.image"
                            alt="Pratinjau foto lapangan"
                            class="mt-2 h-20 w-32 rounded-xl object-cover ring-1 ring-slate-900/5"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="court-description" :class="labelClass">Deskripsi</label>
                        <textarea id="court-description" v-model="courtForm.description" rows="3" :class="inputClass" />
                        <InputError :message="courtForm.errors.description" class="mt-1" />
                    </div>
                </div>

                <fieldset class="border-t border-slate-100 pt-4">
                    <legend class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">
                        Tarif per jam
                    </legend>
                    <div class="mt-3 grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="court-offpeak" :class="labelClass">Off-peak</label>
                            <input id="court-offpeak" v-model.number="courtForm.price_offpeak" type="number" min="0" step="1000" :class="inputClass" required />
                            <InputError :message="courtForm.errors.price_offpeak" class="mt-1" />
                        </div>
                        <div>
                            <label for="court-peak" :class="labelClass">Prime time</label>
                            <input id="court-peak" v-model.number="courtForm.price_peak" type="number" min="0" step="1000" :class="inputClass" required />
                            <InputError :message="courtForm.errors.price_peak" class="mt-1" />
                        </div>
                        <div>
                            <label for="court-weekend" :class="labelClass">Weekend</label>
                            <input id="court-weekend" v-model.number="courtForm.price_weekend" type="number" min="0" step="1000" :class="inputClass" required />
                            <InputError :message="courtForm.errors.price_weekend" class="mt-1" />
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-400">
                        Off-peak Senin–Jumat 07–16 · Prime Senin–Jumat 16–23 · Weekend sepanjang hari.
                    </p>
                </fieldset>

                <fieldset class="border-t border-slate-100 pt-4">
                    <div class="flex items-center justify-between gap-3">
                        <legend class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">
                            Override tarif per jam (opsional)
                        </legend>
                        <button
                            type="button"
                            class="rounded-lg px-2 py-1 text-[11px] font-bold text-brand-600 transition hover:bg-brand-50"
                            @click="addRate"
                        >
                            + Baris
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-400">
                        Tarif dasar di atas dipakai bila tidak ada baris yang cocok dengan hari dan jam.
                    </p>

                    <div v-if="courtForm.rates.length" class="mt-3 space-y-2">
                        <div
                            v-for="(rate, index) in courtForm.rates"
                            :key="index"
                            class="grid grid-cols-2 gap-2 sm:grid-cols-[1.2fr_1fr_1fr_1.2fr_auto]"
                        >
                            <select v-model="rate.day_type" :class="inputClass" aria-label="Jenis hari">
                                <option value="weekday">Weekday</option>
                                <option value="weekend">Weekend</option>
                            </select>
                            <input v-model="rate.start_time" type="time" :class="inputClass" aria-label="Jam mulai" required />
                            <input v-model="rate.end_time" type="time" :class="inputClass" aria-label="Jam selesai" required />
                            <input v-model.number="rate.price" type="number" min="0" step="1000" :class="inputClass" aria-label="Harga" required />
                            <button
                                type="button"
                                class="justify-self-end rounded-lg px-2.5 py-1 text-[11px] font-bold text-rose-500 transition hover:bg-rose-50"
                                :aria-label="`Hapus baris tarif ${index + 1}`"
                                @click="removeRate(index)"
                            >
                                Hapus
                            </button>
                        </div>
                        <p v-if="rateError" class="text-sm text-[#F87171]">
                            {{ rateError }}
                        </p>
                    </div>
                </fieldset>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" class="rounded-xl px-3.5 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100" @click="closeCourtForm">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 disabled:opacity-50"
                        :disabled="courtForm.processing"
                    >
                        {{ courtForm.processing ? 'Menyimpan…' : 'Simpan lapangan' }}
                    </button>
                </div>
            </form>
        </Modal>

        <Modal :show="showAddOnModal" max-width="lg" @close="closeAddOnForm">
            <form class="space-y-5 p-6" @submit.prevent="submitAddOn">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold tracking-tight text-slate-900">
                            {{ editingAddOn ? 'Edit add-on' : 'Add-on baru' }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Stok dan harga yang tampil di rate card.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tutup"
                        @click="closeAddOnForm"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="addon-name" :class="labelClass">Nama item</label>
                        <input id="addon-name" v-model="addOnForm.name" type="text" :class="inputClass" required />
                        <InputError :message="addOnForm.errors.name" class="mt-1" />
                    </div>
                    <div>
                        <label for="addon-category" :class="labelClass">Jenis</label>
                        <select id="addon-category" v-model="addOnForm.category" :class="inputClass">
                            <option v-for="(label, value) in categoryLabels" :key="value" :value="value">
                                {{ label }}
                            </option>
                        </select>
                        <InputError :message="addOnForm.errors.category" class="mt-1" />
                    </div>
                    <div>
                        <label for="addon-stock" :class="labelClass">Stok</label>
                        <input id="addon-stock" v-model.number="addOnForm.stock" type="number" min="0" :class="inputClass" required />
                        <InputError :message="addOnForm.errors.stock" class="mt-1" />
                    </div>
                    <div>
                        <label for="addon-price" :class="labelClass">Harga</label>
                        <input id="addon-price" v-model.number="addOnForm.price" type="number" min="0" step="1000" :class="inputClass" required />
                        <InputError :message="addOnForm.errors.price" class="mt-1" />
                    </div>
                    <div>
                        <label for="addon-unit" :class="labelClass">Satuan</label>
                        <input id="addon-unit" v-model="addOnForm.unit" type="text" placeholder="per sesi" :class="inputClass" required />
                        <InputError :message="addOnForm.errors.unit" class="mt-1" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" class="rounded-xl px-3.5 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100" @click="closeAddOnForm">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600 disabled:opacity-50"
                        :disabled="addOnForm.processing"
                    >
                        {{ addOnForm.processing ? 'Menyimpan…' : 'Simpan add-on' }}
                    </button>
                </div>
            </form>
        </Modal>
    </AuthenticatedLayout>
</template>
