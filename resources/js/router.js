import { createRouter, createWebHistory } from 'vue-router'

import LoginView from '@/views/LoginView.vue'
import DeviceDashboardView from '@/views/DeviceDashboardView.vue'
import NotFoundView from "./views/NotFoundView.vue";

async function logoutAndRedirect() {
    const token = localStorage.getItem('token')

    if (token) {
        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: 'application/json',
                },
            })
        } catch (e) {
            // ignorujeme chyby, token smažeme stejně
        }
    }

    localStorage.removeItem('token')

    return '/login'
}

const routes = [
    {
        path: '/login',
        name: 'login',
        component: LoginView,
    },
    {
        path: '/logout',
        name: 'logout',
        beforeEnter: logoutAndRedirect,
    },
    {
        path: '/',
        name: 'dashboard',
        component: DeviceDashboardView,
        meta: {
            requiresAuth: true,
        }
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: NotFoundView,
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to) => {
    const token = localStorage.getItem('token')

    if (to.meta.requiresAuth && !token) {
        return '/login'
    }

    if (to.path === '/login' && token) {
        return '/'
    }
})

export default router
