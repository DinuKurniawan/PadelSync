<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: true },
    size: { type: String, default: 'md' },
});

const palette = [
    'bg-brand-100 text-brand-700',
    'bg-accent-100 text-accent-600',
    'bg-emerald-100 text-emerald-700',
    'bg-amber-100 text-amber-700',
    'bg-sky-100 text-sky-700',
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
    <span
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
