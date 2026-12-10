<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import GoogleButton from '@/Components/GoogleButton.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/40279411/pexels-photo-40279411.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Pemain padel memukul bola pada pertandingan indoor"
        caption="Servis pertama · set pembuka. Satu akun untuk booking, sparring, dan skor."
        index="02"
        section="Pendaftaran"
    >
        <Head title="Daftar" />

        <template #intro>
            <h1 class="font-serif text-[clamp(34px,3.4vw,42px)] leading-[1.02] tracking-tight">
                Mulai dari<br />
                <em class="italic text-[#A3E635]">servis pertama.</em>
            </h1>
            <p class="mt-3 text-[14px] text-[#94A3B8]">Buat akun untuk booking lapangan dan mencari lawan.</p>
        </template>

        <p
            v-if="$page.props.flash?.error"
            class="mb-6 rounded-lg border-l-2 border-[#F87171] bg-[#F87171]/10 px-4 py-3 text-[13px] text-[#F87171]"
        >
            {{ $page.props.flash.error }}
        </p>

        <GoogleButton />

        <div class="my-7 flex items-center gap-4 font-mono text-[9px] uppercase tracking-[0.2em] text-[#94A3B8]">
            <span class="h-px flex-1 bg-white/15"></span>
            atau email
            <span class="h-px flex-1 bg-white/15"></span>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <AuthField
                id="name"
                v-model="form.name"
                label="Nama"
                autocomplete="name"
                autofocus
                :error="form.errors.name"
            />

            <AuthField
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
                :error="form.errors.email"
            />

            <AuthField
                id="password"
                v-model="form.password"
                label="Kata sandi"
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
                {{ form.processing ? 'Memproses…' : 'Daftar' }}
            </button>
        </form>

        <p class="mt-7 text-center text-[13px] text-[#94A3B8]">
            Sudah punya akun?
            <Link :href="route('login')" class="font-medium text-[#06B6D4] hover:text-[#F1F5F9]">
                Masuk
            </Link>
        </p>
    </GuestLayout>
</template>
