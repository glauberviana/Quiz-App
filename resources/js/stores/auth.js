import { defineStore } from 'pinia';
import api from '../axios'; // Importa o axios que configuramos acima

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('auth_token') || null,
    }),

    getters: {
        isAuthenticated: (state) => !!state.token, // Retorna true se tiver token
    },

    actions: {
        // Ação de Login
        async login(credentials) {
            try {
                // 1. Faz a requisição para a API Laravel
                const response = await api.post('/login', credentials);
                
                // 2. Salva o token e o usuário na memória
                this.token = response.data.access_token;
                this.user = response.data.user;

                // 3. Salva no LocalStorage para não perder se atualizar a página
                localStorage.setItem('auth_token', this.token);
                
                return true; // Login sucesso
            } catch (error) {
                console.error('Erro no login:', error.response?.data?.message);
                throw error;
            }
        },

        // Ação de Registro
        async register(userData) {
            try {
                const response = await api.post('/register', userData);
                
                // Já loga o usuário direto após registrar
                this.token = response.data.access_token;
                this.user = response.data.user;
                localStorage.setItem('auth_token', this.token);
                
                return true;
            } catch (error) {
                throw error;
            }
        },

        // Ação de Logout
        async logout() {
            try {
                await api.post('/logout');
            } catch (error) {
                // Mesmo se der erro na API, limpamos o front
            } finally {
                this.user = null;
                this.token = null;
                localStorage.removeItem('auth_token');
            }
        },

        // Verificar se o token ainda é válido (carregar usuário ao abrir o site)
        async checkAuth() {
            if (!this.token) return;
            
            try {
                const response = await api.get('/me');
                this.user = response.data;
            } catch (error) {
                // Se der erro (token expirado), faz logout
                this.logout();
            }
        }
    }
});