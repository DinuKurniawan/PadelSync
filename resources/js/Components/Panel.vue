<script setup>
defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
});
</script>

<template>
    <section
        class="min-w-0 rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-900/5"
    >
        <header class="mb-4 flex items-start justify-between gap-3">
            <div>
                <h2 class="widget-title text-slate-900">
                    {{ title }}
                </h2>
                <p v-if="subtitle" class="ui-text mt-0.5 text-slate-500">
                    {{ subtitle }}
                </p>
            </div>
            <slot name="actions" />
        </header>
        <slot />
    </section>
</template>
