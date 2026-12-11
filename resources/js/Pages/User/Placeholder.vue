<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Panel from '@/Components/Panel.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
});
</script>

<template>
    <Head :title="title" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    {{ title }}
                </h1>
                <p v-if="subtitle" class="hidden text-xs text-slate-500 sm:block">
                    {{ subtitle }}
                </p>
            </div>
        </template>

        <Panel :title="title" subtitle="Segera hadir">
            <div class="flex flex-col items-center gap-2 py-12 text-center">
                <span
                    class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-50 text-brand-600"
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
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </span>
                <p class="text-sm font-semibold text-slate-800">
                    Halaman sedang disiapkan
                </p>
                <p class="max-w-sm text-xs leading-relaxed text-slate-500">
                    Modul ini belum aktif. Konten akan tampil di sini setelah
                    fitur selesai dibangun.
                </p>
            </div>
        </Panel>
    </AuthenticatedLayout>
</template>
