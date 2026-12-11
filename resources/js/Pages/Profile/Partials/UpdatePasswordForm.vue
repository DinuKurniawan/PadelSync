<script setup>
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const currentPasswordInput = ref(null);
const passwordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const inputClass =
    'mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20';

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <form class="max-w-md space-y-4" @submit.prevent="updatePassword">
        <div>
            <label for="current_password" class="text-xs font-semibold text-slate-700">
                Kata sandi saat ini
            </label>
            <input
                id="current_password"
                ref="currentPasswordInput"
                v-model="form.current_password"
                type="password"
                :class="inputClass"
                autocomplete="current-password"
            />
            <InputError class="mt-2" :message="form.errors.current_password" />
        </div>

        <div>
            <label for="password" class="text-xs font-semibold text-slate-700">
                Kata sandi baru
            </label>
            <input
                id="password"
                ref="passwordInput"
                v-model="form.password"
                type="password"
                :class="inputClass"
                autocomplete="new-password"
            />
            <InputError class="mt-2" :message="form.errors.password" />
        </div>

        <div>
            <label for="password_confirmation" class="text-xs font-semibold text-slate-700">
                Konfirmasi kata sandi baru
            </label>
            <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                :class="inputClass"
                autocomplete="new-password"
            />
            <InputError class="mt-2" :message="form.errors.password_confirmation" />
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button
                type="submit"
                class="rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-brand-500/20 transition hover:bg-brand-600 disabled:opacity-60"
                :disabled="form.processing"
            >
                Ubah kata sandi
            </button>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="form.recentlySuccessful" class="text-xs text-accent-700">
                    Kata sandi diperbarui.
                </p>
            </Transition>
        </div>
    </form>
</template>
