<script setup>
import { computed, ref } from 'vue';
import Avatar from '@/Components/Avatar.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isStaff = computed(() => ['admin', 'front-desk'].includes(user.value.role));
const menuOpen = ref(false);

const icons = {
    dashboard:
        'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
    bookings:
        'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
    courts:
        'M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 01-1.125-1.125v-3.75zM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-8.25zM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-2.25z',
    academy:
        'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5',
    customers:
        'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
    finance:
        'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
    cms:
        'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418',
    settings:
        'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
    wallet:
        'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3',
    trophy:
        'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C6.916 1.892 8.771 1.5 10.5 1.5c1.729 0 3.584.392 5.25 1.221v1.515c.982.143 1.954.317 2.916.52A6.003 6.003 0 0116.27 9.728M18.75 4.236v.264a7.488 7.488 0 01-2.48 5.228M18.75 4.236c.982.143 1.954.317 2.916.52A6.003 6.003 0 0117.02 9.728',
    logout:
        'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9',
};

const adminNavigation = [
    {
        label: 'Ringkasan',
        icon: icons.dashboard,
        href: route('admin.dashboard'),
        active: route().current('admin.dashboard'),
    },
    {
        label: 'Booking & Jadwal',
        icon: icons.bookings,
        href: route('admin.bookings'),
        active: route().current('admin.bookings'),
    },
    {
        label: 'Lapangan & Tarif',
        icon: icons.courts,
        href: route('admin.courts'),
        active: route().current('admin.courts'),
    },
    {
        label: 'Akademi & Event',
        icon: icons.academy,
        href: route('admin.academy'),
        active: route().current('admin.academy'),
    },
    {
        label: 'Pelanggan & Member',
        icon: icons.customers,
        href: route('admin.customers'),
        active: route().current('admin.customers'),
    },
    {
        label: 'Keuangan & Laporan',
        icon: icons.finance,
        href: route('admin.finance'),
        active: route().current('admin.finance'),
    },
    {
        label: 'Konten Website',
        icon: icons.cms,
        href: route('admin.cms'),
        active: route().current('admin.cms'),
    },
    {
        label: 'Pengaturan & Akses',
        icon: icons.settings,
        href: route('admin.settings'),
        active: route().current('admin.settings'),
    },
];

const navigation = computed(() => {
    if (user.value.role === 'front-desk') {
        return adminNavigation.filter((item) => item.label === 'Booking & Jadwal');
    }

    return isStaff.value
        ? adminNavigation
        : [
              {
                  label: 'Ringkasan',
                  icon: icons.dashboard,
                  href: route('dashboard'),
                  active: route().current('dashboard'),
              },
              {
                  label: 'Booking saya',
                  icon: icons.bookings,
                  href: route('bookings.index'),
                  active: route().current('bookings.*'),
              },
              {
                  label: 'Membership & saldo',
                  icon: icons.wallet,
                  href: route('membership.index'),
                  active: route().current('membership.*'),
              },
              {
                  label: 'Match & turnamen',
                  icon: icons.trophy,
                  href: route('matches.index'),
                  active: route().current('matches.*'),
              },
              {
                  label: 'Profil & pengaturan',
                  icon: icons.settings,
                  href: route('profile.edit'),
                  active: route().current('profile.*'),
              },
          ];
});

const today = new Date().toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});
</script>

<template>
    <div class="min-h-screen bg-canvas">
        <div
            v-if="menuOpen"
            class="fixed inset-0 z-30 bg-slate-900/30 backdrop-blur-sm lg:hidden"
            @click="menuOpen = false"
        />

        <aside
            :class="[
                'fixed inset-y-0 left-0 z-40 flex w-[272px] flex-col border-r border-white/10 bg-slate-900 transition-transform duration-300 motion-reduce:transition-none lg:translate-x-0',
                menuOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div class="flex h-[76px] shrink-0 items-center gap-3 px-6">
                <div class="leading-tight">
                    <img
                        src="/images/brand/padelsync-lockup-horizontal-reversed.svg"
                        alt="PadelSync"
                        class="h-8 w-auto"
                    />
                    <p class="mt-0.5 text-[11px] font-medium text-slate-400">
                        {{ isStaff ? 'Konsol klub' : 'Ruang pemain' }}
                    </p>
                </div>
                <button
                    type="button"
                    class="ms-auto rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="Close menu"
                    @click="menuOpen = false"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-4">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">
                    Menu
                </p>
                <Link
                    v-for="item in navigation"
                    :key="item.label"
                    :href="item.href"
                    :method="item.method"
                    :class="[
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400',
                        item.active
                            ? 'bg-brand-500 text-white shadow-md shadow-brand-500/30'
                            : 'text-slate-400 hover:bg-white/5 hover:text-white',
                    ]"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        class="h-5 w-5 shrink-0"
                        aria-hidden="true"
                    >
                        <path
                            :d="item.icon"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                    {{ item.label }}
                </Link>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-white/5 p-3">
                    <Avatar :name="user.name" :src="user.photo_url" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-semibold text-white">
                            {{ user.name }}
                        </p>
                        <p class="truncate text-[11px] text-slate-400">
                            {{ user.email }}
                        </p>
                    </div>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white"
                        aria-label="Log out"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-4 w-4">
                            <path
                                :d="icons.logout"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </Link>
                </div>
            </div>
        </aside>

        <div class="lg:pl-[272px]">
            <header
                class="sticky top-0 z-20 border-b border-slate-100/80 bg-canvas/80 backdrop-blur"
            >
                <div
                    class="mx-auto flex h-[76px] w-full max-w-[1400px] items-center gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8"
                >
                    <button
                        type="button"
                        class="rounded-lg bg-white p-2 text-slate-500 ring-1 ring-slate-200/70 hover:text-brand-600 lg:hidden"
                        aria-label="Open menu"
                        @click="menuOpen = true"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0 flex-1">
                        <slot name="header">
                            <h1 class="text-lg font-bold tracking-tight text-slate-900">
                                Dashboard
                            </h1>
                        </slot>
                    </div>

                    <span
                        class="hidden rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200/70 md:inline-flex"
                    >
                        {{ today }}
                    </span>

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                type="button"
                                class="flex items-center gap-2 rounded-full bg-white p-1.5 pe-2 ring-1 ring-slate-200/70 transition hover:ring-brand-200 sm:pe-3"
                            >
                                <Avatar :name="user.name" :src="user.photo_url" size="sm" />
                                <span
                                    class="hidden max-w-[140px] truncate text-xs font-semibold text-slate-700 md:block"
                                >
                                    {{ user.name }}
                                </span>
                                <svg
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    class="hidden h-4 w-4 text-slate-400 md:block"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Profile
                            </DropdownLink>
                            <DropdownLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <main
                class="mx-auto w-full max-w-[1400px] px-4 py-6 sm:px-6 lg:px-8"
            >
                <slot />
            </main>
        </div>
    </div>
</template>
