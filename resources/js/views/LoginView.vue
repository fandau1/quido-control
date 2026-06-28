<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const username = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function login() {
    loading.value = true
    error.value = ''

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                username: username.value,
                password: password.value,
            }),
        })

        const data = await response.json()

        if (!response.ok) {
            error.value = data.message ?? 'Login failed'
            return
        }

        localStorage.setItem('token', data.token)

        router.push('/')
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="login-page">
        <div class="login-card">

            <div class="logo">
                ⚡
            </div>

            <h1>Quido Control</h1>
            <p class="subtitle">
                Přihlášení do systému
            </p>

            <div v-if="error" class="error">
                {{ error }}
            </div>

            <input
                v-model="username"
                type="text"
                placeholder="Uživatelské jméno"
                class="input"
            />

            <input
                v-model="password"
                type="password"
                placeholder="Heslo"
                class="input"
                @keyup.enter="login"
            />

            <button
                class="button"
                @click="login"
                :disabled="loading"
            >
                {{ loading ? 'Přihlašuji...' : 'Přihlásit se' }}
            </button>

        </div>
    </div>
</template>

<style scoped>
.login-page {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    background:
        radial-gradient(circle at top, #1f2937 0%, #121212 45%),
        #121212;

    color: #e5e5e5;
    font-family: system-ui, sans-serif;
}

.login-card {
    width: 100%;
    max-width: 380px;

    padding: 40px;

    background: rgba(25, 25, 25, 0.95);

    border: 1px solid #2d2d2d;
    border-radius: 20px;

    box-shadow:
        0 10px 40px rgba(0,0,0,.5),
        inset 0 1px 0 rgba(255,255,255,.03);

    backdrop-filter: blur(20px);
}

.logo {
    width: 64px;
    height: 64px;

    margin: 0 auto 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 16px;

    background: linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );

    font-size: 28px;

    box-shadow:
        0 8px 24px rgba(37,99,235,.35);
}

h1 {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 8px;
}

.subtitle {
    text-align: center;
    color: #888;
    margin-bottom: 32px;
    font-size: 14px;
}

.input {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 14px;

    background: #161616;

    border: 1px solid #2a2a2a;
    border-radius: 12px;

    color: #fff;
    font-size: 15px;

    transition: .2s;
}

.input:focus {
    outline: none;

    border-color: #3b82f6;

    box-shadow:
        0 0 0 3px rgba(59,130,246,.15);
}

.input::placeholder {
    color: #666;
}

.button {
    width: 100%;
    padding: 14px;

    margin-top: 10px;

    border: none;
    border-radius: 12px;

    background: linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );

    color: white;
    font-size: 15px;
    font-weight: 600;

    cursor: pointer;

    transition: .2s;
}

.button:hover:not(:disabled) {
    transform: translateY(-1px);

    box-shadow:
        0 8px 24px rgba(37,99,235,.35);
}

.button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.error {
    margin-bottom: 16px;
    padding: 12px;

    border-radius: 12px;

    background: rgba(239,68,68,.1);
    border: 1px solid rgba(239,68,68,.3);

    color: #f87171;
    font-size: 14px;
}
</style>
