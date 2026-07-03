<script setup>
import DeviceCard from "./DeviceCard.vue"

const props = defineProps({
    value: Number,
    unit: String,
    decimals: Number,
    lowerLimit: Number,
    topLimit: Number
})

const decimals = props.decimals ?? 2
</script>

<template>
    <DeviceCard class="sensor">
        <div class="main">
      <span class="value">
        {{ props.value.toFixed(decimals) }}
      </span>
            <span class="unit">{{ props.unit }}</span>
        </div>

        <div class="limits">
            <span>{{ props.lowerLimit }}</span>
            <span>{{ props.topLimit }}</span>
        </div>
    </DeviceCard>
</template>

<style scoped>
.sensor {
    flex-direction: column;
    align-items: stretch;
}

.main {
    display: flex;
    justify-content: center;
    align-items: baseline;
    gap: 6px;
}

.value {
    font-size: 22px;
    font-weight: 700;
    color: #54984d;
}

.unit {
    font-size: 13px;
    color: #a0a0a0;
}

.limits {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #707070;
    margin-top: 6px;
}
</style>
