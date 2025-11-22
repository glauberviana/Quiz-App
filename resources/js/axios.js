import axios from 'axios';

// Cria uma instância personalizada do Axios
const api = axios.create({
    baseURL: 'http://127.0.0.1:8000/api', // URL da sua API Laravel
    withCredentials: true, // Importante para cookies/sessão (se usar sanctum com cookies)
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
});

// Interceptador: Antes de cada requisição, insere o Token se ele existir
api.interceptors.request.use(config => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

export default api;