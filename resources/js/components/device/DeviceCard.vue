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

    padding: 12px 16px;

    background: #242424;
    border: 1px solid #3a3a3a;
    border-radius: 14px;
    min-height: 80px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.05);

    font-family: system-ui, sans-serif;
}

/* klikací efekt */
.pressable {
    cursor: pointer;
    transition: all 0.2s ease;
}

.pressable:hover {
    background: #2d2d2d;
    border-color: #4a4a4a;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.08);
}

.pressable:active {
    transform: scale(0.98);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.05);
}
</style>
