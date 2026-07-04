<script setup>
import { computed } from "vue"
import DeviceCard from "./DeviceCard.vue"

const props = defineProps({
    value: Number,
    unit: String,
    decimals: Number,
    lowerLimit: Number,
    topLimit: Number
})

const decimals = props.decimals ?? 2

const isOutOfLimit = computed(() => {
    return (
        (props.lowerLimit !== undefined && props.value < props.lowerLimit) ||
        (props.topLimit !== undefined && props.value > props.topLimit)
    )
})
</script>

<template>
    <DeviceCard class="sensor">
        <div class="main">
      <span class="value" :class="{ 'value--danger': isOutOfLimit }">
        {{ props.value.toFixed(decimals) }}
      </span>
            <span class="unit">{{ props.unit }}</span>
        </div>

        <div class="limits">
            <span>{{ props.lowerLimit }}{{ props.unit }}</span>
            <span>{{ props.topLimit }}{{ props.unit }}</span>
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

.value--danger {
    color: #d64545;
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
