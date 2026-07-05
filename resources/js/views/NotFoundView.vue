<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()
</script>

<template>
    <div class="error-page">
        <div class="code">404</div>

        <h1>Stránka nebyla nalezena</h1>

        <p>
            Požadovaná stránka neexistuje nebo byla přesunuta.
        </p>

        <button class="btn" @click="router.push('/')">
            Zpět na hlavní obrazovku
        </button>
    </div>
</template>

<style scoped>
.error-page {
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
    justify-content: center;   /* horizontálně */
    align-items: center;       /* vertikálně */
    text-align: center;
}

.code {
    font-size: 96px;
    font-weight: bold;
    color: #54984D;
}

h1 {
    margin-top: 10px;
    margin-bottom: 10px;
}

p {
    color: #888;
    margin-bottom: 30px;
}

.btn {
    padding: 12px 20px;
    border-radius: 12px;
    border: 1px solid #54984D;
    background: transparent;
    color: #54984D;
}
</style>
