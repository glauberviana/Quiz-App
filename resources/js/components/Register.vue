<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const router = useRouter();

const form = ref({
    name: '',
    email: '',
    password: ''
});

const handleRegister = async () => {
    try {
        await authStore.register(form.value);
        router.push('/'); // Redireciona para o Dashboard
    } catch (error) {
        alert('Erro ao registrar. Verifique os dados.');
    }
};
</script>

<template>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md p-8 space-y-6 bg-white rounded shadow-md">
            <h2 class="text-2xl font-bold text-center text-gray-900">Criar Conta</h2>
            
            <form @submit.prevent="handleRegister" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nome</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        required 
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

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
                    <label class="block text-sm font-medium text-gray-700">Senha (Min 6 caracteres)</label>
                    <input 
                        v-model="form.password" 
                        type="password" 
                        required 
                        minlength="6"
                        class="w-full px-3 py-2 mt-1 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <button 
                    type="submit" 
                    class="w-full px-4 py-2 text-white bg-green-600 rounded hover:bg-green-700"
                >
                    Cadastrar
                </button>
            </form>

            <p class="text-sm text-center text-gray-600">
                Já tem conta? 
                <router-link to="/login" class="text-blue-600 hover:underline">Fazer Login</router-link>
            </p>
        </div>
    </div>
</template>