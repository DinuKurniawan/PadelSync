<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/34079417/pexels-photo-34079417.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Raket dan bola padel di atas lapangan biru"
        caption="Area terbatas · konfirmasi sebelum masuk ke pengaturan akun."
        index="03"
        section="Keamanan akun"
    >
        <Head title="Konfirmasi kata sandi" />

        <template #intro>
            <h1 class="page-title">
                Area<br />
                <span class="text-[#A3E635]">terkunci.</span>
            </h1>
            <p class="mt-2 text-[13px] text-[#94A3B8]">Konfirmasi kata sandi sebelum melanjutkan.</p>
        </template>

        <form @submit.prevent="submit" class="space-y-4">
            <AuthField
                id="password"
                v-model="form.password"
                label="Kata sandi"
                type="password"
                autocomplete="current-password"
                autofocus
                :error="form.errors.password"
            />

            <button
                type="submit"
                :disabled="form.processing"
                class="h-11 w-full rounded-md bg-[#A3E635] text-[14px] font-semibold text-[#0B0F19] transition-colors hover:bg-[#BEF264] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A3E635] focus-visible:ring-offset-2 focus-visible:ring-offset-[#161E2E] disabled:opacity-50"
            >
                {{ form.processing ? 'Memeriksa…' : 'Konfirmasi' }}
            </button>
        </form>
    </GuestLayout>
</template>
