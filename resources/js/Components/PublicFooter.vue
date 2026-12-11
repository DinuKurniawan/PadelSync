<script setup>
const year = new Date().getFullYear();

const contact = {
    address: 'PadelSync Arena, Jl. Sport Center No. 12, Jakarta Selatan',
    whatsapp: 'https://wa.me/6281234567890?text=Halo%20PadelSync%2C%20saya%20mau%20booking%20lapangan.',
};

const explore = [
    { label: 'Lapangan & fasilitas', href: '/fasilitas' },
    { label: 'Harga & keanggotaan', href: '/harga' },
    { label: 'Pelatihan & kelas', href: '/akademi' },
    { label: 'Turnamen & komunitas', href: '/event' },
    { label: 'Tentang & FAQ', href: '/tentang' },
    { label: 'Lokasi & kontak', href: '/#tentang' },
];
</script>

<template>
    <footer class="bg-[#0A192F] text-[#94A3B8]">
        <div
            class="mx-auto grid max-w-7xl gap-10 border-t border-white/10 px-4 py-14 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr] lg:px-8"
        >
            <div>
                <a href="/" class="inline-block">
                    <img
                        src="/images/brand/padelsync-lockup-horizontal-reversed.svg"
                        alt="PadelSync"
                        class="h-9 w-auto"
                    />
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed">
                    Klub padel premium di Jakarta. Main, berkembang, dan
                    terhubung dengan komunitas raketa.
                </p>
            </div>

            <nav aria-label="Tautan footer">
                <p
                    class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#F8FAFC]"
                >
                    Jelajahi
                </p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li v-for="link in explore" :key="link.href">
                        <a
                            :href="link.href"
                            class="transition-colors hover:text-[#C6FF00]"
                        >
                            {{ link.label }}
                        </a>
                    </li>
                </ul>
            </nav>

            <div>
                <p
                    class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#F8FAFC]"
                >
                    Kunjungi
                </p>
                <p class="mt-4 text-sm leading-relaxed">{{ contact.address }}</p>
                <p class="mt-3 text-sm">Setiap hari · 07.00 – 23.00</p>
                <a
                    :href="contact.whatsapp"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-4 inline-block text-sm font-semibold text-[#C6FF00] hover:underline"
                >
                    WhatsApp admin
                </a>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-6 font-mono text-[10px] uppercase tracking-[0.16em] sm:px-6 lg:px-8"
            >
                <p>© {{ year }} PadelSync. All rights reserved.</p>
                <p>Built for players, by players.</p>
            </div>
        </div>
    </footer>
</template>
