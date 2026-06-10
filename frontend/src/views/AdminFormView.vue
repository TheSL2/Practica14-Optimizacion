<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const form = reactive({ nombre: '', precio: '', stock: '' })
const imagen = ref(null)
const preview = ref(null)
const cargando = ref(false)
const mensajeExito = ref('')
const errorFormulario = ref('')

const route = useRoute()
const router = useRouter()
const esEdicion = ref(false)
onMounted(async () => {
  if (route.params.id) {
    esEdicion.value = true
    try {
      cargando.value = true
      const respuesta = await axios.get(`http://localhost:8000/api/productos/${route.params.id}`)
      const prod = respuesta.data.data || respuesta.data
      
      form.nombre = prod.nombre
      form.precio = prod.precio
      form.stock = prod.stock
      if (prod.imagen_url) {
        preview.value = prod.imagen_url
      }
    } catch (error) {
      errorFormulario.value = 'No se pudo cargar la información del producto.'
    } finally {
      cargando.value = false
    }
  }
})

const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return

  if (!file.type.startsWith('image/')) {
    errorFormulario.value = 'Por favor, selecciona un archivo de imagen válido (PNG, JPG, WEBP).'
    return
  }
  
  errorFormulario.value = ''
  imagen.value = file
  preview.value = URL.createObjectURL(file)
}

const guardar = async () => {
  if (parseFloat(form.precio) <= 0 || parseInt(form.stock) < 0) {
    errorFormulario.value = 'El precio debe ser mayor a 0 y el stock no puede ser negativo.'
    return
  }

  try {
    errorFormulario.value = ''

    const fd = new FormData()
    fd.append('nombre', form.nombre)
    fd.append('precio', form.precio)
    fd.append('stock', form.stock)
    
    if (imagen.value) {
      fd.append('imagen', imagen.value)
    }

    let url = 'http://localhost:8000/api/productos'
    
    if (esEdicion.value) {
      url = `http://localhost:8000/api/productos/${route.params.id}`
      fd.append('_method', 'PUT')
    }

    await axios.post(url, fd, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })

    mensajeExito.value = esEdicion.value ? '¡Producto actualizado con éxito!' : '¡Producto guardado exitosamente con su imagen!'
    
    form.nombre = ''; form.precio = ''; form.stock = ''
    imagen.value = null; preview.value = null
    
    setTimeout(() => {
      mensajeExito.value = ''

    }, 3000)
    
  } catch (error) {
    console.error(error)
    errorFormulario.value = error.response?.data?.message || 'Ocurrió un error al procesar el producto.'
  } finally {
  }
}
</script>

<template>
  <div class="form-container">
    <h2>{{ esEdicion ? 'Editar Producto existente' : 'Agregar Nuevo Producto' }}</h2>
    
    <div v-if="mensajeExito" class="alert alert-success">{{ mensajeExito }}</div>
    <div v-if="errorFormulario" class="alert alert-danger">{{ errorFormulario }}</div>

    <form @submit.prevent="guardar"> <div class="field">
        <label>Nombre del Producto:</label>
        <input v-model="form.nombre" placeholder="Nombre del producto" required /> </div>

      <div class="field">
        <label>Precio ($):</label>
        <input v-model="form.precio" type="number" step="0.01" placeholder="Precio" required /> </div>

      <div class="field">
        <label>Stock Disponible:</label>
        <input v-model="form.stock" type="number" placeholder="Stock Disponible" required />
      </div>
      
      <div v-if="preview" class="image-preview"> 
        <p>Vista previa:</p>
        <img :src="preview" alt="Preview" class="img-fluid" /> </div>

      <div class="field">
        <label>Imagen de Portada:</label>
        <input type="file" accept="image/*" @change="onImageChange" /> </div>

      <button type="submit" class="btn-submit" :disabled="cargando"> <span v-if="cargando" class="spinner-inline"></span>
        {{ cargando ? 'Guardando en la API...' : (esEdicion ? 'Actualizar Producto' : 'Guardar Producto') }} </button> </form>
  </div>
</template>

<style scoped>
.form-container { max-width: 500px; margin: 30px auto; padding: 25px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: sans-serif; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
h2 { color: #1e293b; margin-top: 0; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
form { display: flex; flex-direction: column; gap: 15px; }
.field { display: flex; flex-direction: column; gap: 6px; }
label { font-weight: 600; color: #475569; font-size: 0.9rem; }
input { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; }
input:focus { border-color: #3b82f6; outline: none; }

/* Estilos de las alertas visuales */
.alert { padding: 12px; border-radius: 6px; font-weight: bold; font-size: 0.9rem; margin-bottom: 10px; }
.alert-success { background-color: #d1fae5; color: #065f46; border: 1px solid #10b981; }
.alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }

.image-preview { text-align: center; border: 1px dashed #cbd5e1; padding: 10px; border-radius: 6px; background: #f8fafc; }
.image-preview p { margin: 0 0 8px 0; font-size: 0.85rem; color: #64748b; }
.img-fluid { max-width: 100%; max-height: 150px; object-fit: contain; border-radius: 6px; }

/* Botón con Spinner integrado */
.btn-submit { background-color: #10b981; color: white; padding: 12px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 1rem; }
.btn-submit:hover { background-color: #059669; }
.btn-submit:disabled { background-color: #a7f3d0; cursor: not-allowed; }

.spinner-inline { width: 16px; height: 16px; border: 2px solid #ffffff; border-top-color: transparent; border-radius: 50%; animation: spin 0.6s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>