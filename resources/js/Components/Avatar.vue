<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    src: { type: String, default: null },
    size: { type: String, default: 'md' },
});

const palette = [
    'bg-brand-100 text-brand-700',
    'bg-status-booked text-status-booked-ink',
    'bg-status-available text-status-available-ink',
    'bg-status-pending text-status-pending-ink',
    'bg-status-maintenance text-status-maintenance-ink',
];

const sizes = {
    sm: 'h-8 w-8 text-[11px]',
    md: 'h-10 w-10 text-xs',
};

const initials = computed(() =>
    props.name
        .split(' ')
        .slice(0, 2)
        .map((part) => part[0])
        .join('')
        .toUpperCase(),
);

const tone = computed(
    () =>
        palette[
            [...props.name].reduce((sum, char) => sum + char.charCodeAt(0), 0) %
                palette.length
        ],
);
</script>

<template>
    <img
        v-if="src"
        :src="src"
        :alt="name"
        :class="['shrink-0 rounded-full object-cover', sizes[size]]"
    />
    <span
        v-else
        :class="[
            'inline-grid shrink-0 place-items-center rounded-full font-semibold',
            sizes[size],
            tone,
        ]"
        aria-hidden="true"
    >
        {{ initials }}
    </span>
</template>
