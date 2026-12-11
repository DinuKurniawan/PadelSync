<script setup>
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const menuOpen = ref(false);

const currentPath = computed(() => page.url.split('?')[0].split('#')[0]);
const isActive = (href) =>
    !href.includes('#') &&
    (currentPath.value === href ||
        (href !== '/' && currentPath.value.startsWith(href)));

// shortcut: hash links, swap for route() once these public pages exist
const links = [
    { label: 'Beranda', href: '/' },
    { label: 'Lapangan', href: '/#lapangan' },
    { label: 'Fasilitas', href: '/fasilitas' },
    { label: 'Harga', href: '/harga' },
    { label: 'Akademi', href: '/akademi' },
    { label: 'Event', href: '/event' },
    { label: 'Tentang', href: '/tentang' },
];
</script>

<template>
    <header
        class="sticky top-0 z-50 border-b border-white/10 bg-[#0A192F]/90 backdrop-blur"
    >
        <div
            class="relative mx-auto flex h-[72px] max-w-7xl items-center gap-6 px-4 sm:px-6 lg:px-8"
        >
            <a
                href="/"
                class="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
            >
                <img
                    src="/images/brand/padelsync-lockup-horizontal-reversed.svg"
                    alt="PadelSync"
                    class="h-8 w-auto"
                />
            </a>

            <nav
                class="mx-auto hidden items-center gap-2 xl:flex"
                aria-label="Menu utama"
            >
                <a
                    v-for="link in links"
                    :key="link.label"
                    :href="link.href"
                    class="whitespace-nowrap px-3 py-2 text-[13px] font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                    :class="
                        isActive(link.href)
                            ? 'bg-white/5 text-[#C6FF00]'
                            : 'text-[#94A3B8] hover:bg-white/5 hover:text-[#C6FF00]'
                    "
                    :aria-current="isActive(link.href) ? 'page' : undefined"
                >
                    {{ link.label }}
                </a>
            </nav>

            <div class="ms-auto flex items-center gap-2 sm:gap-3">
                <a
                    :href="user ? route('dashboard') : route('login')"
                    class="border border-white/25 px-4 py-2 text-[13px] font-medium text-[#F8FAFC] transition-colors hover:border-[#C6FF00] hover:text-[#C6FF00] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] max-[359px]:hidden"
                >
                    {{ user ? 'Akun Saya' : 'Masuk' }}
                </a>

                <a
                    :href="user ? route('dashboard') : route('register')"
                    class="whitespace-nowrap bg-[#C6FF00] px-4 py-2 text-[13px] font-bold text-[#0A192F] transition-colors hover:bg-[#d4ff33] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00]"
                >
                    <span class="hidden sm:inline">Pesan Lapangan</span>
                    <span class="sm:hidden">Pesan</span>
                </a>

                <button
                    type="button"
                    class="rounded-lg p-2 text-[#94A3B8] transition-colors hover:bg-white/5 hover:text-[#F8FAFC] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C6FF00] xl:hidden"
                    :aria-expanded="menuOpen"
                    aria-controls="public-mobile-menu"
                    aria-label="Buka menu"
                    @click="menuOpen = !menuOpen"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-5 w-5"
                    >
                        <path
                            v-if="menuOpen"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12"
                        />
                        <path
                            v-else
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 7h16M4 12h16M4 17h16"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <nav
            v-if="menuOpen"
            id="public-mobile-menu"
            class="border-t border-white/10 xl:hidden"
            aria-label="Menu seluler"
        >
            <a
                v-for="link in links"
                :key="link.label"
                :href="link.href"
                class="block px-6 py-3 text-[14px] font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#C6FF00]"
                :class="
                    isActive(link.href)
                        ? 'bg-white/5 text-[#C6FF00]'
                        : 'text-[#94A3B8] hover:bg-white/5 hover:text-[#C6FF00]'
                "
                :aria-current="isActive(link.href) ? 'page' : undefined"
                @click="menuOpen = false"
            >
                {{ link.label }}
            </a>
        </nav>
    </header>
</template>
