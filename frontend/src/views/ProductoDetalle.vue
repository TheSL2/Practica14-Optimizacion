<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const props = defineProps({
  id: {
    type: String,
    required: true
  }
})

const router = useRouter()
const producto = ref(null)
const cargando = ref(true)
const errorMsg = ref(null)

onMounted(async () => {
  try {
    const response = await axios.get(`http://localhost:8000/api/productos/${props.id}`)
    producto.value = response.data
  } catch (error) {
    console.error('Error al cargar el producto:', error)
    errorMsg.value = 'No se pudo encontrar el producto solicitado.'
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <div class="detalle-container">
    <div v-if="cargando" class="loading">Cargando información del producto...</div>

    <div v-else-if="errorMsg" class="error-box">
      <p> {{ errorMsg }}</p>
      <button @click="router.back()" class="btn-back">Volver al catálogo</button>
    </div>

    <div v-else-if="producto" class="product-detail-card">
      <h2>✨ Detalle del Producto</h2>
      <hr />
      
      <div class="detail-body">
        <h3>{{ producto.nombre }}</h3>
        <p class="description"><strong>Descripción:</strong> {{ producto.descripcion }}</p>
        <p class="precio"><strong>Precio:</strong> ${{ producto.precio }}</p>
        <p class="stock"><strong>Stock disponible:</strong> {{ producto.stock }} unidades</p>
      </div>

      <button @click="router.back()" class="btn-back">
        Volver al catálogo
      </button>
    </div>
  </div>
</template>

<style scoped>
.detalle-container { max-width: 600px; margin: 40px auto; padding: 20px; font-family: sans-serif; }
.product-detail-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
h2 { color: #1e293b; margin-top: 0; }
hr { border: 0; border-top: 2px solid #f1f5f9; margin: 15px 0 25px 0; }
h3 { font-size: 1.8rem; color: #334155; margin: 0 0 15px 0; }
p { font-size: 1.05rem; color: #475569; margin: 10px 0; line-height: 1.5; }
.precio { font-size: 1.4rem; color: #10b981; font-weight: bold; }
.stock { color: #64748b; }
.btn-back { display: inline-block; background: #64748b; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; font-size: 1rem; cursor: pointer; margin-top: 20px; transition: background 0.2s; }
.btn-back:hover { background: #475569; }
.loading, .error-box { text-align: center; color: #64748b; font-style: italic; padding: 40px 0; }
.error-box { color: #ef4444; }
</style>