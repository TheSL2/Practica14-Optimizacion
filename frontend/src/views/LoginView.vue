<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/auth'
import { useRouter, useRoute } from 'vue-router' 

const authStore = useAuthStore()
const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')
const error = ref('')

const handleLogin = async () => {
  error.value = ''
  
  try {
    await axios.get('http://localhost:8000/sanctum/csrf-cookie')

    const exito = await authStore.login({
      email: email.value,
      password: password.value
    })
    
    if (exito) {
      const redireccionSegura = route.query.redirect || '/admin'
      router.push(redireccionSegura)
    } else {
      error.value = 'Credenciales incorrectas, intenta de nuevo.'
    }
  } catch (err) {
    console.error('Error en el proceso de Login:', err)
    error.value = 'Error de conexión con el servidor de Laravel.'
  }
}
</script>

<template>
  <div class="auth-container">
    <h2>Iniciar Sesión</h2>
    <p v-if="authStore.errorMessage" class="error">{{ authStore.errorMessage }}</p>
    
    <form @submit.prevent="handleLogin">
      
      <input v-model="email" type="email" placeholder="usuario@gmail.com" required />
      <input v-model="password" type="password" placeholder="••••••••" required />
      
      <button type="submit" class="btn-ingresar">Ingresar</button>
      
    </form>

    <p v-if="error" style="color: red; text-align: center; margin-top: 15px;">{{ error }}</p>
    <p>¿No tienes cuenta? <router-link to="/register">Regístrate aquí</router-link></p>
  </div>
</template>