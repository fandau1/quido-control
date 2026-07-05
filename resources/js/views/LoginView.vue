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
    min-height: 100dvh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #121212;
    color: #e5e5e5;
    font-family: system-ui, sans-serif;
}

.login-card {
    width: 100%;
    max-width: 380px;
    padding: 40px;
    background: #1f1f1f;
    border: 1px solid #3a3a3a;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
}

.logo {
    width: 64px;
    height: 64px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #54984d;
    font-size: 32px;
    box-shadow: 0 8px 24px rgba(84, 152, 77, 0.3);
}

h1 {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #e5e5e5;
}

.subtitle {
    text-align: center;
    color: #888;
    margin-bottom: 32px;
    font-size: 14px;
}

.input {
    width: 100%;
    padding: 12px 16px;
    margin-bottom: 12px;
    background: #242424;
    border: 1px solid #3a3a3a;
    border-radius: 10px;
    color: #e5e5e5;
    font-size: 15px;
    transition: all 0.2s ease;
}

.input:focus {
    outline: none;
    border-color: #54984d;
    box-shadow: 0 0 0 3px rgba(84, 152, 77, 0.15);
}

.input::placeholder {
    color: #666;
}

.button {
    width: 100%;
    padding: 12px;
    margin-top: 16px;
    border: none;
    border-radius: 10px;
    background: #54984d;
    color: white;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.button:hover:not(:disabled) {
    background: #62b356;
    box-shadow: 0 8px 24px rgba(84, 152, 77, 0.3);
}

.button:active:not(:disabled) {
    transform: scale(0.98);
}

.button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.error {
    margin-bottom: 16px;
    padding: 12px;
    border-radius: 10px;
    background: rgba(255, 112, 112, 0.1);
    border: 1px solid rgba(255, 112, 112, 0.3);
    color: #ff7070;
    font-size: 14px;
}
</style>
