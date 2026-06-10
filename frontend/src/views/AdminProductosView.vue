<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/auth'

const productos = ref([])
const cargando = ref(true)
const authStore = useAuthStore()

const obtenerProductos = async () => {
  try {
    cargando.value = true
    const respuesta = await axios.get('http://localhost:8000/api/productos')
    productos.value = respuesta.data.data || respuesta.data
  } catch (error) {
    console.error('Error al cargar productos:', error)
  } finally {
    cargando.value = false
  }
}

const eliminarProducto = async (id) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este producto permanentemente?')) return

  try {
    await axios.delete(`http://localhost:8000/api/productos/${id}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    alert('Producto eliminado con éxito')

    productos.value = productos.value.filter(p => p.id !== id)
  } catch (error) {
    console.error('Error al eliminar:', error)
    alert('No se pudo eliminar el producto. Verifica tus permisos de administrador.')
  }
}

onMounted(async () => {
  await authStore.fetchUser()
  obtenerProductos()
})
</script>

<template>
  <div class="admin-container">
    <div class="admin-header">
  <h2>Panel de Administración - CRUD de Productos</h2>
  
  <pre style="background: #272822; color: #f92672; padding: 10px; border-radius: 5px; font-size: 0.8rem;">
    Permisos en Pinia: {{ authStore.permisos }}
  </pre>

  <router-link v-can="'crear-producto'" to="/admin/productos/nuevo" class="btn-create">
    + Agregar Nuevo Producto
  </router-link>
</div>

    <div v-if="authStore.user">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Miniatura (Paso 4.4)</th> 
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="prod in productos" :key="prod.id">
            <td>{{ prod.id }}</td>
            <td>
              <img 
                :src="prod.imagen_url || '/img/placeholder.png'" 
                :alt="prod.nombre" 
                class="thumbnail"
                @error="e => e.target.src = '/img/placeholder.png'"
              />
            </td>
            <td class="prod-name">{{ prod.nombre }}</td>
            <td>${{ parseFloat(prod.precio).toFixed(2) }}</td>
            <td>{{ prod.stock }} u.</td>
            
            <td class="actions-cell">
              <router-link v-can="'editar-producto'" :to="`/admin/productos/editar/${prod.id}`" class="btn-action btn-edit">
                Editar
              </router-link>

              <button v-can="'eliminar-producto'" @click="eliminarProducto(prod.id)" class="btn-action btn-delete">
                Eliminar
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    
    <div v-else class="loading-state">
      <div class="spinner"></div>
      <p>Validando permisos de seguridad...</p>
    </div>
  </div>
</template>

<style scoped>
.admin-container { max-width: 1000px; margin: 30px auto; padding: 20px; font-family: sans-serif; }
.admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
h2 { color: #1e293b; margin: 0; }
.btn-create { background-color: #3b82f6; color: white; padding: 10px 18px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 0.95rem; }
.btn-create:hover { background-color: #2563eb; }

.admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
.admin-table th, .admin-table td { padding: 14px; text-align: left; border-bottom: 1px solid #f1f5f9; }
.admin-table th { background-color: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
.prod-name { font-weight: bold; color: #1e293b; }

.thumbnail { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0; background-color: #f8fafc; }

.actions-cell { display: flex; gap: 10px; }
.btn-action { padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; cursor: pointer; text-decoration: none; border: none; display: inline-block; }
.btn-edit { background-color: #f59e0b; color: white; }
.btn-edit:hover { background-color: #d97706; }
.btn-delete { background-color: #ef4444; color: white; }
.btn-delete:hover { background-color: #dc2626; }
.empty-row { text-align: center; color: #94a3b8; padding: 30px; }

.loading-state { text-align: center; padding: 50px; color: #64748b; }
.spinner { width: 40px; height: 40px; border: 4px solid #e2e8f0; border-top-color: #3b82f6; border-radius: 50%; margin: 0 auto 15px; animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>