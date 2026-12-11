<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Panel from '@/Components/Panel.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import ManageSessionsForm from './Partials/ManageSessionsForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    sessions: {
        type: Array,
        default: () => [],
    },
});

const flash = computed(() => usePage().props.flash?.success);
</script>

<template>
    <Head title="Profil & Pengaturan" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Profil & pengaturan
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Kelola data diri, keamanan akun, dan perangkat yang masuk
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

            <div class="grid gap-5 xl:grid-cols-3">
                <div class="space-y-5 xl:col-span-2">
                    <Panel
                        title="Data diri & kontak"
                        subtitle="Nama, foto, nomor WhatsApp, dan tangan dominan"
                    >
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                        />
                    </Panel>

                    <Panel
                        title="Keamanan akun"
                        subtitle="Ganti kata sandi secara berkala"
                    >
                        <UpdatePasswordForm />
                    </Panel>
                </div>

                <div class="space-y-5">
                    <Panel
                        title="Perangkat yang masuk"
                        subtitle="Sesi aktif di akun Anda"
                    >
                        <ManageSessionsForm :sessions="sessions" />
                    </Panel>

                    <Panel
                        title="Hapus akun"
                        subtitle="Tindakan permanen"
                    >
                        <DeleteUserForm />
                    </Panel>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
