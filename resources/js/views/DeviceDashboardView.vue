<script setup>
import { ref, onMounted } from 'vue'
import packageJson from '../../../package.json'
import DeviceTemperatureCard from "../components/device/DeviceTemperatureCard.vue";
import HGrid from "../components/layout/HGrid.vue";
import VGrid from "../components/layout/VGrid.vue";
import Modal from "../components/layout/Modal.vue";
import DeviceInputCard from "../components/device/DeviceInputCard.vue";
import DeviceOutputCard from "../components/device/DeviceOutputCard.vue";
import { fetchApi } from "@/utils/fetchApi.js";
import router from "../router.js";

const namespaces = ref([])
const selectedNamespace = ref(localStorage.getItem('selected-namespace') ?? '')
const inputs = ref([])
const outputs = ref([])
const temperature = ref([])
const location = ref('')
const currentUser = ref(null)
const lastSync = ref(null)
const appVersion = packageJson.version
const loading = ref(true)
const error = ref(null)

const modal = ref(false)
const modalData = ref(null)

function currentNamespaceLabel(namespace) {
    return namespaces.value.find(item => item.namespace === namespace)?.name ?? namespace
}

async function fetchNamespaces() {
    const res = await fetchApi('/namespaces')

    if (!res?.ok) {
        throw new Error(`Seznam namespace se nepodařilo načíst: ${res?.status ?? 'unknown'}`)
    }

    namespaces.value = await res.json()

    if (!namespaces.value.length) {
        throw new Error('Nemáte přidělený žádný namespace.')
    }

    const storedNamespace = selectedNamespace.value
    const isValidSelection = namespaces.value.some(item => item.namespace === storedNamespace)

    selectedNamespace.value = isValidSelection
        ? storedNamespace
        : namespaces.value[0].namespace

    localStorage.setItem('selected-namespace', selectedNamespace.value)
}

function ensureNamespaceSelection() {
    if (selectedNamespace.value) {
        return
    }

    if (namespaces.value.length) {
        selectedNamespace.value = namespaces.value[0].namespace
        localStorage.setItem('selected-namespace', selectedNamespace.value)
    }
}

async function fetchFresh() {
    if (!selectedNamespace.value) {
        return
    }

    loading.value = true
    error.value = null

    try {
        const res = await fetchApi(`/device/${selectedNamespace.value}/fresh.xml`);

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
        await fetchApi(`/device/${selectedNamespace.value}/set.xml?type=p&id=${item.id}`)
        // refresh data
        fastRefreshThenSettle() // burst of fast polling to catch the state change
        closeModal();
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

async function fetchCurrentUser() {
    try {
        const res = await fetchApi('/me')

        if (res?.ok) {
            currentUser.value = await res.json()
        }
    } catch (e) {
        // ignorujeme chybu, footer jen nezobrazí jméno
    }
}

async function selectNamespace() {
    localStorage.setItem('selected-namespace', selectedNamespace.value)
    await fetchFresh()
}

const FAST_INTERVAL = 1000   // 1s
const NORMAL_INTERVAL = 8000 // normal steady polling
const FAST_BURST_DURATION = 5000 // how long to stay "fast" after a trigger

let pollTimer = null

function startPolling(intervalMs) {
    clearPolling()
    pollTimer = setInterval(fetchFresh, intervalMs)
}

function clearPolling() {
    if (pollTimer) {
        clearInterval(pollTimer)
        pollTimer = null
    }
}

// Call this whenever you want a quick burst of fast refreshes
// (e.g. after clicking refresh, or after toggling an output)
function fastRefreshThenSettle() {
    fetchFresh() // immediate refresh
    startPolling(FAST_INTERVAL)

    setTimeout(() => {
        startPolling(NORMAL_INTERVAL)
    }, FAST_BURST_DURATION)
}

onMounted(async () => {
    try {
        await fetchNamespaces()
        ensureNamespaceSelection()
        await Promise.all([
            fetchFresh(),
            fetchCurrentUser(),
        ])
        startPolling(NORMAL_INTERVAL) // start steady background polling
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Seznam namespace se nepodařilo načíst.'
        loading.value = false
    }
})
</script>

<template>
    <div class="app">

        <!-- TOPBAR -->
        <header class="topbar">
            <h1 class="title namespace-picker">
                <select
                    id="namespace-select"
                    v-model="selectedNamespace"
                    class="namespace-select"
                    :disabled="!namespaces.length || loading"
                    @change="selectNamespace"
                >
                    <option v-for="item in namespaces" :key="item.namespace" :value="item.namespace">
                        {{ item.name }} ({{ item.namespace }})
                    </option>
                </select>
            </h1>

            <button class="btn" @click="fetchFresh" :disabled="loading">
                ↻ Obnovit
            </button>

            <button class="btn btn-logout" @click="logout">
                ⎋ Odhlásit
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

                    <DeviceInputCard v-for="item in inputs" :key="'in-' + item.id" :name=item.name :counterValue=item.cnt :imageIndex=item.pic />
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

            ·

            <span v-if="currentUser">
                Přihlášen: <strong>{{ currentUser.username }}</strong>
            </span>

            <span v-else>
                Přihlášený uživatel: —
            </span>

            ·

            Verze: <strong>{{ appVersion }}</strong>

            ·

            <a href="/admin" class="footer-link">
                Admin
            </a>
        </footer>

        <!-- MODAL -->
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
                                Sepnout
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
    padding: 16px;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 3px solid #54984d;
    color: #54984d;
    background: rgba(0, 0, 0, 0.2);
}

.title.namespace-picker {
    flex: 1;
    min-width: 120px;
}

.namespace-select {
    appearance: none;
    -webkit-appearance: none;
    background: transparent;
    border: none;
    outline: none;
    color: #54984d;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.5px;
    font-family: inherit;
    cursor: pointer;
    padding: 2px 22px 2px 2px;
    background-image: linear-gradient(45deg, transparent 50%, #54984d 50%),
    linear-gradient(135deg, #54984d 50%, transparent 50%);
    background-position: right 8px top 55%, right 2px top 55%;
    background-size: 6px 6px, 6px 6px;
    background-repeat: no-repeat;
}

.namespace-select:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.namespace-select option {
    background: #171717;
    color: #e5e5e5;
    font-weight: 500;
}

.btn {
    background: rgba(84, 152, 77, 0.1);
    border: 1px solid rgba(84, 152, 77, 0.3);
    color: #54984d;
    padding: 8px 14px;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn:hover:not(:disabled) {
    background: rgba(84, 152, 77, 0.2);
    border-color: rgba(84, 152, 77, 0.5);
    box-shadow: 0 2px 8px rgba(84, 152, 77, 0.15);
}

.btn:active:not(:disabled) {
    transform: scale(0.95);
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 480px) {
    .btn {
        width: 100%;
    }

    .topbar {
        flex-direction: column;
        align-items: stretch;
    }

    .namespace-picker {
        min-width: 0;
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
    padding: 32px 20px;
    text-align: center;
    color: #888;
    font-size: 16px;
}

.error {
    color: #ff7070;
}

.btn-toggle {
    width: 100%;
    padding: 14px;
    font-size: 15px;
    border-radius: 12px;
    border: 1px solid #3fb950;
    background: #3fb95022;
    color: #3fb950;
    font-weight: 600;
}

.btn-toggle:hover {
    background: #3fb95033;
}

.card-title {
    font-size: 12px;
    padding: 16px 12px 8px 12px;
    color: #999;
    border-bottom: 1px solid #2a2a2a;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.muted {
    font-size: 12px;
    color: #888;
}

/* FOOTER */
.footer {
    margin-top: 20px;
    padding: 12px;
    font-size: 12px;
    color: #777;
    background: rgba(0, 0, 0, 0.3);
    border-top: 1px solid #2a2a2a;
}

.footer strong {
    color: #54984d;
}

.footer-link {
    color: #60a5fa;
    text-decoration: underline;
    text-underline-offset: 2px;
    margin-left: 4px;
}

.footer-link:hover {
    color: #93c5fd;
}

.footer-link:active {
    color: #3b82f6;
}

.footer-link:active {
    color: #3b82f6;
}

/* MODAL */
.overlay {
    position: fixed;
    inset: 0;
    padding: 10px;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal {
    width: 92%;
    max-height: 85vh;
    overflow-y: auto;
    background: #1f1f1f;
    border: 1px solid #3a3a3a;
    border-radius: 16px;
    max-width: 320px;
    padding: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

.modal-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 16px;
    color: #e5e5e5;
}

.modal-body {
    display: flex;
    flex-direction: column;
    gap: 12px;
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
    padding: 12px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: #3fb95033;
    box-shadow: 0 4px 12px rgba(63, 185, 80, 0.2);
}

.close {
    margin-top: 16px;
    width: 100%;
    background: none;
    border: none;
    color: #888;
    padding: 10px;
    cursor: pointer;
    transition: color 0.2s ease;
    font-size: 14px;
}

.close:hover {
    color: #b0b0b0;
}
</style>
