<template>
    <div :class="['rounded p-4 text-white shadow', color]">
        <h3 class="text-sm font-semibold">{{ title }}</h3>
        <p class="text-2xl font-bold">{{ value }}</p>
    </div>
</template>

<script setup>
defineProps({
    title: String,
    value: [String, Number],
    color: String
})
</script>
