<script setup>
import { computed } from 'vue';

const props = defineProps({
    segments: { type: Array, required: true },
    centerValue: { type: String, required: true },
    centerLabel: { type: String, required: true },
});

const radius = 42;
const circumference = 2 * Math.PI * radius;

const arcs = computed(() => {
    const total = props.segments.reduce((sum, s) => sum + s.value, 0) || 1;
    let offset = 0;

    return props.segments.map((segment) => {
        const length = (segment.value / total) * circumference;
        const arc = {
            ...segment,
            dash: `${length} ${circumference - length}`,
            offset: -offset,
        };
        offset += length;

        return arc;
    });
});
</script>

<template>
    <div class="relative h-36 w-36 shrink-0">
        <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90" aria-hidden="true">
            <circle cx="50" cy="50" :r="radius" fill="none" stroke="#F1F0F7" stroke-width="11" />
            <circle
                v-for="arc in arcs"
                :key="arc.label"
                cx="50"
                cy="50"
                :r="radius"
                fill="none"
                :stroke="arc.color"
                stroke-width="11"
                :stroke-dasharray="arc.dash"
                :stroke-dashoffset="arc.offset"
            />
        </svg>
        <div class="absolute inset-0 grid place-items-center text-center">
            <div>
                <p class="text-2xl font-bold tracking-tight text-slate-900">
                    {{ centerValue }}
                </p>
                <p class="text-[10px] font-medium text-slate-400">
                    {{ centerLabel }}
                </p>
            </div>
        </div>
    </div>
</template>
