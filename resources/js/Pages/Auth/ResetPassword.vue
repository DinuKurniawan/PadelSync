<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/39558863/pexels-photo-39558863.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Dua pemain padel menyentuhkan raket di atas net"
        caption="Jabat raket · awal set. Kata sandi baru, lapangan yang sama."
        index="03"
        section="Pemulihan akun"
    >
        <Head title="Atur ulang kata sandi" />

        <template #intro>
            <h1 class="font-serif text-[clamp(34px,3.4vw,42px)] leading-[1.02] tracking-tight">
                Kata sandi baru,<br />
                <em class="italic text-[#A3E635]">lapangan sama.</em>
            </h1>
            <p class="mt-3 text-[14px] text-[#94A3B8]">Tentukan kata sandi baru untuk kembali mengatur sesi Anda.</p>
        </template>

        <form @submit.prevent="submit" class="space-y-5">
            <AuthField
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
                autofocus
                :error="form.errors.email"
            />

            <AuthField
                id="password"
                v-model="form.password"
                label="Kata sandi baru"
                type="password"
                autocomplete="new-password"
                :error="form.errors.password"
            />

            <AuthField
                id="password_confirmation"
                v-model="form.password_confirmation"
                label="Ulangi kata sandi"
                type="password"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />

            <button
                type="submit"
                :disabled="form.processing"
                class="h-12 w-full rounded-lg bg-[#A3E635] text-[14px] font-semibold text-[#0B0F19] transition-colors hover:bg-[#BEF264] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A3E635] focus-visible:ring-offset-2 focus-visible:ring-offset-[#161E2E] disabled:opacity-50"
            >
                {{ form.processing ? 'Menyimpan…' : 'Simpan kata sandi' }}
            </button>
        </form>
    </GuestLayout>
</template>
