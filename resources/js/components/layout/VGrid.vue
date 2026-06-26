<script setup>
defineProps({
    title: String
})
</script>

<template>
    <div class="vgrid">
        <h3 v-if="title" class="title">{{ title }}</h3>

        <div class="stack">
            <slot />
        </div>
    </div>
</template>

<style scoped>
.vgrid {
    min-width: 260px; /* důležité: aby se to chovalo jako “sloupec” */
    flex: 1;
}

.title {
    margin-bottom: 8px;
    font-size: 14px;
    opacity: 0.7;
}

.stack {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
</style>
