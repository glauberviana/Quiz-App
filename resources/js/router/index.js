import { createRouter, createWebHistory } from 'vue-router';
import Home from '../components/Home.vue';
import Login from '../components/Login.vue';
import Register from '../components/Register.vue';
import Quiz from '../components/Quiz.vue'; // <--- Importe isso no topo
import { useAuthStore } from '../stores/auth';

const routes = [
    { 
        path: '/', 
        component: Home, 
        name: 'home',
        meta: { requiresAuth: true }
    },
    { 
        path: '/login', 
        component: Login, 
        name: 'login' 
    },
    { 
        path: '/register', 
        component: Register, 
        name: 'register' 
    },
    { 
        path: '/quiz', 
        component: Quiz, 
        name: 'quiz',
        meta: { requiresAuth: true } // Protege para só quem tá logado jogar
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Middleware de navegação (Proteção de rotas)
router.beforeEach((to, from, next) => {
    const authStore = useAuthStore();
    
    // Se a rota precisa de autenticação e o usuário NÃO está logado
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next('/login'); // Manda pro login
    } else {
        next(); // Segue normal
    }
});

export default router;