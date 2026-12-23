<template>
    <img
        class="ico"
        :src="`/assets/icons/${name}-${tone}.svg`"
        alt=""
        aria-hidden="true"
    >
</template>

<script setup>
defineProps({
    name: {
        type: String,
        required: true,
    },
    tone: {
        type: String,
        default: 'cobalt',
    },
});
</script>
