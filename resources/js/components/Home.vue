<script setup>
import { ref, onMounted, computed } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';
import api from '../axios';

const authStore = useAuthStore();
const router = useRouter();
const ranking = ref([]);
const loading = ref(true);

// Formatar tempo (segundos -> mm:ss)
const formatTime = (seconds) => {
    const m = Math.floor(seconds / 60).toString().padStart(2, '0');
    const s = (seconds % 60).toString().padStart(2, '0');
    return `${m}:${s}`;
};

// Buscar ranking ao carregar a página
onMounted(async () => {
    try {
        const response = await api.get('/ranking');
        ranking.value = response.data;
    } catch (error) {
        console.error('Erro ao carregar ranking', error);
    } finally {
        loading.value = false;
    }
});

const handleLogout = async () => {
    await authStore.logout();
    router.push('/login');
};

const startQuiz = () => {
    router.push('/quiz');
};
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow">
            <div class="container px-6 py-4 mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold text-black-600">QuizDev</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Olá, <strong>{{ authStore.user?.name }}</strong></span>
                    <button @click="handleLogout" class="text-sm text-red-600 hover:underline">Sair</button>
                </div>
            </div>
        </nav>

        <main class="container px-6 py-8 mx-auto">
            <div class="flex flex-col items-center justify-center p-8 text-center">
                <h2 class="text-2xl font-bold mb-2">Pronto para testar seu conhecimento?</h2>
                <p class="text-gray-500 mb-6">Você terá 10 perguntas aleatórias sobre desenvolvimento web.</p>
                <button 
                    @click="startQuiz"
                    class="px-8 py-3 text-lg font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-700 transition shadow-lg hover:shadow-xl"
                >
                    Iniciar Quiz Agora
                </button>
            </div>

            <div class="bg-white rounded-lg shadow-[0_2px_2px_rgba(0,0,0,0.30)] overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-800">Melhores Resultados</h3>
                </div>
                
                <div v-if="loading" class="p-6 text-center text-gray-500">
                    Carregando ranking...
                </div>

                <table v-else class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Posição</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuário</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acertos</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-if="ranking.length === 0">
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Nenhum resultado ainda. Seja o primeiro!</td>
                        </tr>
                        <tr v-for="(item, index) in ranking" :key="item.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-500">#{{ index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ item.user.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-green-600 font-bold">{{ item.score }} / {{ item.total_questions }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ formatTime(item.time_taken) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-400 text-sm">
                                {{ new Date(item.created_at).toLocaleDateString('pt-BR') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</template>