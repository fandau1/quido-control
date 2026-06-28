<script setup>
import { ref, onMounted } from 'vue'
import DeviceTemperatureCard from "../components/device/DeviceTemperatureCard.vue";
import HGrid from "../components/layout/HGrid.vue";
import VGrid from "../components/layout/VGrid.vue";
import Modal from "../components/layout/Modal.vue";
import DeviceInputCard from "../components/device/DeviceInputCard.vue";
import DeviceOutputCard from "../components/device/DeviceOutputCard.vue";
import { fetchApi } from "@/utils/fetchApi.js";
import router from "../router.js";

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

const modal = ref(false)
const modalData = ref(null)

async function fetchFresh() {
    loading.value = true
    error.value = null

    try {
        const res = await fetchApi(`/device/${props.namespace}/fresh.xml`);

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
            pic: el.getAttribute('pic')
        }))

        outputs.value = [...xml.querySelectorAll('dout')].map(el => ({
            id: el.getAttribute('id'),
            name: el.getAttribute('name'),
            val: parseInt(el.getAttribute('val')),
            pars: el.getAttribute('pars'),
            pic: el.getAttribute('pic')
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
    modalData.value = { ...item, role }
    modal.value = true
}

function closeModal() {
    modal.value = false
    modalData.value = null
}

async function toggleOutput(item) {
    try {
        await fetchApi(`/device/${props.namespace}/set.xml?type=p&id=${item.id}`)
        // refresh data
        await fetchFresh();
    } catch (e) {
        // volitelně: zobraz chybu
    }
}

function formatTime(date) {
    if (!date) return '—'
    return date.toLocaleTimeString('cs-CZ', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    })
}

async function logout() {
    try {
        await fetchApi('/logout', {
            method: 'POST'
        })
    } catch (e) {
        // ignorujeme chybu
    }

    localStorage.removeItem('token')

    await router.push('/login')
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
            <h1 class="title">{{ location }}</h1>

            <button class="btn" @click="fetchFresh" :disabled="loading">
                ↻ Refresh
            </button>

            <button class="btn btn-logout" @click="logout">
                ⎋ Logout
            </button>
        </header>

        <!-- STATES -->
        <div v-if="loading" class="state">Načítám...</div>
        <div v-else-if="error" class="state error">{{ error }}</div>

        <main>
            <HGrid class="devices-groups">
                <VGrid class="device-list">
                    <!-- INPUTS -->
                    <div class="card-title">Vstupy</div>

                    <DeviceInputCard v-for="item in inputs" :key="'in-' + item.id" :name=item.name :counterValue=item.cnt :imageIndex=item.pic @click="openModal(item, 'input')"/>
                </VGrid>

                <VGrid class="device-list">
                    <!-- OUTPUTS -->
                    <div class="card-title">Výstupy</div>

                    <DeviceOutputCard v-for="item in outputs" :key="'out-' + item.id"
                                      :name=item.name :value=item.val :imageIndex=item.pic
                                      @click="openModal(item, 'output')" />
                </VGrid>

                <VGrid class="device-list">
                    <!-- TEMP -->
                    <div class="card-title">Teplota</div>

                    <DeviceTemperatureCard v-for="t in temperature" :key="'t-' + t.id" :value="t.val" :unit="'°C'" :lowerLimit="t.tl" :topLimit="t.th" />
                </VGrid>
            </HGrid>
        </main>

        <footer class="footer">
            {{ location }} · {{ formatTime(lastSync) }}
        </footer>

        <!-- MODAL -->
        <Modal v-model="modal">
            <template #default="{ close }">
                <div v-if="modalData">
                    <div class="modal-title">
                        {{ modalData.name }}
                    </div>

                    <div class="modal-body">
                        <div class="muted">
                            {{ modalData.role === 'input' ? 'Vstup' : 'Výstup' }}
                            · {{ modalData.val ? 'ON' : 'OFF' }}
                        </div>

                        <div class="actions">
                            <button v-if="modalData.role === 'output'" class="btn-primary">
                                Pulse
                            </button>

                            <button v-else class="btn">
                                Historie
                            </button>
                        </div>

                        <!-- FIX HERE -->
                        <button class="close" @click="close">
                            Zavřít
                        </button>

                    </div>
                </div>
            </template>
        </Modal>

        <Modal v-model="modal">
            <template #default="{ close }">
                <div v-if="modalData">
                    <div class="modal-title">{{ modalData.name }}</div>

                    <div class="modal-body">
                        <div class="muted">
                            {{ modalData.role === 'input' ? 'Vstup' : 'Výstup' }}
                            · {{ modalData.val ? 'ON' : 'OFF' }}
                        </div>

                        <div class="actions">
                            <button v-if="modalData.role === 'output' && !modalData.val" class="btn-toggle" @click="toggleOutput(modalData)">
                                ⬤ Sepnout
                            </button>

                            <button v-else class="btn">
                                Historie
                            </button>
                        </div>

                        <button class="close" @click="close">Zavřít</button>
                    </div>
                </div>
            </template>
        </Modal>

    </div>
</template>

<style scoped>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

main {
    flex: 1;
    gap: 12px;
}

.app {
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
    background: #121212;
    color: #e5e5e5;
    font-family: system-ui, sans-serif;
}

/* TOPBAR */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    flex-wrap: wrap;
    gap: 8px;
    border-bottom: 5px solid #54984D;
    color: #54984D;
}

.title {
    font-size: 28px;
    flex: 1;
    min-width: 120px;
}

.btn {
    background: none;
    border: 1px solid #333;
    color: #e5e5e5;
    padding: 6px 10px;
    border-radius: 10px;
}

@media (max-width: 480px) {
    .btn {
        width: 100%;
    }

    .topbar {
        flex-direction: column;
        align-items: stretch;
    }
}

.devices-groups {
    margin-left: auto;
    margin-right: auto;
}

.device-list {
    margin-left: auto;
    margin-right: auto;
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

.btn-toggle {
    width: 100%;
    padding: 14px;
    font-size: 15px;
    border-radius: 12px;
    border: 1px solid #3fb950;
    background: #3fb95022;
    color: #3fb950;
    cursor: pointer;
    transition: background 0.15s;
}

.btn-toggle:active {
    background: #3fb95044;
}

.card-title {
    font-size: 12px;
    padding: 12px;
    color: #888;
    border-bottom: 1px solid #222;
}

.muted {
    font-size: 11px;
    color: #777;
}

/* FOOTER */
.footer {
    margin-top: 20px;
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
    padding: 10px;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal {
    width: 92%;
    max-height: 85vh;
    overflow-y: auto;
    background: #1b1b1b;
    border: 1px solid #252525;
    border-radius: 14px;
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
