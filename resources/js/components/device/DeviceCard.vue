<script setup>
defineProps({
    onPress: Function
})

const emit = defineEmits(["press"])
</script>

<template>
    <div
        class="device-card"
        :class="{ pressable: onPress }"
        @click="onPress ? emit('press') : null"
    >
        <slot />
    </div>
</template>

<style scoped>
.device-card {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 10px 12px;

    background: #e6eaef; /* sjednocené světle šedé */
    border: 1px solid #cfd6dd;
    border-radius: 12px;
    min-height: 80px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.06);

    font-family: system-ui, sans-serif;
}

/* klikací efekt */
.pressable {
    cursor: pointer;
    transition: 0.15s ease;
}

.pressable:hover {
    background: #dde3ea;
}

.pressable:active {
    transform: scale(0.98);
    box-shadow: none;
}
</style>
