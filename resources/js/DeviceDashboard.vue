<script setup>
import { ref, onMounted } from 'vue'

const props = defineProps({
    namespace: { type: String, required: true }
})

const inputs = ref([])
const outputs = ref([])
const temperature = ref([])
const location = ref('')
const lastSync = ref(null)
const loading = ref(true)
const error = ref(null)

const modal = ref(null)

async function fetchFresh() {
    loading.value = true
    error.value = null

    try {
        const res = await fetch(`/device/${props.namespace}/fresh.xml`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            }
        })

        if (!res.ok) {
            error.value = `Chyba serveru: ${res.status}`
            return
        }

        const text = await res.text()
        const xml = new DOMParser().parseFromString(text, 'application/xml')

        inputs.value = [...xml.querySelectorAll('din')].map(el => ({
            id: el.getAttribute('id'),
            name: el.getAttribute('name'),
            val: parseInt(el.getAttribute('val')),
            cnt: el.getAttribute('cnt'),
        }))

        outputs.value = [...xml.querySelectorAll('dout')].map(el => ({
            id: el.getAttribute('id'),
            name: el.getAttribute('name'),
            val: parseInt(el.getAttribute('val')),
            pars: el.getAttribute('pars'),
        }))

        temperature.value = [...xml.querySelectorAll('temp')].map(el => ({
            id: el.getAttribute('id'),
            val: parseFloat(el.getAttribute('val')),
            th: el.getAttribute('th'),
            tl: el.getAttribute('tl'),
        }))

        location.value = xml.querySelector('status')?.getAttribute('location') ?? ''
        lastSync.value = new Date()

    } catch (e) {
        error.value = 'Zařízení nedostupné.'
    } finally {
        loading.value = false
    }
}

function openModal(item, role) {
    modal.value = { ...item, role }
}

function closeModal() {
    modal.value = null
}

function formatTime(date) {
    if (!date) return '—'
    return date.toLocaleTimeString('cs-CZ', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    })
}

function pulseSeconds(pars) {
    if (!pars) return null
    const parts = pars.split(';')
    const ms = parseInt(parts[4])
    return isNaN(ms) ? null : (ms / 10).toFixed(1)
}

onMounted(fetchFresh)
</script>

<template>
    <div class="app">

        <!-- TOPBAR -->
        <header class="topbar">
            <span class="title">{{ location || namespace }}</span>

            <button class="btn" @click="fetchFresh" :disabled="loading">
                ↻ Refresh
            </button>
        </header>

        <!-- STATES -->
        <div v-if="loading" class="state">Načítám...</div>
        <div v-else-if="error" class="state error">{{ error }}</div>

        <main v-else class="sections">

            <!-- INPUTS -->
            <section class="card">
                <div class="card-title">Vstupy</div>

                <div
                    v-for="item in inputs"
                    :key="'in-' + item.id"
                    class="row"
                    @click="openModal(item, 'input')"
                >
                    <div class="name">{{ item.name }}</div>

                    <div class="right">
                        <span class="muted">{{ item.cnt }}</span>
                        <span :class="item.val ? 'on' : 'off'">
                            {{ item.val ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                </div>
            </section>

            <!-- OUTPUTS -->
            <section class="card">
                <div class="card-title">Výstupy</div>

                <div
                    v-for="item in outputs"
                    :key="'out-' + item.id"
                    class="row"
                    @click="openModal(item, 'output')"
                >
                    <div class="name">
                        {{ item.name }}
                        <div class="sub" v-if="pulseSeconds(item.pars)">
                            pulse {{ pulseSeconds(item.pars) }}s
                        </div>
                    </div>

                    <span :class="item.val ? 'on' : 'off'">
                        {{ item.val ? 'ON' : 'OFF' }}
                    </span>
                </div>
            </section>

            <!-- TEMP -->
            <section class="card full">
                <div class="card-title">Teplota</div>

                <div v-for="t in temperature" :key="'t-' + t.id" class="temp">
                    <div class="temp-val">
                        {{ t.val.toFixed(1) }}°C
                    </div>
                    <div class="muted">
                        min {{ t.tl }} · max {{ t.th }}
                    </div>
                </div>
            </section>

        </main>

        <footer class="footer">
            {{ location }} · {{ formatTime(lastSync) }}
        </footer>

        <!-- MODAL -->
        <Teleport to="body">
            <div v-if="modal" class="overlay" @click.self="closeModal">
                <div class="modal">

                    <div class="modal-title">
                        {{ modal.name }}
                    </div>

                    <div class="modal-body">
                        <div class="muted">
                            {{ modal.role === 'input' ? 'Vstup' : 'Výstup' }}
                            · {{ modal.val ? 'ON' : 'OFF' }}
                        </div>

                        <div class="actions">

                            <button v-if="modal.role === 'output'" class="btn-primary">
                                Pulse
                            </button>

                            <button v-else class="btn">
                                Historie
                            </button>

                        </div>
                    </div>

                    <button class="close" @click="closeModal">Zavřít</button>
                </div>
            </div>
        </Teleport>

    </div>
</template>

<style scoped>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.app {
    min-height: 100vh;
    background: #121212;
    color: #e5e5e5;
    font-family: system-ui, sans-serif;
}

/* TOPBAR */
.topbar {
    display: flex;
    justify-content: space-between;
    padding: 12px;
    border-bottom: 1px solid #222;
}

.title {
    font-weight: 500;
}

.btn {
    background: none;
    border: 1px solid #333;
    color: #e5e5e5;
    padding: 6px 10px;
    border-radius: 10px;
}

/* STATES */
.state {
    padding: 20px;
    text-align: center;
    color: #888;
}

.error {
    color: #ff6b6b;
}

/* LAYOUT */
.sections {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 10px;
}

/* CARD */
.card {
    background: #1b1b1b;
    border: 1px solid #252525;
    border-radius: 14px;
    overflow: hidden;
}

.card.full {
    margin-bottom: 60px;
}

.card-title {
    padding: 10px;
    font-size: 11px;
    color: #888;
    border-bottom: 1px solid #222;
}

/* ROW */
.row {
    display: flex;
    justify-content: space-between;
    padding: 12px;
    border-bottom: 1px solid #222;
}

.row:last-child {
    border-bottom: none;
}

.name {
    font-size: 14px;
}

.sub {
    font-size: 11px;
    color: #777;
}

.right {
    display: flex;
    gap: 10px;
    align-items: center;
}

.muted {
    font-size: 11px;
    color: #777;
}

/* STATUS */
.on {
    color: #3fb950;
    font-weight: 600;
}

.off {
    color: #666;
}

/* TEMP */
.temp {
    padding: 12px;
}

.temp-val {
    font-size: 20px;
}

/* FOOTER */
.footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    padding: 8px;
    font-size: 11px;
    color: #666;
    background: #121212;
    border-top: 1px solid #222;
}

/* MODAL */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal {
    background: #1b1b1b;
    border: 1px solid #252525;
    border-radius: 14px;
    width: 90%;
    max-width: 320px;
    padding: 12px;
}

.modal-title {
    font-size: 16px;
    margin-bottom: 10px;
}

.actions {
    margin-top: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-primary {
    background: #3fb95022;
    border: 1px solid #3fb950;
    color: #3fb950;
    padding: 10px;
    border-radius: 10px;
}

.close {
    margin-top: 10px;
    width: 100%;
    background: none;
    border: none;
    color: #666;
}
</style>
