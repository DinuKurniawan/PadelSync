<script setup>
import { computed, ref } from 'vue';
import Avatar from '@/Components/Avatar.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => user.value.role === 'admin');
const menuOpen = ref(false);

const icons = {
    dashboard:
        'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
    settings:
        'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
    profile:
        'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
    logout:
        'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9',
};

const navigation = computed(() =>
    isAdmin.value
        ? [
              {
                  label: 'Ringkasan',
                  icon: icons.dashboard,
                  href: route('admin.dashboard'),
                  active: route().current('admin.dashboard'),
              },
              {
                  label: 'Pengaturan',
                  icon: icons.settings,
                  href: route('profile.edit'),
                  active: route().current('profile.*'),
              },
          ]
        : [
              {
                  label: 'Ringkasan',
                  icon: icons.dashboard,
                  href: route('dashboard'),
                  active: route().current('dashboard'),
              },
              {
                  label: 'Profile',
                  icon: icons.profile,
                  href: route('profile.edit'),
                  active: route().current('profile.*'),
              },
          ],
);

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
                'fixed inset-y-0 left-0 z-40 flex w-[272px] flex-col border-r border-slate-100 bg-white transition-transform duration-300 motion-reduce:transition-none lg:translate-x-0',
                menuOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div class="flex h-[76px] shrink-0 items-center gap-3 px-6">
                <span
                    class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-base font-extrabold text-white shadow-lg shadow-brand-500/25"
                >
                    P
                </span>
                <div class="leading-tight">
                    <p class="text-[15px] font-extrabold tracking-tight text-slate-900">
                        PadelSync
                    </p>
                    <p class="text-[11px] font-medium text-slate-400">
                        {{ isAdmin ? 'Konsol klub' : 'Ruang pemain' }}
                    </p>
                </div>
                <button
                    type="button"
                    class="ms-auto rounded-lg p-1.5 text-slate-400 hover:bg-slate-50 lg:hidden"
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
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-300',
                        item.active
                            ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-md shadow-brand-500/30'
                            : 'text-slate-500 hover:bg-brand-50/70 hover:text-brand-700',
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

            <div class="border-t border-slate-100 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-canvas p-3">
                    <Avatar :name="user.name" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-semibold text-slate-900">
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
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white hover:text-brand-600"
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
                                <Avatar :name="user.name" size="sm" />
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
