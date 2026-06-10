<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const productos = ref([])

const obtenerProductos = async () => {
  try {
    const respuesta = await axios.get('/api/productos')
    productos.value = respuesta.data.data || respuesta.data
  } catch (error) {
    console.error('Error al cargar productos:', error)
  }
}

onMounted(() => {
  obtenerProductos()
})
</script>

<template>
  <div>
    <h2>Lista de Productos</h2>
    <ul>
      <li v-for="prod in productos" :key="prod.id">
        {{ prod.nombre }} - ${{ prod.precio }}
      </li>
    </ul>
  </div>
</template>