<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    /** Full URL of an uncropped editorial photo. */
    photo: {
        type: String,
        default: 'https://images.pexels.com/photos/33641987/pexels-photo-33641987.jpeg?auto=compress&cs=tinysrgb&w=1200',
    },
    photoAlt: {
        type: String,
        default: 'Pemain padel di lapangan indoor',
    },
    caption: {
        type: String,
        default: 'Court 3 · sesi malam',
    },
    index: {
        type: String,
        default: '01',
    },
    section: {
        type: String,
        default: 'Akses anggota',
    },
});
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-[#0B0F19] px-4 py-6 font-sans text-[#F1F5F9] antialiased sm:px-6 sm:py-10"
    >
        <div
            class="grid w-full max-w-[1180px] overflow-hidden rounded-[28px] border border-white/10 bg-[#161E2E] shadow-[0_50px_140px_-50px_rgba(0,0,0,0.95)] md:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)]"
        >
            <div class="relative hidden min-h-[600px] md:block">
                <img :src="photo" :alt="photoAlt" class="absolute inset-0 h-full w-full object-cover" decoding="async" />
                <div
                    class="absolute inset-0 bg-gradient-to-t from-[#0B0F19]/95 via-[#0B0F19]/40 to-[#0B0F19]/70"
                ></div>

                <div class="relative flex h-full flex-col justify-between p-8">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-[15px] font-semibold tracking-tight">{{ section }}</span>
                        <Link
                            v-if="route().current('register')"
                            :href="route('login')"
                            class="rounded-full border border-white/35 px-4 py-1.5 text-[12px] font-medium text-[#F1F5F9] transition-colors hover:border-[#06B6D4] hover:text-[#06B6D4] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#06B6D4]"
                        >
                            Masuk
                        </Link>
                        <Link
                            v-else
                            :href="route('register')"
                            class="rounded-full border border-white/35 px-4 py-1.5 text-[12px] font-medium text-[#F1F5F9] transition-colors hover:border-[#06B6D4] hover:text-[#06B6D4] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#06B6D4]"
                        >
                            Daftar
                        </Link>
                    </div>

                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#A3E635]">Court {{ index }}</p>
                        <p class="mt-2 max-w-[300px] text-[14px] leading-relaxed text-[#94A3B8]">{{ caption }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col px-6 py-8 sm:px-10 sm:py-12 lg:px-14">
                <Link href="/" class="inline-block outline-offset-4">
                    <img
                        src="/images/brand/padelsync-lockup-horizontal-reversed.svg"
                        alt="PadelSync"
                        class="h-9 w-auto"
                    />
                </Link>

                <div class="flex flex-1 flex-col justify-center py-10">
                    <slot name="intro" />
                    <div class="mt-8">
                        <slot />
                    </div>
                </div>

                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#94A3B8]">
                    Book · Pair · Play — © 2026
                </p>
            </div>
        </div>
    </div>
</template>
