<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout
        photo="https://images.pexels.com/photos/33641987/pexels-photo-33641987.jpeg?auto=compress&cs=tinysrgb&w=1200"
        photo-alt="Pemain padel berpose dengan raket di lapangan indoor"
        caption="Verifikasi · langkah terakhir sebelum booking pertama."
        index="02"
        section="Verifikasi email"
    >
        <Head title="Verifikasi email" />

        <template #intro>
            <h1 class="page-title">
                Satu langkah<br />
                <span class="text-[#A3E635]">lagi.</span>
            </h1>
            <p class="mt-2 text-[13px] text-[#94A3B8]">Klik tautan di email kami untuk mengaktifkan akun.</p>
        </template>

        <p
            v-if="verificationLinkSent"
            class="mb-5 rounded-lg border-l-2 border-[#A3E635] bg-[#A3E635]/10 px-4 py-3 text-[13px] text-[#A3E635]"
        >
            Tautan verifikasi baru sudah dikirim ke email yang Anda daftarkan.
        </p>

        <form @submit.prevent="submit" class="space-y-4">
            <button
                type="submit"
                :disabled="form.processing"
                class="h-11 w-full rounded-md bg-[#A3E635] text-[14px] font-semibold text-[#0B0F19] transition-colors hover:bg-[#BEF264] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A3E635] focus-visible:ring-offset-2 focus-visible:ring-offset-[#161E2E] disabled:opacity-50"
            >
                {{ form.processing ? 'Mengirim…' : 'Kirim ulang verifikasi' }}
            </button>
        </form>

        <div class="mt-6 text-center">
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="text-[13px] text-[#94A3B8] underline underline-offset-4 transition-colors hover:text-[#F1F5F9]"
            >
                Keluar
            </Link>
        </div>
    </GuestLayout>
</template>
