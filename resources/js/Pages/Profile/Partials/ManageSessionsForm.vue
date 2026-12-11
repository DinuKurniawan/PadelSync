<script setup>
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    sessions: {
        type: Array,
        default: () => [],
    },
});

const otherSessions = computed(
    () => props.sessions.filter((session) => !session.is_current).length,
);

const formatDate = (iso) =>
    new Date(iso).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });

const removeSession = (session) => {
    router.delete(route('profile.sessions.destroy', session.id), {
        preserveScroll: true,
    });
};

const removeOtherSessions = () => {
    router.delete(route('profile.sessions.destroy-others'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="space-y-4">
        <ul class="divide-y divide-slate-100">
            <li
                v-for="session in sessions"
                :key="session.id"
                class="flex items-start gap-3 py-3 first:pt-0 last:pb-0"
            >
                <span
                    class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        class="h-5 w-5"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"
                        />
                    </svg>
                </span>

                <div class="min-w-0 flex-1">
                    <p class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-slate-800">
                        {{ session.device }}
                        <span
                            v-if="session.is_current"
                            class="rounded-full bg-accent-50 px-2 py-0.5 text-[10px] font-bold text-accent-700 ring-1 ring-accent-200"
                        >
                            Perangkat ini
                        </span>
                    </p>
                    <p class="mt-0.5 text-[11px] text-slate-500">
                        {{ session.ip_address || 'IP tidak diketahui' }} ·
                        {{ formatDate(session.last_active) }}
                    </p>
                </div>

                <button
                    v-if="!session.is_current"
                    type="button"
                    class="shrink-0 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-red-600 ring-1 ring-red-200 transition hover:bg-red-50"
                    @click="removeSession(session)"
                >
                    Keluarkan
                </button>
            </li>
        </ul>

        <p v-if="sessions.length === 0" class="text-xs text-slate-500">
            Belum ada sesi aktif yang tercatat.
        </p>

        <button
            v-if="otherSessions > 0"
            type="button"
            class="w-full rounded-xl bg-white px-4 py-2 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50"
            @click="removeOtherSessions"
        >
            Keluarkan semua perangkat lain
        </button>

        <p class="text-[11px] leading-relaxed text-slate-500">
            Jika ada perangkat yang tidak Anda kenali, keluarkan lalu segera
            ubah kata sandi Anda.
        </p>
    </div>
</template>
