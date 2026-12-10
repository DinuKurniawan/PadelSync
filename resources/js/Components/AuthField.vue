<script setup>
import InputError from '@/Components/InputError.vue';

defineProps({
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
</script>

<template>
    <div>
        <div class="flex items-baseline justify-between gap-4">
            <label :for="id" class="text-[12px] font-medium text-[#94A3B8]">
                {{ label }}
            </label>
            <slot name="aside" />
        </div>

        <input
            :id="id"
            :type="type"
            v-model="model"
            :autocomplete="autocomplete"
            :autofocus="autofocus"
            required
            class="mt-2 block w-full rounded-lg border border-white/15 bg-[#0B0F19]/60 px-4 py-3 text-[15px] text-[#F1F5F9] placeholder:text-[#94A3B8]/60 focus:border-[#06B6D4] focus:ring-1 focus:ring-[#06B6D4]"
        />

        <InputError class="mt-2" :message="error" />
    </div>
</template>
