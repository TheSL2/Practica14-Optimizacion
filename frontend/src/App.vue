<script setup>
import Navbar from './components/NavBar.vue'
import { RouterView } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import AdminNotificaciones from './components/AdminNotificaciones.vue'

const auth = useAuthStore()
</script>

<template>
  <div class="app-container">
    <Navbar />

    <main class="contenido-principal">
      <RouterView />
    </main>

    <AdminNotificaciones v-if="auth.user?.rol === 'admin'" />
  </div>
</template>

<style>
body {
  margin: 0;
  padding: 0;
  background-color: #ffffff;
}
.contenido-principal {
  padding: 20px;
}
</style>

<style>
.container { max-width: 500px; margin: 50px auto; font-family: sans-serif; padding: 20px; }
.auth-container { background: #f8fafc; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0; }
input { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
button { width: 100%; padding: 10px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
button:disabled { background: #93c5fd; }
.error { color: #ef4444; background: #fef2f2; padding: 10px; border-radius: 4px; font-weight: bold; }
.navbar { display: flex; justify-content: space-between; background: #1e293b; color: white; padding: 15px; margin-bottom: 20px; border-radius: 6px; align-items: center; }
.btn-logout { width: auto; background: #ef4444; padding: 6px 12px; }
.card { background: #f1f5f9; padding: 15px; border-radius: 6px; border-left: 4px solid #3b82f6; }
</style>