<script setup>
import Sparkline from '@/Components/Sparkline.vue';

defineProps({
    label: { type: String, required: true },
    value: { type: String, required: true },
    delta: { type: String, default: '' },
    trend: { type: String, default: 'up' },
    tone: { type: String, default: 'violet' },
    points: { type: Array, required: true },
});

const tones = {
    violet: { chip: 'bg-brand-50 text-brand-600', spark: '#6C46E0' },
    pink: { chip: 'bg-accent-50 text-accent-500', spark: '#EF4F9B' },
    amber: { chip: 'bg-amber-50 text-amber-500', spark: '#F3B13B' },
    emerald: { chip: 'bg-emerald-50 text-emerald-500', spark: '#2FBF71' },
};
</script>

<template>
    <div class="flex h-full flex-col rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5">
        <div class="flex items-start justify-between">
            <span
                :class="[
                    'grid h-10 w-10 place-items-center rounded-xl',
                    tones[tone].chip,
                ]"
            >
                <slot name="icon" />
            </span>
            <span
                v-if="delta"
                :class="[
                    'text-[11px] font-bold',
                    trend === 'up' ? 'text-emerald-600' : 'text-rose-600',
                ]"
            >
                {{ trend === 'up' ? '▲' : '▼' }} {{ delta }}
            </span>
        </div>
        <p class="mt-4 text-xs font-medium text-slate-500">{{ label }}</p>
        <p class="mt-0.5 text-2xl font-bold tracking-tight text-slate-900">
            {{ value }}
        </p>
        <div class="mt-auto pt-3">
            <Sparkline :points="points" :color="tones[tone].spark" />
        </div>
    </div>
</template>
