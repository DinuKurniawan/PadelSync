<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-show="message">
        <p class="text-sm text-[#F87171]">
            {{ message }}
        </p>
    </div>
</template>
