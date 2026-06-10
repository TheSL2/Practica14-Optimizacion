<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import NavBar from '../components/NavBar.vue'

const authStore = useAuthStore()

onMounted(() => {
  authStore.fetchUser()
})
</script>

<template>
  <div>
    <NavBar />
    
    <div class="dashboard-content">
      <h2>Panel de Control (Dashboard)</h2>
      <p>Bienvenido al sistema seguro.</p>
      
      <div v-if="authStore.user" class="card">
        <p><strong>Usuario:</strong> {{ authStore.user.name }}</p>
        <p><strong>Email:</strong> {{ authStore.user.email }}</p>
        <p><strong>ID de cuenta:</strong> {{ authStore.user.id }}</p>
      </div>
      <p v-else>Cargando información del perfil...</p>
    </div>
  </div>
</template>