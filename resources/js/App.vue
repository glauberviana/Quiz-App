<script setup>
import { onMounted } from 'vue';
import { useAuthStore } from './stores/auth';

const authStore = useAuthStore();

onMounted(() => {
    authStore.checkAuth();
});
</script>

<template>
  <div class="min-h-screen bg-gray-100 font-sans text-gray-900">
    <router-view></router-view> 
  </div>
</template>