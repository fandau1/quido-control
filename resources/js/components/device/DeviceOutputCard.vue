<script setup>
import DeviceCard from "./DeviceCard.vue"

const props = defineProps({
    imageIndex: String,
    name: String,
    value: Boolean
})

const images = import.meta.glob(
    '../../../images/device-icons/*.png',
    { eager: true }
)

const getImage = (i) => {
    const mod = images[`../../../images/device-icons/bckg${i}.png`]
    return mod?.default ?? mod
}
</script>

<template>
    <DeviceCard>
        <div class="left">
            <img
                :src="getImage(props.imageIndex)"
                :alt="props.name"
            >

            <span class="name">{{ props.name }}</span>
        </div>

        <div class="right">
            <span class="value">{{ props.value ? 'ON' : 'OFF' }}</span>
        </div>
    </DeviceCard>
</template>

<style scoped>
.left {
    display: flex;
    align-items: center;
    gap: 10px;
}

img {
    width: 32px;
    height: 32px;
    opacity: 0.85;
    filter: brightness(1.1);
}

.name {
    font-weight: 600;
    font-size: 14px;
    color: #e0e0e0;
}

.value {
    font-size: 18px;
    font-weight: 700;
    color: #54984d;
}
</style>
