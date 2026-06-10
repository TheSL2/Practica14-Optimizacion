<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const form = ref({
    nombre: '',
    descripcion: '',
    precio: 0,
    stock: 0,
    imagen: null,
    categoria_id: ''
})

const preview = ref(null)
const categorias = ref([])

onMounted(async () => {
    try {
        const { data } = await axios.get('http://localhost:8000/api/categorias')
        categorias.value = data.data
    } catch (error) {
        console.error("Error al cargar categorías:", error)
    }
})

const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  form.value.imagen = file
  preview.value = URL.createObjectURL(file)
}

const guardarProducto = async () => {
  if (!form.value.categoria_id) {
    alert('Por favor, selecciona una categoría para el producto.')
    return
  }

  try {
    const fd = new FormData()
    fd.append('nombre', form.value.nombre)
    fd.append('descripcion', form.value.descripcion)
    fd.append('precio', form.value.precio)
    fd.append('stock', form.value.stock)
    fd.append('categoria_id', form.value.categoria_id)
    
    if (form.value.imagen) {
      fd.append('imagen', form.value.imagen)
    }

    await axios.post('http://localhost:8000/api/productos', fd, {
      headers: {
        'Content-Type': 'multipart/form-data',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })

    alert('¡Producto creado con éxito con su categoría e imagen!')
    router.push('/admin/productos')
  } catch (error) {
    console.error(error)
    alert('Error al guardar el producto. Revisa la consola.')
  }
}
</script>

<template>
  <div class="form-wrapper">
    <h2>Registrar Nuevo Producto en Inventario</h2>
    
    <form @submit.prevent="guardarProducto" class="custom-form">
      
      <div class="form-group">
        <label>Categoría del Producto:</label>
        <select v-model="form.categoria_id" class="form-select" required>
          <option value="" disabled>-- Selecciona una categoría --</option>
          <option 
            v-for="cat in categorias" 
            :key="cat.id" 
            :value="cat.id"
          >
            {{ cat.nombre }}
          </option>
        </select>
      </div>
      
      <div class="form-group">
        <label>Nombre del Producto:</label>
        <input v-model="form.nombre" type="text" placeholder="Ej. Laptop Asus" required   />
      </div>

      <div class="form-group">
        <label>Descripción:</label>
        <textarea v-model="form.descripcion" placeholder="Detalles del producto..."></textarea>
      </div>

      <div class="form-group">
        <label>Precio ($):</label>
        <input v-model="form.precio" type="number" step="0.01" required />
      </div>

      <div class="form-group">
        <label>Stock Inicial:</label>
        <input v-model="form.stock" type="number" required />
      </div>

      <div class="form-group">
        <label>Imagen del Producto:</label>
        <input type="file" accept="image/*" @change="onImageChange" class="file-control" />
        
        <div v-if="preview" class="image-preview-box">
          <p>Vista previa de la portada:</p>
          <img :src="preview" alt="Preview" />
        </div>
      </div>

      <button type="submit" class="btn-submit-form">
        Guardar e Ir al Inventario
      </button>
    </form>
  </div>
</template>

<style scoped>
.form-wrapper { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
h2 { color: #1e293b; font-size: 1.3rem; margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.custom-form { display: flex; flex-direction: column; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-weight: bold; color: #475569; font-size: 0.9rem; }
.form-group input[type="text"], 
.form-group input[type="number"], 
.form-group textarea,
.form-select { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box; }
.form-group textarea { resize: vertical; min-height: 80px; }
.file-control { padding: 8px; border: 1px dashed #cbd5e1; background: #f8fafc; border-radius: 6px; cursor: pointer; }
.image-preview-box { margin-top: 12px; text-align: center; font-size: 0.8rem; color: #64748b; }
.image-preview-box img { max-height: 120px; border-radius: 6px; border: 1px solid #e2e8f0; margin-top: 5px; }
.btn-submit-form { background-color: #10b981; color: white; padding: 12px; border: none; border-radius: 6px; font-weight: bold; font-size: 1rem; cursor: pointer; margin-top: 10px; transition: background 0.2s; }
.btn-submit-form:hover { background-color: #059669; }
</style>