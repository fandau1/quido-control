<script setup>

</script>

<template>
    <div class="hgrid">
        <slot />
    </div>
</template>

<style scoped>
.hgrid {
    display: flex;
    gap: 16px;
    align-items: flex-start;

    /* dovolí zalamování na malé obrazovce */
    flex-wrap: wrap;
}

/* mobil → každá sekce pod sebe */
@media (max-width: 768px) {
    .hgrid {
        flex-direction: column;
    }
}
</style>
