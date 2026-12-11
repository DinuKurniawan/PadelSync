<script setup>
import { computed, ref } from 'vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: 'text',
    },
    autocomplete: {
        type: String,
    },
    autofocus: {
        type: Boolean,
        default: false,
    },
    error: {
        type: String,
    },
});

const model = defineModel({
    type: String,
    default: '',
});

const reveal = ref(false);
const inputType = computed(() => (props.type === 'password' && reveal.value ? 'text' : props.type));
</script>

<template>
    <div>
        <div class="flex items-baseline justify-between gap-4">
            <label :for="id" class="text-[12px] font-medium text-[#94A3B8]">
                {{ label }}
            </label>
            <slot name="aside" />
        </div>

        <div class="relative mt-1.5">
            <input
                :id="id"
                :type="inputType"
                v-model="model"
                :autocomplete="autocomplete"
                :autofocus="autofocus"
                required
                class="block h-11 w-full rounded-md border border-white/15 bg-[#0B0F19]/60 px-3.5 text-[14px] text-[#F1F5F9] placeholder:text-[#94A3B8]/60 focus:border-[#06B6D4] focus:ring-1 focus:ring-[#06B6D4]"
                :class="type === 'password' && 'pr-11'"
            />

            <button
                v-if="type === 'password'"
                type="button"
                :aria-label="reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                :aria-pressed="reveal"
                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#94A3B8] transition-colors hover:text-[#F1F5F9] focus-visible:text-[#06B6D4] focus-visible:outline-none"
                @click="reveal = !reveal"
            >
                <svg
                    v-if="!reveal"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.6"
                    class="h-[18px] w-[18px]"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                <svg
                    v-else
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.6"
                    class="h-[18px] w-[18px]"
                    aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.477 10.477a3 3 0 0 0 4.046 4.046" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 5.878A9.04 9.04 0 0 1 12 5.5c4.638 0 8.573 3.007 9.963 7.178.075.222.075.462 0 .684a13.16 13.16 0 0 1-3.6 5.11M6.228 6.228A13.19 13.19 0 0 0 2.036 12.322a1.012 1.012 0 0 0 0 .639c1.39 4.171 5.325 7.178 9.964 7.178 1.65 0 3.21-.402 4.56-1.11" />
                </svg>
            </button>
        </div>

        <InputError class="mt-1.5" :message="error" />
    </div>
</template>
