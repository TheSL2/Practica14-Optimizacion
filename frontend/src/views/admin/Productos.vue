<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '@/stores/auth'
import { useForm, useField } from 'vee-validate'
import { productoSchema } from '@/schemas/productoSchema'
import InputField from '@/components/InputField.vue'
const productos = ref([])
const cargando = ref(true)
const authStore = useAuthStore()
const { handleSubmit, errors, resetForm } = useForm({
  validationSchema: productoSchema
})
const { value: nombre } = useField('nombre')
const { value: precio } = useField('precio')
const { value: stock } = useField('stock')
const { value: descripcion } = useField('descripcion')
const erroresServidor = ref({})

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

const onSubmit = handleSubmit(async (values) => {
  try {
    erroresServidor.value = {}
  
    await axios.post('http://localhost:8000/api/productos', values, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })

    alert('Producto agregado con éxito')
    resetForm()
    obtenerProductos()
    
  } catch (error) {
    if (error.response?.status === 422) {
      erroresServidor.value = error.response.data.errors
    } else {
      console.error('Error al guardar:', error)
      alert('Hubo un error al procesar la solicitud.')
    }
  }
})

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
  }
}

onMounted(async () => {
  await authStore.fetchUser()
  obtenerProductos()
})
</script>

<template>
  <div class="admin-container">
    <h2>Panel de Administración - CRUD de Productos</h2>

    <form @submit.prevent="onSubmit" class="product-form" style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
      <h3>Agregar Nuevo Producto</h3>
      
      <InputField
        label="Nombre del Producto"
        name="nombre"
        v-model="nombre"
        :error="errors.nombre || erroresServidor.nombre?.[0]"
      />

      <InputField
        label="Precio"
        name="precio"
        type="number"
        v-model="precio"
        :error="errors.precio || erroresServidor.precio?.[0]"
      />

      <InputField
        label="Stock"
        name="stock"
        type="number"
        v-model="stock"
        :error="errors.stock || erroresServidor.stock?.[0]"
      />

      <InputField
        label="Descripción (Opcional)"
        name="descripcion"
        v-model="descripcion"
        :error="errors.descripcion || erroresServidor.descripcion?.[0]"
      />

      <button type="submit" class="btn-create" style="border: none; width: 100%; margin-top: 10px; cursor: pointer;">
        Guardar Producto
      </button>
    </form>

    <div v-if="authStore.user">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="prod in productos" :key="prod.id">
            <td>{{ prod.id }}</td>
            <td class="prod-name">{{ prod.nombre }}</td>
            <td>${{ parseFloat(prod.precio).toFixed(2) }}</td>
            <td>{{ prod.stock }} u.</td>
            <td class="actions-cell">
              <button 
                v-if="authStore.user?.rol === 'admin'" 
                @click="eliminarProducto(prod.id)" 
                class="btn-action btn-delete"
              >
                Eliminar
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
/* Tus estilos CSS se quedan exactamente como los tenías */
.admin-container { max-width: 1000px; margin: 30px auto; padding: 20px; font-family: sans-serif; }
h2, h3 { color: #1e293b; margin-top: 0; }
.btn-create { background-color: #3b82f6; color: white; padding: 12px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 0.95rem; }
.btn-create:hover { background-color: #2563eb; }
.admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
.admin-table th, .admin-table td { padding: 14px; text-align: left; border-bottom: 1px solid #f1f5f9; }
.admin-table th { background-color: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
.prod-name { font-weight: bold; color: #1e293b; }
.actions-cell { display: flex; gap: 10px; }
.btn-action { padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; cursor: pointer; border: none; }
.btn-delete { background-color: #ef4444; color: white; }
.btn-delete:hover { background-color: #dc2626; }
</style>