<script setup>
import { computed } from 'vue';

const props = defineProps({
    points: { type: Array, required: true },
    color: { type: String, default: '#6C46E0' },
});

const coords = computed(() => {
    const min = Math.min(...props.points);
    const max = Math.max(...props.points);
    const span = max - min || 1;

    return props.points.map((value, index) => [
        2 + (index / (props.points.length - 1)) * 96,
        30 - ((value - min) / span) * 26,
    ]);
});

const line = computed(() =>
    coords.value.map(([x, y]) => `${x.toFixed(1)},${y.toFixed(1)}`).join(' '),
);

const area = computed(
    () =>
        `M2,32 L${coords.value.map(([x, y]) => `${x.toFixed(1)},${y.toFixed(1)}`).join(' L')} L98,32 Z`,
);
</script>

<template>
    <svg
        viewBox="0 0 100 32"
        preserveAspectRatio="none"
        class="h-10 w-full"
        aria-hidden="true"
    >
        <path :d="area" :fill="color" fill-opacity="0.1" />
        <polyline
            :points="line"
            fill="none"
            :stroke="color"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            vector-effect="non-scaling-stroke"
        />
    </svg>
</template>
