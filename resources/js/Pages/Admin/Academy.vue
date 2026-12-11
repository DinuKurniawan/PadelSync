<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import Panel from '@/Components/Panel.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, reactive, ref, watch } from 'vue';

const props = defineProps({
    coaches: { type: Array, required: true },
    sessions: { type: Array, required: true },
    tournaments: { type: Array, required: true },
    players: { type: Array, required: true },
});

const tabs = [
    { key: 'coaches', label: 'Pelatih' },
    { key: 'sessions', label: 'Kelas & Open Play' },
    { key: 'tournaments', label: 'Turnamen' },
];

const activeTab = ref('coaches');

const pad = (value) => String(value).padStart(2, '0');

const toInputValue = (value) => {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
};

const toIso = (value) => (value ? new Date(value).toISOString() : null);

const formatDateTime = (value) =>
    value
        ? new Date(value).toLocaleString('id-ID', {
              day: 'numeric',
              month: 'short',
              year: 'numeric',
              hour: '2-digit',
              minute: '2-digit',
          })
        : '—';

const rupiah = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const typeMeta = {
    class: { label: 'Kelas', badge: 'bg-brand-50 text-brand-600' },
    americano: { label: 'Americano', badge: 'bg-status-booked text-status-booked-ink' },
    mexicano: { label: 'Mexicano', badge: 'bg-status-pending text-status-pending-ink' },
};

const levelMeta = {
    beginner: { label: 'Pemula', badge: 'bg-accent-100 text-accent-600' },
    intermediate: { label: 'Menengah', badge: 'bg-status-booked text-status-booked-ink' },
    advanced: { label: 'Mahir', badge: 'bg-status-pending text-status-pending-ink' },
    open: { label: 'Terbuka', badge: 'bg-brand-50 text-brand-600' },
};

const sessionStatusMeta = {
    scheduled: { label: 'Terjadwal', badge: 'bg-status-available text-status-available-ink' },
    completed: { label: 'Selesai', badge: 'bg-status-maintenance text-status-maintenance-ink' },
    cancelled: { label: 'Dibatalkan', badge: 'bg-rose-50 text-rose-600' },
};

const tournamentStatusMeta = {
    draft: { label: 'Draf', badge: 'bg-status-maintenance text-status-maintenance-ink' },
    open: { label: 'Pendaftaran', badge: 'bg-status-available text-status-available-ink' },
    ongoing: { label: 'Berjalan', badge: 'bg-status-pending text-status-pending-ink' },
    completed: { label: 'Selesai', badge: 'bg-brand-50 text-brand-600' },
};

const registrationStatusMeta = {
    pending: { label: 'Menunggu', badge: 'bg-status-pending text-status-pending-ink' },
    confirmed: { label: 'Terkonfirmasi', badge: 'bg-status-available text-status-available-ink' },
    waitlisted: { label: 'Cadangan', badge: 'bg-status-booked text-status-booked-ink' },
    cancelled: { label: 'Dibatalkan', badge: 'bg-status-maintenance text-status-maintenance-ink' },
};

const summary = computed(() => [
    { label: 'Pelatih aktif', value: `${props.coaches.filter((coach) => coach.is_active).length} pelatih` },
    {
        label: 'Sesi mendatang',
        value: `${props.sessions.filter((session) => session.status === 'scheduled' && new Date(session.starts_at) >= new Date()).length} sesi`,
    },
    {
        label: 'Turnamen aktif',
        value: `${props.tournaments.filter((tournament) => ['open', 'ongoing'].includes(tournament.status)).length} turnamen`,
    },
]);

/* Coaches */
const coachModal = ref(false);
const editingCoach = ref(null);
const coachForm = useForm({
    name: '',
    email: '',
    phone: '',
    specialty: '',
    rate_per_session: 150000,
    is_active: true,
});

const openCoachModal = (coach = null) => {
    editingCoach.value = coach;
    coachForm.clearErrors();

    if (coach) {
        coachForm.name = coach.name;
        coachForm.email = coach.email ?? '';
        coachForm.phone = coach.phone ?? '';
        coachForm.specialty = coach.specialty ?? '';
        coachForm.rate_per_session = coach.rate_per_session;
        coachForm.is_active = coach.is_active;
    } else {
        coachForm.reset();
    }

    coachModal.value = true;
};

const saveCoach = () => {
    const options = {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            coachModal.value = false;
        },
    };

    if (editingCoach.value) {
        coachForm.patch(route('admin.coaches.update', editingCoach.value.id), options);
    } else {
        coachForm.post(route('admin.coaches.store'), options);
    }
};

const destroyCoach = (coach) => {
    if (confirm(`Hapus pelatih ${coach.name}? Jadwal sesi tetap tersimpan tanpa pelatih.`)) {
        router.delete(route('admin.coaches.destroy', coach.id), { preserveScroll: true });
    }
};

/* Sessions */
const sessionModal = ref(false);
const editingSession = ref(null);
const sessionForm = useForm({
    title: '',
    type: 'class',
    coach_id: '',
    starts_at: '',
    ends_at: '',
    max_participants: 8,
    price: 150000,
    status: 'scheduled',
});

sessionForm.transform((data) => ({
    ...data,
    starts_at: toIso(data.starts_at),
    ends_at: toIso(data.ends_at),
}));

const openSessionModal = (session = null) => {
    editingSession.value = session;
    sessionForm.clearErrors();

    if (session) {
        sessionForm.title = session.title;
        sessionForm.type = session.type;
        sessionForm.coach_id = session.coach?.id ?? '';
        sessionForm.starts_at = toInputValue(session.starts_at);
        sessionForm.ends_at = toInputValue(session.ends_at);
        sessionForm.max_participants = session.max_participants;
        sessionForm.price = session.price;
        sessionForm.status = session.status;
    } else {
        sessionForm.reset();
    }

    sessionModal.value = true;
};

const saveSession = () => {
    const options = {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            sessionModal.value = false;
        },
    };

    if (editingSession.value) {
        sessionForm.patch(route('admin.sessions.update', editingSession.value.id), options);
    } else {
        sessionForm.post(route('admin.sessions.store'), options);
    }
};

const destroySession = (session) => {
    if (confirm(`Hapus sesi ${session.title}? Pendaftaran pemain ikut terhapus.`)) {
        router.delete(route('admin.sessions.destroy', session.id), { preserveScroll: true });
    }
};

/* Session players */
const detailId = ref(null);
const detailSession = computed(() => props.sessions.find((session) => session.id === detailId.value));
const playerForm = useForm({ user_id: '' });

const openDetail = (session) => {
    detailId.value = session.id;
    playerForm.reset();
    playerForm.clearErrors();
};

const availablePlayers = computed(() => {
    if (!detailSession.value) {
        return [];
    }

    const enrolled = detailSession.value.players.map((player) => player.id);

    return props.players.filter((player) => !enrolled.includes(player.id));
});

const addPlayer = () => {
    playerForm.post(route('admin.sessions.players.store', detailId.value), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => playerForm.reset(),
    });
};

const removePlayer = (player) => {
    router.delete(route('admin.sessions.players.destroy', [detailId.value, player.id]), {
        preserveScroll: true,
        preserveState: true,
    });
};

/* Tournaments */
const tournamentModal = ref(false);
const editingTournament = ref(null);
const tournamentForm = useForm({
    name: '',
    level: 'open',
    starts_at: '',
    entry_fee: 100000,
    max_participants: 16,
    status: 'open',
});

tournamentForm.transform((data) => ({
    ...data,
    starts_at: toIso(data.starts_at),
}));

const openTournamentModal = (tournament = null) => {
    editingTournament.value = tournament;
    tournamentForm.clearErrors();

    if (tournament) {
        tournamentForm.name = tournament.name;
        tournamentForm.level = tournament.level;
        tournamentForm.starts_at = toInputValue(tournament.starts_at);
        tournamentForm.entry_fee = tournament.entry_fee;
        tournamentForm.max_participants = tournament.max_participants;
        tournamentForm.status = tournament.status;
    } else {
        tournamentForm.reset();
    }

    tournamentModal.value = true;
};

const saveTournament = () => {
    const options = {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            tournamentModal.value = false;
        },
    };

    if (editingTournament.value) {
        tournamentForm.patch(route('admin.tournaments.update', editingTournament.value.id), options);
    } else {
        tournamentForm.post(route('admin.tournaments.store'), options);
    }
};

const destroyTournament = (tournament) => {
    if (confirm(`Hapus turnamen ${tournament.name}? Pendaftaran dan bagan ikut terhapus.`)) {
        router.delete(route('admin.tournaments.destroy', tournament.id), { preserveScroll: true });
    }
};

/* Tournament management */
const manageId = ref(null);
const manageTournament = computed(() => props.tournaments.find((tournament) => tournament.id === manageId.value));
const registrationForm = useForm({ user_id: '' });
const actionError = ref('');

const openManage = (tournament) => {
    manageId.value = tournament.id;
    registrationForm.reset();
    registrationForm.clearErrors();
    actionError.value = '';
};

const unregisteredPlayers = computed(() => {
    if (!manageTournament.value) {
        return [];
    }

    const registered = manageTournament.value.registrations.map((registration) => registration.user.id);

    return props.players.filter((player) => !registered.includes(player.id));
});

const confirmedCount = computed(
    () => manageTournament.value?.registrations.filter((registration) => registration.status === 'confirmed').length ?? 0,
);

const addRegistration = () => {
    actionError.value = '';
    registrationForm.post(route('admin.tournaments.registrations.store', manageId.value), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => registrationForm.reset(),
        onError: (errors) => {
            actionError.value = Object.values(errors)[0] ?? '';
        },
    });
};

const updateRegistration = (registration, status) => {
    actionError.value = '';
    router.patch(
        route('admin.tournaments.registrations.update', [manageId.value, registration.id]),
        { status },
        {
            preserveScroll: true,
            preserveState: true,
            onError: (errors) => {
                actionError.value = Object.values(errors)[0] ?? '';
            },
        },
    );
};

const removeRegistration = (registration) => {
    if (confirm(`Hapus pendaftaran ${registration.user.name}?`)) {
        router.delete(route('admin.tournaments.registrations.destroy', [manageId.value, registration.id]), {
            preserveScroll: true,
            preserveState: true,
        });
    }
};

const createBracket = () => {
    if (!confirm('Buat ulang bagan dari pemain terkonfirmasi? Skor yang ada akan hilang.')) {
        return;
    }

    actionError.value = '';
    router.post(route('admin.tournaments.bracket', manageId.value), {}, {
        preserveScroll: true,
        preserveState: true,
        onError: (errors) => {
            actionError.value = Object.values(errors)[0] ?? '';
        },
    });
};

const rounds = computed(() => manageTournament.value?.bracket ?? []);
const champion = computed(() => {
    const finalRound = rounds.value.at(-1);

    return finalRound?.matches?.[0]?.winner_name ?? null;
});

const scoreDrafts = reactive({});
const scoreKey = (round, index) => `${round}-${index}`;

watch(
    manageTournament,
    (tournament) => {
        Object.keys(scoreDrafts).forEach((key) => delete scoreDrafts[key]);

        (tournament?.bracket ?? []).forEach((round) => {
            round.matches.forEach((match, index) => {
                scoreDrafts[scoreKey(round.round, index)] = {
                    one: match.score_one ?? '',
                    two: match.score_two ?? '',
                };
            });
        });
    },
    { immediate: true },
);

const saveScore = (round, index) => {
    const draft = scoreDrafts[scoreKey(round, index)];

    if (draft.one === '' || draft.two === '') {
        actionError.value = 'Isi kedua skor sebelum menyimpan.';
        return;
    }

    if (Number(draft.one) === Number(draft.two)) {
        actionError.value = 'Skor padel tidak boleh imbang.';
        return;
    }

    actionError.value = '';
    router.patch(
        route('admin.tournaments.scores', manageId.value),
        { round, match: index, score_one: Number(draft.one), score_two: Number(draft.two) },
        {
            preserveScroll: true,
            preserveState: true,
            onError: (errors) => {
                actionError.value = Object.values(errors)[0] ?? '';
            },
        },
    );
};
</script>

<template>
    <Head title="Akademi & event" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Akademi & event
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    Pelatih, kelas komunitas, dan turnamen
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div class="grid gap-4 sm:grid-cols-3">
                <div
                    v-for="item in summary"
                    :key="item.label"
                    class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
                >
                    <p class="text-xs font-medium text-slate-500">{{ item.label }}</p>
                    <p class="mt-1 text-xl font-bold tracking-tight text-slate-900">
                        {{ item.value }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex gap-1 rounded-xl bg-white p-1 shadow-card ring-1 ring-slate-900/5">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        :class="[
                            'rounded-lg px-3 py-2 text-xs font-bold transition',
                            activeTab === tab.key
                                ? 'bg-brand-500 text-white shadow-md shadow-brand-500/25'
                                : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                        ]"
                        @click="activeTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </div>

                <button
                    v-if="activeTab === 'coaches'"
                    type="button"
                    class="rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600"
                    @click="openCoachModal()"
                >
                    Tambah pelatih
                </button>
                <button
                    v-else-if="activeTab === 'sessions'"
                    type="button"
                    class="rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600"
                    @click="openSessionModal()"
                >
                    Jadwalkan sesi
                </button>
                <button
                    v-else
                    type="button"
                    class="rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-brand-500/25 transition hover:bg-brand-600"
                    @click="openTournamentModal()"
                >
                    Buat turnamen
                </button>
            </div>

            <Panel v-if="activeTab === 'coaches'" title="Manajemen pelatih" subtitle="Tarif per sesi dan jadwal mengajar">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="pb-2 pe-3">Pelatih</th>
                                <th class="pb-2 pe-3">Kontak</th>
                                <th class="pb-2 pe-3">Spesialisasi</th>
                                <th class="pb-2 pe-3">Tarif / sesi</th>
                                <th class="pb-2 pe-3">Jadwal</th>
                                <th class="pb-2 pe-3">Status</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="coach in coaches" :key="coach.id">
                                <td class="py-3 pe-3 font-semibold text-slate-800">{{ coach.name }}</td>
                                <td class="py-3 pe-3 text-slate-500">
                                    <p>{{ coach.email || '—' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ coach.phone || '—' }}</p>
                                </td>
                                <td class="py-3 pe-3 text-slate-500">{{ coach.specialty || '—' }}</td>
                                <td class="py-3 pe-3 font-semibold text-slate-800">{{ rupiah(coach.rate_per_session) }}</td>
                                <td class="py-3 pe-3 text-slate-500">
                                    {{ coach.upcoming_sessions_count }} mendatang
                                    <span class="text-slate-400">· {{ coach.sessions_count }} total</span>
                                </td>
                                <td class="py-3 pe-3">
                                    <span
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            coach.is_active
                                                ? 'bg-status-available text-status-available-ink'
                                                : 'bg-status-maintenance text-status-maintenance-ink',
                                        ]"
                                    >
                                        {{ coach.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-900" @click="openCoachModal(coach)">
                                        Edit
                                    </button>
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-400 hover:bg-rose-50 hover:text-rose-600" @click="destroyCoach(coach)">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!coaches.length">
                                <td colspan="7" class="py-10 text-center text-slate-400">Belum ada pelatih.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>

            <Panel v-else-if="activeTab === 'sessions'" title="Kelas & open play" subtitle="Kelas, Americano, Mexicano, kuota, dan peserta">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="pb-2 pe-3">Sesi</th>
                                <th class="pb-2 pe-3">Pelatih</th>
                                <th class="pb-2 pe-3">Jadwal</th>
                                <th class="pb-2 pe-3">Kuota</th>
                                <th class="pb-2 pe-3">Harga</th>
                                <th class="pb-2 pe-3">Status</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="session in sessions" :key="session.id">
                                <td class="py-3 pe-3">
                                    <p class="font-semibold text-slate-800">{{ session.title }}</p>
                                    <span :class="['mt-1 inline-block rounded-full px-2 py-0.5 text-[10px] font-bold', typeMeta[session.type].badge]">
                                        {{ typeMeta[session.type].label }}
                                    </span>
                                </td>
                                <td class="py-3 pe-3 text-slate-500">{{ session.coach?.name || '—' }}</td>
                                <td class="py-3 pe-3 text-slate-500">
                                    <p>{{ formatDateTime(session.starts_at) }}</p>
                                    <p v-if="session.ends_at" class="text-[11px] text-slate-400">s.d. {{ formatDateTime(session.ends_at) }}</p>
                                </td>
                                <td class="py-3 pe-3 font-semibold text-slate-800">
                                    {{ session.players.length }} / {{ session.max_participants }}
                                </td>
                                <td class="py-3 pe-3 font-semibold text-slate-800">{{ rupiah(session.price) }}</td>
                                <td class="py-3 pe-3">
                                    <span :class="['rounded-full px-2.5 py-1 text-[10px] font-bold', sessionStatusMeta[session.status].badge]">
                                        {{ sessionStatusMeta[session.status].label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-brand-600 hover:bg-brand-50" @click="openDetail(session)">
                                        Pemain
                                    </button>
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-900" @click="openSessionModal(session)">
                                        Edit
                                    </button>
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-400 hover:bg-rose-50 hover:text-rose-600" @click="destroySession(session)">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!sessions.length">
                                <td colspan="7" class="py-10 text-center text-slate-400">Belum ada sesi.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>

            <Panel v-else title="Turnamen" subtitle="Pendaftaran, kategori level, bagan, dan skor">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                <th class="pb-2 pe-3">Turnamen</th>
                                <th class="pb-2 pe-3">Level</th>
                                <th class="pb-2 pe-3">Mulai</th>
                                <th class="pb-2 pe-3">Peserta</th>
                                <th class="pb-2 pe-3">Biaya</th>
                                <th class="pb-2 pe-3">Status</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="tournament in tournaments" :key="tournament.id">
                                <td class="py-3 pe-3 font-semibold text-slate-800">{{ tournament.name }}</td>
                                <td class="py-3 pe-3">
                                    <span :class="['rounded-full px-2.5 py-1 text-[10px] font-bold', levelMeta[tournament.level].badge]">
                                        {{ levelMeta[tournament.level].label }}
                                    </span>
                                </td>
                                <td class="py-3 pe-3 text-slate-500">{{ formatDateTime(tournament.starts_at) }}</td>
                                <td class="py-3 pe-3 font-semibold text-slate-800">
                                    {{ tournament.registrations.filter((registration) => registration.status === 'confirmed').length }} / {{ tournament.max_participants }}
                                </td>
                                <td class="py-3 pe-3 font-semibold text-slate-800">{{ rupiah(tournament.entry_fee) }}</td>
                                <td class="py-3 pe-3">
                                    <span :class="['rounded-full px-2.5 py-1 text-[10px] font-bold', tournamentStatusMeta[tournament.status].badge]">
                                        {{ tournamentStatusMeta[tournament.status].label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-brand-600 hover:bg-brand-50" @click="openManage(tournament)">
                                        Kelola
                                    </button>
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-900" @click="openTournamentModal(tournament)">
                                        Edit
                                    </button>
                                    <button type="button" class="rounded-lg px-2 py-1 font-semibold text-slate-400 hover:bg-rose-50 hover:text-rose-600" @click="destroyTournament(tournament)">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!tournaments.length">
                                <td colspan="7" class="py-10 text-center text-slate-400">Belum ada turnamen.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Panel>
        </div>

        <!-- Coach form -->
        <Modal :show="coachModal" max-width="lg" @close="coachModal = false">
            <form class="space-y-4 p-6" @submit.prevent="saveCoach">
                <h2 class="text-sm font-bold text-slate-900">{{ editingCoach ? 'Edit pelatih' : 'Tambah pelatih' }}</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <InputLabel value="Nama pelatih" />
                        <input v-model="coachForm.name" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="coachForm.errors.name" />
                    </div>
                    <div>
                        <InputLabel value="Email" />
                        <input v-model="coachForm.email" type="email" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="coachForm.errors.email" />
                    </div>
                    <div>
                        <InputLabel value="Telepon" />
                        <input v-model="coachForm.phone" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="coachForm.errors.phone" />
                    </div>
                    <div>
                        <InputLabel value="Spesialisasi" />
                        <input v-model="coachForm.specialty" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="coachForm.errors.specialty" />
                    </div>
                    <div>
                        <InputLabel value="Tarif per sesi (Rp)" />
                        <input v-model.number="coachForm.rate_per_session" type="number" min="0" step="10000" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="coachForm.errors.rate_per_session" />
                    </div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-600 sm:col-span-2">
                        <input v-model="coachForm.is_active" type="checkbox" class="rounded border-slate-300 text-brand-500 focus:ring-brand-500" />
                        Pelatih aktif dan bisa mengajar
                    </label>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" class="rounded-lg px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100" @click="coachModal = false">Batal</button>
                    <button type="submit" :disabled="coachForm.processing" class="rounded-lg bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-50">
                        Simpan
                    </button>
                </div>
            </form>
        </Modal>

        <!-- Session form -->
        <Modal :show="sessionModal" max-width="lg" @close="sessionModal = false">
            <form class="space-y-4 p-6" @submit.prevent="saveSession">
                <h2 class="text-sm font-bold text-slate-900">{{ editingSession ? 'Edit sesi' : 'Jadwalkan sesi' }}</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <InputLabel value="Nama sesi" />
                        <input v-model="sessionForm.title" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="sessionForm.errors.title" />
                    </div>
                    <div>
                        <InputLabel value="Tipe" />
                        <select v-model="sessionForm.type" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="class">Kelas</option>
                            <option value="americano">Americano</option>
                            <option value="mexicano">Mexicano</option>
                        </select>
                        <InputError :message="sessionForm.errors.type" />
                    </div>
                    <div>
                        <InputLabel value="Pelatih" />
                        <select v-model="sessionForm.coach_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="">Tanpa pelatih</option>
                            <option v-for="coach in coaches" :key="coach.id" :value="coach.id">{{ coach.name }}</option>
                        </select>
                        <InputError :message="sessionForm.errors.coach_id" />
                    </div>
                    <div>
                        <InputLabel value="Mulai" />
                        <input v-model="sessionForm.starts_at" type="datetime-local" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="sessionForm.errors.starts_at" />
                    </div>
                    <div>
                        <InputLabel value="Selesai" />
                        <input v-model="sessionForm.ends_at" type="datetime-local" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="sessionForm.errors.ends_at" />
                    </div>
                    <div>
                        <InputLabel value="Kuota peserta" />
                        <input v-model.number="sessionForm.max_participants" type="number" min="2" max="64" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="sessionForm.errors.max_participants" />
                    </div>
                    <div>
                        <InputLabel value="Harga (Rp)" />
                        <input v-model.number="sessionForm.price" type="number" min="0" step="10000" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="sessionForm.errors.price" />
                    </div>
                    <div>
                        <InputLabel value="Status" />
                        <select v-model="sessionForm.status" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="scheduled">Terjadwal</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                        <InputError :message="sessionForm.errors.status" />
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" class="rounded-lg px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100" @click="sessionModal = false">Batal</button>
                    <button type="submit" :disabled="sessionForm.processing" class="rounded-lg bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-50">
                        Simpan
                    </button>
                </div>
            </form>
        </Modal>

        <!-- Session detail -->
        <Modal :show="Boolean(detailSession)" max-width="xl" @close="detailId = null">
            <div v-if="detailSession" class="space-y-4 p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ detailSession.title }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ formatDateTime(detailSession.starts_at) }} · {{ detailSession.players.length }} / {{ detailSession.max_participants }} pemain
                        </p>
                    </div>
                    <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup" @click="detailId = null">
                        ✕
                    </button>
                </div>

                <form v-if="detailSession.status === 'scheduled'" class="flex items-end gap-2" @submit.prevent="addPlayer">
                    <div class="flex-1">
                        <InputLabel value="Tambah pemain" />
                        <select v-model="playerForm.user_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="">Pilih pelanggan</option>
                            <option v-for="player in availablePlayers" :key="player.id" :value="player.id">
                                {{ player.name }} · {{ player.email }}
                            </option>
                        </select>
                        <InputError :message="playerForm.errors.user_id" />
                    </div>
                    <button type="submit" :disabled="playerForm.processing" class="rounded-lg bg-brand-500 px-3 py-2.5 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-50">
                        Daftarkan
                    </button>
                </form>

                <ul class="divide-y divide-slate-100 rounded-xl border border-slate-100">
                    <li v-for="player in detailSession.players" :key="player.id" class="flex items-center justify-between gap-3 px-4 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ player.name }}</p>
                            <p class="truncate text-[11px] text-slate-400">{{ player.email }}</p>
                        </div>
                        <button type="button" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600" @click="removePlayer(player)">
                            Keluarkan
                        </button>
                    </li>
                    <li v-if="!detailSession.players.length" class="px-4 py-8 text-center text-xs text-slate-400">
                        Belum ada pemain terdaftar.
                    </li>
                </ul>
            </div>
        </Modal>

        <!-- Tournament form -->
        <Modal :show="tournamentModal" max-width="lg" @close="tournamentModal = false">
            <form class="space-y-4 p-6" @submit.prevent="saveTournament">
                <h2 class="text-sm font-bold text-slate-900">{{ editingTournament ? 'Edit turnamen' : 'Buat turnamen' }}</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <InputLabel value="Nama turnamen" />
                        <input v-model="tournamentForm.name" type="text" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="tournamentForm.errors.name" />
                    </div>
                    <div>
                        <InputLabel value="Kategori level" />
                        <select v-model="tournamentForm.level" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="beginner">Pemula</option>
                            <option value="intermediate">Menengah</option>
                            <option value="advanced">Mahir</option>
                            <option value="open">Terbuka</option>
                        </select>
                        <InputError :message="tournamentForm.errors.level" />
                    </div>
                    <div>
                        <InputLabel value="Mulai" />
                        <input v-model="tournamentForm.starts_at" type="datetime-local" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="tournamentForm.errors.starts_at" />
                    </div>
                    <div>
                        <InputLabel value="Biaya masuk (Rp)" />
                        <input v-model.number="tournamentForm.entry_fee" type="number" min="0" step="10000" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="tournamentForm.errors.entry_fee" />
                    </div>
                    <div>
                        <InputLabel value="Kuota peserta" />
                        <input v-model.number="tournamentForm.max_participants" type="number" min="2" max="128" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500" />
                        <InputError :message="tournamentForm.errors.max_participants" />
                    </div>
                    <div>
                        <InputLabel value="Status" />
                        <select v-model="tournamentForm.status" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="draft">Draf</option>
                            <option value="open">Pendaftaran</option>
                            <option value="ongoing">Berjalan</option>
                            <option value="completed">Selesai</option>
                        </select>
                        <InputError :message="tournamentForm.errors.status" />
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" class="rounded-lg px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100" @click="tournamentModal = false">Batal</button>
                    <button type="submit" :disabled="tournamentForm.processing" class="rounded-lg bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-50">
                        Simpan
                    </button>
                </div>
            </form>
        </Modal>

        <!-- Tournament management -->
        <Modal :show="Boolean(manageTournament)" max-width="2xl" @close="manageId = null">
            <div v-if="manageTournament" class="space-y-5 p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ manageTournament.name }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ levelMeta[manageTournament.level].label }} · {{ formatDateTime(manageTournament.starts_at) }} ·
                            {{ confirmedCount }} / {{ manageTournament.max_participants }} terkonfirmasi
                        </p>
                    </div>
                    <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup" @click="manageId = null">
                        ✕
                    </button>
                </div>

                <p v-if="actionError" class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600">
                    {{ actionError }}
                </p>

                <section class="space-y-2">
                    <h3 class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Pendaftaran</h3>

                    <form class="flex items-end gap-2" @submit.prevent="addRegistration">
                        <div class="flex-1">
                            <InputLabel value="Daftarkan pemain" />
                            <select v-model="registrationForm.user_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                                <option value="">Pilih pelanggan</option>
                                <option v-for="player in unregisteredPlayers" :key="player.id" :value="player.id">
                                    {{ player.name }} · {{ player.email }}
                                </option>
                            </select>
                            <InputError :message="registrationForm.errors.user_id" />
                        </div>
                        <button type="submit" :disabled="registrationForm.processing" class="rounded-lg bg-brand-500 px-3 py-2.5 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-50">
                            Daftarkan
                        </button>
                    </form>

                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="w-full min-w-[520px] text-left text-xs">
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="registration in manageTournament.registrations" :key="registration.id">
                                    <td class="px-3 py-2">
                                        <p class="font-semibold text-slate-800">{{ registration.user.name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ registration.user.email }}</p>
                                    </td>
                                    <td class="px-3 py-2">
                                        <select
                                            :value="registration.status"
                                            class="rounded-lg border-slate-300 text-[11px] focus:border-brand-500 focus:ring-brand-500"
                                            @change="updateRegistration(registration, $event.target.value)"
                                        >
                                            <option value="pending">Menunggu</option>
                                            <option value="confirmed">Terkonfirmasi</option>
                                            <option value="waitlisted">Cadangan</option>
                                            <option value="cancelled">Dibatalkan</option>
                                        </select>
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <span :class="['rounded-full px-2 py-0.5 text-[10px] font-bold', registrationStatusMeta[registration.status].badge]">
                                            {{ registrationStatusMeta[registration.status].label }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <button type="button" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600" @click="removeRegistration(registration)">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="!manageTournament.registrations.length">
                                    <td colspan="4" class="px-3 py-6 text-center text-slate-400">Belum ada pendaftar.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Bagan & skor</h3>
                        <button
                            type="button"
                            class="rounded-lg bg-slate-900 px-3 py-2 text-[11px] font-bold text-white hover:bg-slate-700 disabled:opacity-40"
                            :disabled="manageTournament.status === 'completed'"
                            @click="createBracket"
                        >
                            {{ rounds.length ? 'Acak ulang bagan' : 'Buat bagan' }}
                        </button>
                    </div>

                    <p v-if="champion" class="rounded-xl bg-accent-50 px-3 py-2 text-xs font-bold text-accent-700">
                        Juara: {{ champion }}
                    </p>

                    <div v-if="rounds.length" class="flex gap-3 overflow-x-auto pb-2">
                        <div v-for="round in rounds" :key="round.round" class="w-56 shrink-0 space-y-2">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Babak {{ round.round }}
                                <span v-if="round.round === rounds.length">· Final</span>
                            </p>

                            <div
                                v-for="(match, index) in round.matches"
                                :key="scoreKey(round.round, index)"
                                class="space-y-2 rounded-xl border border-slate-100 bg-slate-50/60 p-2.5"
                            >
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span :class="match.winner === match.player_one ? 'font-bold text-slate-900' : 'text-slate-500'">
                                        {{ match.player_one_name || '—' }}
                                    </span>
                                    <input
                                        v-if="match.player_one && match.player_two"
                                        v-model="scoreDrafts[scoreKey(round.round, index)].one"
                                        type="number"
                                        min="0"
                                        max="99"
                                        class="w-12 rounded border-slate-300 px-1 py-0.5 text-center text-[11px] focus:border-brand-500 focus:ring-brand-500"
                                    />
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span :class="match.winner === match.player_two ? 'font-bold text-slate-900' : 'text-slate-500'">
                                        {{ match.player_two_name || 'Menunggu' }}
                                    </span>
                                    <input
                                        v-if="match.player_one && match.player_two"
                                        v-model="scoreDrafts[scoreKey(round.round, index)].two"
                                        type="number"
                                        min="0"
                                        max="99"
                                        class="w-12 rounded border-slate-300 px-1 py-0.5 text-center text-[11px] focus:border-brand-500 focus:ring-brand-500"
                                    />
                                </div>

                                <div class="flex items-center justify-between gap-1">
                                    <span v-if="match.winner && !match.score_one" class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-600">
                                        Bye
                                    </span>
                                    <span v-else-if="match.winner" class="text-[10px] font-semibold text-accent-600">
                                        ✓ {{ match.winner_name }}
                                    </span>
                                    <span v-else class="text-[10px] text-slate-400">Belum dimainkan</span>

                                    <button
                                        v-if="match.player_one && match.player_two"
                                        type="button"
                                        class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-slate-600 ring-1 ring-slate-200 hover:text-brand-600"
                                        @click="saveScore(round.round, index)"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p v-else class="rounded-xl border border-dashed border-slate-200 px-3 py-8 text-center text-xs text-slate-400">
                        Bagan dibuat dari pemain berstatus terkonfirmasi.
                    </p>
                </section>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
