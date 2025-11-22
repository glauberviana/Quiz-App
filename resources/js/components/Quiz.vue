<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../axios';

const router = useRouter();

// Estados do Jogo
const questions = ref([]);
const currentQuestionIndex = ref(0);
const selectedOption = ref(null);
const score = ref(0);
const loading = ref(true);
const quizFinished = ref(false);
const sendingResult = ref(false);

// Cronômetro
const startTime = ref(Date.now());
const elapsedTime = ref(0); // Em segundos
let timerInterval = null;

// Carregar Perguntas ao abrir a tela
onMounted(async () => {
    try {
        const response = await api.get('/questions');
        questions.value = response.data;
        startTimer();
    } catch (error) {
        alert('Erro ao carregar perguntas.');
        router.push('/');
    } finally {
        loading.value = false;
    }
});

// Limpar cronômetro ao sair da tela
onUnmounted(() => {
    clearInterval(timerInterval);
});

// Lógica do Cronômetro
const startTimer = () => {
    startTime.value = Date.now();
    timerInterval = setInterval(() => {
        const now = Date.now();
        elapsedTime.value = Math.floor((now - startTime.value) / 1000);
    }, 1000);
};

const formattedTime = computed(() => {
    const m = Math.floor(elapsedTime.value / 60).toString().padStart(2, '0');
    const s = (elapsedTime.value % 60).toString().padStart(2, '0');
    return `${m}:${s}`;
});

// Computada para pegar a pergunta atual facilmente
const currentQuestion = computed(() => {
    return questions.value[currentQuestionIndex.value];
});

// Avançar para a próxima pergunta
const nextQuestion = () => {
    // Verifica acerto
    if (selectedOption.value === currentQuestion.value.correct_option) {
        score.value++;
    }

    selectedOption.value = null; // Reseta seleção

    // Se tem mais perguntas, avança. Se não, finaliza.
    if (currentQuestionIndex.value < questions.value.length - 1) {
        currentQuestionIndex.value++;
    } else {
        finishQuiz();
    }
};

// Finalizar e Salvar no Banco
const finishQuiz = async () => {
    clearInterval(timerInterval); // Para o tempo
    quizFinished.value = true;
    sendingResult.value = true;

    try {
        await api.post('/results', {
            score: score.value,
            total_questions: questions.value.length,
            time_taken: elapsedTime.value
        });
    } catch (error) {
        console.error('Erro ao salvar resultado', error);
    } finally {
        sendingResult.value = false;
    }
};

const goHome = () => {
    router.push('/');
};
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        
        <div v-if="loading" class="text-xl text-gray-600 font-semibold animate-pulse">
            Carregando perguntas...
        </div>

        <div v-else-if="quizFinished" class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full text-center">
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Quiz Finalizado!</h2>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-blue-50 p-4 rounded border border-blue-100">
                    <p class="text-sm text-gray-500 uppercase">Acertos</p>
                    <p class="text-3xl font-bold text-blue-600">{{ score }} / {{ questions.length }}</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded border border-yellow-100">
                    <p class="text-sm text-gray-500 uppercase">Tempo</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ formattedTime }}</p>
                </div>
            </div>

            <p v-if="sendingResult" class="text-sm text-gray-400 mb-4">Salvando seu ranking...</p>
            <p v-else class="text-sm text-green-600 mb-6 font-semibold">Resultado salvo com sucesso!</p>

            <button @click="goHome" class="w-full bg-gray-800 text-white py-3 rounded-lg hover:bg-gray-900 transition">
                Voltar ao Ranking
            </button>
        </div>

        <div v-else class="bg-white rounded-lg shadow-lg max-w-2xl w-full overflow-hidden">
            
            <div class="bg-blue-600 px-6 py-4 flex justify-between items-center text-white">
                <span class="font-semibold">Questão {{ currentQuestionIndex + 1 }} de {{ questions.length }}</span>
                <div class="bg-blue-800 px-3 py-1 rounded text-sm font-mono">
                    ⏱ {{ formattedTime }}
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6 leading-relaxed">
                    {{ currentQuestion.statement }}
                </h2>

                <div class="space-y-3">
                    <div 
                        v-for="(option, index) in currentQuestion.options" 
                        :key="index"
                        @click="selectedOption = option"
                        class="cursor-pointer p-4 rounded-lg border-2 transition-all flex items-center"
                        :class="selectedOption === option 
                            ? 'border-blue-500 bg-blue-50 text-blue-800' 
                            : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'"
                    >
                        <div class="w-6 h-6 rounded-full border-2 mr-3 flex items-center justify-center"
                             :class="selectedOption === option ? 'border-blue-500' : 'border-gray-300'">
                            <div v-if="selectedOption === option" class="w-3 h-3 bg-blue-500 rounded-full"></div>
                        </div>
                        <span class="font-medium">{{ option }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                <button 
                    @click="nextQuestion" 
                    :disabled="!selectedOption"
                    class="px-6 py-2 rounded-lg font-semibold transition-colors"
                    :class="selectedOption 
                        ? 'bg-blue-600 text-white hover:bg-blue-700 shadow-md' 
                        : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                >
                    {{ currentQuestionIndex === questions.length - 1 ? 'Finalizar Quiz' : 'Próxima Pergunta' }}
                </button>
            </div>
        </div>
    </div>
</template>