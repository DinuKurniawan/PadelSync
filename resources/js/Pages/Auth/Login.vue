<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import GoogleButton from '@/Components/GoogleButton.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/33641987/pexels-photo-33641987.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Pemain padel berpose dengan raket di lapangan indoor"
        caption="Court 3 · sesi malam. Jadwal, lawan sparring, dan skor set Anda menunggu."
        index="01"
        section="Akses anggota"
    >
        <Head title="Masuk" />

        <template #intro>
            <Link
                href="/"
                class="mb-4 inline-flex self-start items-center gap-2 text-[13px] text-[#94A3B8] transition-colors hover:text-[#F1F5F9] focus-visible:text-[#06B6D4] focus-visible:outline-none"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    class="h-4 w-4"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12l7.5-7.5M4 12h17" />
                </svg>
                Kembali ke beranda
            </Link>
            <h1 class="page-title">
                Kembali ke<br />
                <span class="text-[#A3E635]">lapangan.</span>
            </h1>
            <p class="mt-2 text-[13px] text-[#94A3B8]">Masuk untuk melanjutkan sesi Anda di PadelSync.</p>
        </template>

        <p
            v-if="status"
            class="mb-5 rounded-lg border-l-2 border-[#A3E635] bg-[#A3E635]/10 px-4 py-3 text-[13px] text-[#A3E635]"
        >
            {{ status }}
        </p>

        <p
            v-if="$page.props.flash?.error"
            class="mb-5 rounded-lg border-l-2 border-[#F87171] bg-[#F87171]/10 px-4 py-3 text-[13px] text-[#F87171]"
        >
            {{ $page.props.flash.error }}
        </p>

        <GoogleButton />

        <div class="my-6 flex items-center gap-4 font-mono text-[11px] uppercase tracking-[0.2em] text-[#94A3B8]">
            <span class="h-px flex-1 bg-white/15"></span>
            atau email
            <span class="h-px flex-1 bg-white/15"></span>
        </div>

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

            <AuthField
                id="password"
                v-model="form.password"
                label="Kata sandi"
                type="password"
                autocomplete="current-password"
                :error="form.errors.password"
            >
                <template #aside>
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-[12px] text-[#06B6D4] transition-colors hover:text-[#F1F5F9]"
                    >
                        Lupa kata sandi?
                    </Link>
                </template>
            </AuthField>

            <label class="flex items-center gap-2.5 text-[13px] text-[#94A3B8]">
                <input
                    type="checkbox"
                    v-model="form.remember"
                    class="h-4 w-4 rounded border-white/25 bg-[#0B0F19] text-[#06B6D4] focus:ring-[#06B6D4] focus:ring-offset-0"
                />
                Ingat saya di perangkat ini
            </label>

            <button
                type="submit"
                :disabled="form.processing"
                class="h-11 w-full rounded-md bg-[#A3E635] text-[14px] font-semibold text-[#0B0F19] transition-colors hover:bg-[#BEF264] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A3E635] focus-visible:ring-offset-2 focus-visible:ring-offset-[#161E2E] disabled:opacity-50"
            >
                {{ form.processing ? 'Memproses…' : 'Masuk' }}
            </button>
        </form>

        <p class="mt-6 text-center text-[13px] text-[#94A3B8]">
            Belum punya akun?
            <Link :href="route('register')" class="font-medium text-[#06B6D4] hover:text-[#F1F5F9]">
                Daftar
            </Link>
        </p>
    </GuestLayout>
</template>
