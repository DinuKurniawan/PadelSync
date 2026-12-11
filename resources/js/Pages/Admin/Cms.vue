<script setup>
import Panel from '@/Components/Panel.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    defaultBanner,
    defaultFacilities,
    defaultFaqs,
    defaultHero,
    defaultRules,
} from '@/data/site-content';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';

const props = defineProps({
    content: { type: Object, default: () => ({}) },
});

const stored = (key) => props.content?.[key] ?? {};

const form = reactive({
    hero: { ...defaultHero, ...stored('hero') },
    banner: { ...defaultBanner, ...stored('banner') },
    facilities: {
        items: defaultFacilities.map((facility) => ({
            ...facility,
            ...(stored('facilities').items ?? []).find(
                (item) => item.code === facility.code,
            ),
        })),
    },
    rules: {
        items: (stored('rules').items ?? defaultRules).map((item) => ({
            ...item,
        })),
    },
    faqs: {
        items: (stored('faqs').items ?? defaultFaqs).map((item) => ({
            ...item,
        })),
    },
});

const initial = JSON.parse(JSON.stringify(form));

const tabs = [
    {
        key: 'hero',
        label: 'Hero',
        hint: 'Judul, deskripsi, dan gambar utama beranda.',
        preview: '/',
    },
    {
        key: 'banner',
        label: 'Banner promo',
        hint: 'Pengumuman berjalan di atas hero beranda.',
        preview: '/',
    },
    {
        key: 'facilities',
        label: 'Fasilitas',
        hint: 'Nama, tagline, dan deskripsi enam fasilitas klub.',
        preview: '/fasilitas',
    },
    {
        key: 'rules',
        label: 'Aturan lapangan',
        hint: 'Peraturan rumah yang tampil di halaman fasilitas dan tentang.',
        preview: '/tentang',
    },
    {
        key: 'faqs',
        label: 'FAQ',
        hint: 'Pertanyaan umum, dikelompokkan per topik.',
        preview: '/tentang',
    },
];

const activeTab = ref('hero');
const active = computed(
    () => tabs.find((tab) => tab.key === activeTab.value) ?? tabs[0],
);

const page = usePage();
const flash = computed(() => page.props.flash?.success);
const errors = computed(() => page.props.errors ?? {});

const saving = ref(false);

const isDirty = computed(
    () =>
        JSON.stringify(form[activeTab.value]) !==
        JSON.stringify(initial[activeTab.value]),
);

const save = () => {
    router.put(
        route('admin.cms.update', activeTab.value),
        form[activeTab.value],
        {
            preserveScroll: true,
            onStart: () => (saving.value = true),
            onFinish: () => (saving.value = false),
        },
    );
};

const sectionErrors = computed(() =>
    Object.entries(errors.value)
        .filter(([key]) => key !== 'message')
        .map(([, message]) => message),
);

const inputClass =
    'mt-1 w-full rounded-xl border-slate-200 bg-white text-sm text-slate-800 shadow-sm focus:border-brand-500 focus:ring-brand-500';

const addRule = () => {
    if (form.rules.items.length < 20) {
        form.rules.items.push({ title: '', tag: '', detail: '' });
    }
};

const addFaq = () => {
    if (form.faqs.items.length < 60) {
        form.faqs.items.push({ topic: '', question: '', answer: '' });
    }
};
</script>

<template>
    <Head title="Konten Website" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-slate-900">
                    Konten Website
                </h1>
                <p class="hidden text-xs text-slate-500 sm:block">
                    CMS halaman publik · perubahan langsung tampil di situs
                </p>
            </div>
        </template>

        <div class="space-y-5">
            <div
                v-if="flash"
                class="flex items-center gap-2 rounded-xl bg-accent-50 px-4 py-2.5 text-xs font-semibold text-accent-700 ring-1 ring-accent-200"
                role="status"
            >
                {{ flash }}
            </div>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
                <nav
                    class="flex gap-1.5 overflow-x-auto pb-1 lg:w-56 lg:shrink-0 lg:flex-col lg:overflow-visible lg:pb-0"
                    aria-label="Bagian konten"
                >
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        :class="[
                            'shrink-0 rounded-xl px-3 py-2.5 text-left transition lg:w-full',
                            activeTab === tab.key
                                ? 'bg-white text-slate-900 shadow-card ring-1 ring-slate-900/5'
                                : 'text-slate-500 hover:bg-white/60 hover:text-brand-600',
                        ]"
                        :aria-current="
                            activeTab === tab.key ? 'page' : undefined
                        "
                        @click="activeTab = tab.key"
                    >
                        <span class="block text-xs font-bold">
                            {{ tab.label }}
                        </span>
                        <span
                            class="mt-0.5 hidden text-[10px] leading-snug text-slate-400 lg:block"
                        >
                            {{ tab.hint }}
                        </span>
                    </button>
                </nav>

                <div class="min-w-0 flex-1">
                    <Panel :title="active.label" :subtitle="active.hint">
                        <template #actions>
                            <div class="flex items-center gap-2">
                                <span
                                    v-if="isDirty"
                                    class="hidden rounded-full bg-status-pending px-2.5 py-1 text-[10px] font-bold text-status-pending-ink sm:inline-flex"
                                >
                                    Belum disimpan
                                </span>
                                <Link
                                    :href="active.preview"
                                    target="_blank"
                                    class="rounded-full bg-white px-3 py-2 text-[11px] font-bold text-slate-600 ring-1 ring-slate-200 transition hover:text-brand-600"
                                >
                                    Lihat halaman
                                </Link>
                                <button
                                    type="button"
                                    :disabled="saving || !isDirty"
                                    class="rounded-full bg-brand-500 px-4 py-2 text-[11px] font-bold text-white transition hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-40"
                                    @click="save"
                                >
                                    {{ saving ? 'Menyimpan…' : 'Simpan' }}
                                </button>
                            </div>
                        </template>

                        <div
                            v-if="sectionErrors.length"
                            class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 ring-1 ring-rose-200"
                            role="alert"
                        >
                            <p v-for="error in sectionErrors" :key="error">
                                {{ error }}
                            </p>
                        </div>

                        <!-- Hero -->
                        <div
                            v-show="activeTab === 'hero'"
                            class="grid gap-4 sm:grid-cols-2"
                        >
                            <div class="sm:col-span-2">
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-eyebrow"
                                >
                                    Label kecil di atas judul
                                </label>
                                <input
                                    id="hero-eyebrow"
                                    v-model="form.hero.eyebrow"
                                    type="text"
                                    maxlength="60"
                                    :class="inputClass"
                                />
                            </div>

                            <div>
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-line1"
                                >
                                    Judul baris 1
                                </label>
                                <input
                                    id="hero-line1"
                                    v-model="form.hero.line1"
                                    type="text"
                                    maxlength="40"
                                    :class="inputClass"
                                />
                            </div>

                            <div>
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-line2"
                                >
                                    Judul baris 2
                                </label>
                                <input
                                    id="hero-line2"
                                    v-model="form.hero.line2"
                                    type="text"
                                    maxlength="40"
                                    :class="inputClass"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-line3"
                                >
                                    Judul baris 3 · disorot warna aksen
                                </label>
                                <input
                                    id="hero-line3"
                                    v-model="form.hero.line3"
                                    type="text"
                                    maxlength="40"
                                    :class="inputClass"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-description"
                                >
                                    Deskripsi singkat
                                </label>
                                <textarea
                                    id="hero-description"
                                    v-model="form.hero.description"
                                    rows="3"
                                    maxlength="400"
                                    :class="inputClass"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="hero-image"
                                >
                                    URL gambar latar hero
                                </label>
                                <input
                                    id="hero-image"
                                    v-model="form.hero.image"
                                    type="text"
                                    maxlength="2048"
                                    :class="inputClass"
                                />
                                <div
                                    class="mt-2 overflow-hidden rounded-xl bg-slate-900"
                                >
                                    <img
                                        v-if="form.hero.image"
                                        :src="form.hero.image"
                                        alt="Pratinjau gambar hero"
                                        class="h-36 w-full object-cover"
                                        loading="lazy"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Banner -->
                        <div
                            v-show="activeTab === 'banner'"
                            class="space-y-4"
                        >
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-xl bg-slate-50 p-4 ring-1 ring-inset ring-slate-900/5"
                            >
                                <input
                                    v-model="form.banner.enabled"
                                    type="checkbox"
                                    class="mt-0.5 rounded border-slate-300 text-brand-500 focus:ring-brand-500"
                                />
                                <span>
                                    <span
                                        class="block text-xs font-bold text-slate-800"
                                    >
                                        Tampilkan banner promo di beranda
                                    </span>
                                    <span class="block text-[11px] text-slate-500">
                                        Matikan saat tidak ada promo berjalan.
                                    </span>
                                </span>
                            </label>

                            <div>
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="banner-text"
                                >
                                    Teks pengumuman
                                </label>
                                <input
                                    id="banner-text"
                                    v-model="form.banner.text"
                                    type="text"
                                    maxlength="180"
                                    :class="inputClass"
                                />
                            </div>

                            <div>
                                <label
                                    class="text-[11px] font-bold text-slate-600"
                                    for="banner-href"
                                >
                                    Tautan banner
                                </label>
                                <input
                                    id="banner-href"
                                    v-model="form.banner.href"
                                    type="text"
                                    maxlength="2048"
                                    placeholder="/harga"
                                    :class="inputClass"
                                />
                            </div>

                            <div
                                class="rounded-xl bg-[#C6FF00] px-4 py-2.5 text-center text-xs font-bold text-[#0A192F]"
                            >
                                {{ form.banner.text || 'Pratinjau banner promo' }}
                            </div>
                        </div>

                        <!-- Facilities -->
                        <div
                            v-show="activeTab === 'facilities'"
                            class="space-y-3"
                        >
                            <div
                                v-for="(item, index) in form.facilities.items"
                                :key="item.code"
                                class="rounded-xl border border-slate-100 p-4"
                            >
                                <div class="flex items-center gap-2">
                                    <span
                                        class="rounded-lg bg-brand-50 px-2 py-1 font-mono text-[10px] font-bold text-brand-600"
                                    >
                                        {{ item.code }}
                                    </span>
                                    <p
                                        class="text-[11px] font-bold uppercase tracking-wide text-slate-400"
                                    >
                                        Fasilitas {{ index + 1 }} dari
                                        {{ form.facilities.items.length }}
                                    </p>
                                </div>

                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`facility-name-${index}`"
                                        >
                                            Nama
                                        </label>
                                        <input
                                            :id="`facility-name-${index}`"
                                            v-model="item.name"
                                            type="text"
                                            maxlength="80"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`facility-tagline-${index}`"
                                        >
                                            Tagline
                                        </label>
                                        <input
                                            :id="`facility-tagline-${index}`"
                                            v-model="item.tagline"
                                            type="text"
                                            maxlength="120"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`facility-description-${index}`"
                                        >
                                            Deskripsi
                                        </label>
                                        <textarea
                                            :id="`facility-description-${index}`"
                                            v-model="item.description"
                                            rows="3"
                                            maxlength="600"
                                            :class="inputClass"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rules -->
                        <div v-show="activeTab === 'rules'" class="space-y-3">
                            <div
                                v-for="(item, index) in form.rules.items"
                                :key="index"
                                class="rounded-xl border border-slate-100 p-4"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <p
                                        class="font-mono text-[10px] font-bold text-slate-400"
                                    >
                                        Aturan
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </p>
                                    <button
                                        type="button"
                                        class="text-[10px] font-bold uppercase tracking-wide text-rose-500 hover:underline"
                                        @click="form.rules.items.splice(index, 1)"
                                    >
                                        Hapus
                                    </button>
                                </div>

                                <div class="mt-3 grid gap-3 sm:grid-cols-[1fr_10rem]">
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`rule-title-${index}`"
                                        >
                                            Judul
                                        </label>
                                        <input
                                            :id="`rule-title-${index}`"
                                            v-model="item.title"
                                            type="text"
                                            maxlength="120"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`rule-tag-${index}`"
                                        >
                                            Label
                                        </label>
                                        <input
                                            :id="`rule-tag-${index}`"
                                            v-model="item.tag"
                                            type="text"
                                            maxlength="40"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`rule-detail-${index}`"
                                        >
                                            Penjelasan
                                        </label>
                                        <textarea
                                            :id="`rule-detail-${index}`"
                                            v-model="item.detail"
                                            rows="2"
                                            maxlength="800"
                                            :class="inputClass"
                                        />
                                    </div>
                                </div>
                            </div>

                            <button
                                type="button"
                                :disabled="form.rules.items.length >= 20"
                                class="w-full rounded-xl border border-dashed border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-500 transition hover:border-brand-300 hover:text-brand-600 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="addRule"
                            >
                                + Tambah aturan
                            </button>
                        </div>

                        <!-- FAQ -->
                        <div v-show="activeTab === 'faqs'" class="space-y-3">
                            <div
                                v-for="(item, index) in form.faqs.items"
                                :key="index"
                                class="rounded-xl border border-slate-100 p-4"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <p
                                        class="font-mono text-[10px] font-bold text-slate-400"
                                    >
                                        FAQ
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </p>
                                    <button
                                        type="button"
                                        class="text-[10px] font-bold uppercase tracking-wide text-rose-500 hover:underline"
                                        @click="form.faqs.items.splice(index, 1)"
                                    >
                                        Hapus
                                    </button>
                                </div>

                                <div class="mt-3 grid gap-3 sm:grid-cols-[10rem_1fr]">
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`faq-topic-${index}`"
                                        >
                                            Topik
                                        </label>
                                        <input
                                            :id="`faq-topic-${index}`"
                                            v-model="item.topic"
                                            type="text"
                                            maxlength="60"
                                            placeholder="Pembayaran"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`faq-question-${index}`"
                                        >
                                            Pertanyaan
                                        </label>
                                        <input
                                            :id="`faq-question-${index}`"
                                            v-model="item.question"
                                            type="text"
                                            maxlength="200"
                                            :class="inputClass"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label
                                            class="text-[11px] font-bold text-slate-600"
                                            :for="`faq-answer-${index}`"
                                        >
                                            Jawaban
                                        </label>
                                        <textarea
                                            :id="`faq-answer-${index}`"
                                            v-model="item.answer"
                                            rows="2"
                                            maxlength="1200"
                                            :class="inputClass"
                                        />
                                    </div>
                                </div>
                            </div>

                            <button
                                type="button"
                                :disabled="form.faqs.items.length >= 60"
                                class="w-full rounded-xl border border-dashed border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-500 transition hover:border-brand-300 hover:text-brand-600 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="addFaq"
                            >
                                + Tambah FAQ
                            </button>
                        </div>
                    </Panel>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
