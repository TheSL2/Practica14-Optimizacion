<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  const exito = await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="admin-layout">
    <aside class="sidebar">
      <div class="user-info">
        <div class="avatar">👤</div>
        <h3>{{ authStore.user?.name || 'Administrador' }}</h3>
        <p class="user-email">{{ authStore.user?.email }}</p>
      </div>

      <nav class="sidebar-nav">
        <router-link to="/admin" exact-active-class="active-link">
          Panel de Inicio
        </router-link>
        <router-link to="/admin/productos" active-class="active-link">
          Gestionar Productos
        </router-link>
        <router-link to="/admin/nuevo" active-class="active-link">
          Añadir Producto
        </router-link>
        <router-link to="/">
          Ir a la Tienda Pública
        </router-link>
      </nav>

      <div class="sidebar-footer">
        <button @click="handleLogout" class="btn-logout">Cerrar Sesión</button>
      </div>
    </aside>

    <main class="admin-main">
      <header class="admin-topbar">
        <h2>Panel de Control Administrativo</h2>
      </header>
      
      <section class="admin-content">
        <router-view></router-view>
      </section>
    </main>
  </div>
</template>

<style scoped>
.admin-layout { display: flex; min-height: 100vh; font-family: sans-serif; background: #f1f5f9; }
.sidebar { width: 260px; background: #1e293b; color: white; display: flex; flex-direction: column; padding: 20px 0; box-shadow: 2px 0 5px rgba(0,0,0,0.05); }
.user-info { padding: 0 20px 20px 20px; border-bottom: 1px solid #334155; text-align: center; }
.avatar { font-size: 2.5rem; margin-bottom: 10px; }
.user-info h3 { margin: 0; font-size: 1.1rem; color: #f8fafc; }
.user-email { margin: 4px 0 0 0; font-size: 0.85rem; color: #94a3b8; }
.sidebar-nav { display: flex; flex-direction: column; gap: 5px; padding: 20px; flex-grow: 1; }
.sidebar-nav a { color: #cbd5e1; text-decoration: none; padding: 12px 15px; border-radius: 6px; font-weight: 500; transition: all 0.2s; }
.sidebar-nav a:hover { background: #334155; color: white; }
.active-link { background: #3b82f6 !important; color: white !important; }
.sidebar-footer { padding: 20px; border-top: 1px solid #334155; }
.btn-logout { width: 100%; background: #ef4444; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; }
.btn-logout:hover { background: #dc2626; }
.admin-main { flex-grow: 1; display: flex; flex-direction: column; }
.admin-topbar { background: white; padding: 15px 30px; border-bottom: 1px solid #e2e8f0; }
.admin-topbar h2 { margin: 0; font-size: 1.3rem; color: #334155; }
.admin-content { padding: 30px; flex-grow: 1; overflow-y: auto; }
</style>