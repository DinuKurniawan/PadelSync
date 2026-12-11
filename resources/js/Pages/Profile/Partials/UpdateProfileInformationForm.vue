<script setup>
import Avatar from '@/Components/Avatar.vue';
import InputError from '@/Components/InputError.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
    phone: user.phone ?? '',
    dominant_hand: user.dominant_hand ?? '',
    photo: null,
});

const photoInput = ref(null);
const preview = ref(null);

const inputClass =
    'mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20';

const pickPhoto = () => photoInput.value.click();

const onPhotoChange = (event) => {
    const file = event.target.files?.[0] ?? null;

    form.photo = file;
    preview.value = file ? URL.createObjectURL(file) : null;
};

const submit = () =>
    form.patch(route('profile.update'), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            preview.value = null;
            photoInput.value.value = '';
        },
    });
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="flex items-center gap-4">
            <img
                v-if="preview || user.photo_url"
                :src="preview || user.photo_url"
                :alt="user.name"
                class="h-16 w-16 rounded-full object-cover ring-2 ring-white shadow"
            />
            <Avatar v-else :name="user.name" />

            <div>
                <button
                    type="button"
                    class="rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 transition hover:bg-slate-50"
                    @click="pickPhoto"
                >
                    Ganti foto
                </button>
                <p class="mt-1 text-[11px] text-slate-500">
                    JPG, PNG, atau WebP · maks. 2 MB
                </p>
                <input
                    ref="photoInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                    @change="onPhotoChange"
                />
                <InputError class="mt-1" :message="form.errors.photo" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="text-xs font-semibold text-slate-700">
                    Nama lengkap
                </label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    :class="inputClass"
                    required
                    autofocus
                    autocomplete="name"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label for="email" class="text-xs font-semibold text-slate-700">
                    Email
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    :class="inputClass"
                    required
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <label for="phone" class="text-xs font-semibold text-slate-700">
                    Nomor WhatsApp
                </label>
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    :class="inputClass"
                    autocomplete="tel"
                    placeholder="+62 812 3456 7890"
                />
                <p class="mt-1 text-[11px] text-slate-500">
                    Dipakai untuk pengingat jadwal otomatis via WhatsApp.
                </p>
                <InputError class="mt-2" :message="form.errors.phone" />
            </div>

            <div>
                <label for="dominant_hand" class="text-xs font-semibold text-slate-700">
                    Tangan dominan
                </label>
                <select
                    id="dominant_hand"
                    v-model="form.dominant_hand"
                    :class="inputClass"
                >
                    <option value="">Belum dipilih</option>
                    <option value="right">Kanan (Right-handed)</option>
                    <option value="left">Kiri (Left-handed)</option>
                </select>
                <p class="mt-1 text-[11px] text-slate-500">
                    Membantu menyeimbangkan pasangan saat mabar.
                </p>
                <InputError class="mt-2" :message="form.errors.dominant_hand" />
            </div>
        </div>

        <div v-if="mustVerifyEmail && user.email_verified_at === null">
            <p class="text-xs text-slate-600">
                Email belum diverifikasi.
                <Link
                    :href="route('verification.send')"
                    method="post"
                    as="button"
                    class="font-semibold text-brand-600 underline hover:text-brand-700"
                >
                    Kirim ulang tautan verifikasi.
                </Link>
            </p>

            <p
                v-show="status === 'verification-link-sent'"
                class="mt-2 text-xs font-medium text-accent-700"
            >
                Tautan verifikasi baru telah dikirim ke email Anda.
            </p>
        </div>

        <div class="flex items-center gap-4">
            <button
                type="submit"
                class="rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-brand-500/20 transition hover:bg-brand-600 disabled:opacity-60"
                :disabled="form.processing"
            >
                Simpan data diri
            </button>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="form.recentlySuccessful" class="text-xs text-accent-700">
                    Tersimpan.
                </p>
            </Transition>
        </div>
    </form>
</template>
