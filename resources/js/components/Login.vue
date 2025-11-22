<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();

const form = ref({
    email: '',
    password: ''
});

const errorMessage = ref('');

const handleLogin = async () => {
    errorMessage.value = ''; // Limpa erros anteriores
    try {
        await authStore.login(form.value);
        router.push('/'); // Redireciona para a Home/Dashboard após login
    } catch (error) {
        errorMessage.value = 'E-mail ou senha incorretos.';
    }
};
</script>

<template>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md p-8 space-y-6 bg-white rounded shadow-md">
            <h2 class="text-2xl font-bold text-center text-gray-900">Entrar no Quiz</h2>
            
            <form @submit.prevent="handleLogin" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">E-mail</label>
                    <input 
                        v-model="form.email" 
                        type="email" 
                        required 
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Senha</label>
                    <input 
                        v-model="form.password" 
                        type="password" 
                        required 
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div v-if="errorMessage" class="text-sm text-red-600">
                    {{ errorMessage }}
                </div>

                <button 
                    type="submit" 
                    class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700"
                >
                    Entrar
                </button>
            </form>

            <p class="text-sm text-center text-gray-600">
                Não tem uma conta? 
                <router-link to="/register" class="text-blue-600 hover:underline">Registre-se</router-link>
            </p>
        </div>
    </div>
</template>