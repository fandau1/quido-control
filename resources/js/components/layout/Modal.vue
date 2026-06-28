<script setup>
import { watch, onBeforeUnmount } from 'vue'

const props = defineProps({
    modelValue: { type: Boolean, default: false }
})

const emit = defineEmits(['update:modelValue'])

function close() {
    emit('update:modelValue', false)
}

function onKey(e) {
    if (e.key === 'Escape') close()
}

watch(() => props.modelValue, (open) => {
    if (open) {
        document.addEventListener('keydown', onKey)
    } else {
        document.removeEventListener('keydown', onKey)
    }
})

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKey)
})
</script>

<template>
    <Teleport to="body">
        <div v-if="modelValue" class="overlay" @click.self="close">
            <div class="modal">
                <slot :close="close" />
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 10px;
}

.modal {
    width: 92%;
    max-width: 320px;
    max-height: 85vh;
    overflow-y: auto;

    background: #1b1b1b;
    border: 1px solid #252525;
    border-radius: 14px;

    padding: 12px;
}
</style>
