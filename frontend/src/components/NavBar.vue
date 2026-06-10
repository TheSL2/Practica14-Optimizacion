<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'
import CartIcon from '../components/CartIcon.vue' 

const authStore = useAuthStore()
const router = useRouter()

const salir = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <nav class="navbar">
    <div class="user-section">
      <router-link to="/" class="nav-link">Inicio</router-link>
      <router-link to="/catalogo" class="nav-link">Catálogo</router-link>

      <span v-if="authStore.user" style="margin-left: 15px; color: #cbd5e1;">
        | Hola, <strong>{{ authStore.user.name }}</strong>
        
        <router-link to="/admin/productos" class="nav-link admin-link">
          ⚙️ Administrar Productos
        </router-link>
      </span>
    </div>

    <div class="nav-actions">
      <CartIcon />

      <button v-if="authStore.user" @click="salir" class="btn-logout">
        Cerrar Sesión
      </button>
    </div>
  </nav>
</template>

<style scoped>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  background-color: #1e293b;
  color: white;
}

.nav-link {
  color: #cbd5e1;
  text-decoration: none;
  margin-right: 15px;
  font-weight: 500;
}
.nav-link:hover {
  color: white;
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 20px;
}

.btn-logout {
  background-color: #ef4444;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}
.btn-logout:hover {
  background-color: #dc2626;
}
</style>