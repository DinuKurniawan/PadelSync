<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/34079417/pexels-photo-34079417.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Raket dan bola padel di atas lapangan biru"
        caption="Raket & bola · jeda antar set. Kami kirim tautan aman untuk kata sandi baru."
        index="03"
        section="Pemulihan akun"
    >
        <Head title="Lupa kata sandi" />

        <template #intro>
            <h1 class="page-title">
                Kembali ke<br />
                <span class="text-[#A3E635]">akun Anda.</span>
            </h1>
            <p class="mt-2 text-[13px] text-[#94A3B8]">Masukkan email terdaftar, kami kirim tautan reset.</p>
        </template>

        <p
            v-if="status"
            class="mb-5 rounded-lg border-l-2 border-[#A3E635] bg-[#A3E635]/10 px-4 py-3 text-[13px] text-[#A3E635]"
        >
            {{ status }}
        </p>

        <form @submit.prevent="submit" class="space-y-4">
            <AuthField
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
                autofocus
                :error="form.errors.email"
            />

            <button
                type="submit"
                :disabled="form.processing"
                class="h-11 w-full rounded-md bg-[#A3E635] text-[14px] font-semibold text-[#0B0F19] transition-colors hover:bg-[#BEF264] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A3E635] focus-visible:ring-offset-2 focus-visible:ring-offset-[#161E2E] disabled:opacity-50"
            >
                {{ form.processing ? 'Mengirim…' : 'Kirim tautan' }}
            </button>
        </form>

        <p class="mt-6 text-center text-[13px] text-[#94A3B8]">
            Ingat kata sandi?
            <Link :href="route('login')" class="font-medium text-[#06B6D4] hover:text-[#F1F5F9]">
                Kembali masuk
            </Link>
        </p>
    </GuestLayout>
</template>
