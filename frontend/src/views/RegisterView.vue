<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')

const unRegistro = async () => {
  const exito = await authStore.register({
    name: name.value,
    email: email.value,
    password: password.value,
    password_confirmation: password_confirmation.value
  })
  if (exito) {
    alert('¡Cuenta creada con éxito! Ahora puedes iniciar sesión.')
    router.push('/login')
  }
}
</script>

<template>
  <div class="auth-container">
    <h2>Registro de Usuario</h2>
    <p v-if="authStore.errorMessage" class="error">{{ authStore.errorMessage }}</p>
    
    <form @submit.prevent="unRegistro">
      <input type="text" v-model="name" placeholder="Nombre completo" required />
      <input type="email" v-model="email" placeholder="Correo electrónico" required />
      <input type="password" v-model="password" placeholder="Contraseña (mín. 8 caracteres)" required />
      <input type="password" v-model="password_confirmation" placeholder="Confirmar contraseña" required />
      
      <button type="submit" :disabled="authStore.loading">
        {{ authStore.loading ? 'Registrando...' : 'Crear Cuenta' }}
      </button>
    </form>
    <p>¿Ya tienes cuenta? <router-link to="/login">Inicia sesión</router-link></p>
  </div>
</template>