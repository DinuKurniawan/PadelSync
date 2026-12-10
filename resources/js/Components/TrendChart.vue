<script setup>
import { computed } from 'vue';

const props = defineProps({
    series: { type: Array, required: true },
    labels: { type: Array, required: true },
});

const width = 600;
const height = 220;
const left = 40;
const right = 10;
const top = 14;
const bottom = 28;
const plotWidth = width - left - right;
const plotHeight = height - top - bottom;

const max = computed(
    () => Math.max(...props.series.flatMap((s) => s.points), 1) * 1.15,
);

const toPoints = (points) =>
    points.map((value, index) => [
        left + (index / (points.length - 1)) * plotWidth,
        top + plotHeight - (value / max.value) * plotHeight,
    ]);

const lines = computed(() =>
    props.series.map((s) =>
        toPoints(s.points)
            .map(([x, y]) => `${x.toFixed(1)},${y.toFixed(1)}`)
            .join(' '),
    ),
);

const area = computed(() => {
    const points = toPoints(props.series[0].points);

    return `M${left},${top + plotHeight} L${points.map(([x, y]) => `${x.toFixed(1)},${y.toFixed(1)}`).join(' L')} L${left + plotWidth},${top + plotHeight} Z`;
});

const grid = computed(() =>
    [0, 0.25, 0.5, 0.75, 1].map((fraction) => ({
        y: top + plotHeight * fraction,
        value: Math.round(max.value * (1 - fraction)),
    })),
);

const labelX = (index) =>
    left + (index / (props.labels.length - 1)) * plotWidth;
</script>

<template>
    <svg :viewBox="`0 0 ${width} ${height}`" class="w-full" aria-hidden="true">
        <g v-for="line in grid" :key="line.y">
            <line
                :x1="left"
                :x2="width - right"
                :y1="line.y"
                :y2="line.y"
                stroke="#F1F5F9"
                stroke-dasharray="4 6"
            />
            <text
                :x="left - 8"
                :y="line.y + 4"
                text-anchor="end"
                font-size="10"
                fill="#94A3B8"
            >
                {{ line.value }}
            </text>
        </g>

        <path :d="area" :fill="series[0].color" fill-opacity="0.08" />

        <polyline
            v-for="(s, index) in series"
            :key="s.name"
            :points="lines[index]"
            fill="none"
            :stroke="s.color"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-linejoin="round"
        />

        <text
            v-for="(label, index) in labels"
            :key="label"
            :x="labelX(index)"
            :y="height - 6"
            text-anchor="middle"
            font-size="10"
            fill="#94A3B8"
        >
            {{ label }}
        </text>
    </svg>
</template>
