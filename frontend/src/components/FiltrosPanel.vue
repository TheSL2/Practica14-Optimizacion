<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'

const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update:modelValue'])

const categorias = ref([])
const localFiltros = ref({ ...props.modelValue })

const txtBusqueda = ref(props.modelValue.busqueda)
let debounceTimeout = null

watch(txtBusqueda, (nuevoValor) => {
  clearTimeout(debounceTimeout)
  debounceTimeout = setTimeout(() => {
    localFiltros.value.busqueda = nuevoValor
    localFiltros.value.pagina = 1
  }, 300)
})

onMounted(async () => {
  try {
    const { data } = await axios.get('http://localhost:8000/api/categorias')
    categorias.value = data.data
  } catch (error) {
    console.error("Error al obtener categorías", error)
  }
})

watch(localFiltros, (nuevosFiltros) => {
  emit('update:modelValue', { ...nuevosFiltros })
}, { deep: true })

watch(() => props.modelValue, (externo) => {
  localFiltros.value = { ...externo }
  txtBusqueda.value = externo.busqueda
}, { deep: true })

const limpiarFiltros = () => {
  txtBusqueda.value = ''
  localFiltros.value = {
    busqueda: '',
    categoria: '',
    precio_min: '',
    precio_max: '',
    orden: 'nombre_az',
    pagina: 1
  }
}
</script>

<template>
  <div class="panel-filtros">
    <h3>Filtros de Búsqueda</h3>

    <div class="grupo-filtro">
      <label>Buscar Producto:</label>
      <input type="text" v-model="txtBusqueda" placeholder="Ej. Camisa, Laptop..." class="control-filtro" />
    </div>

    <div class="grupo-filtro">
      <label>Categoría:</label>
      <select v-model="localFiltros.categoria" class="control-filtro" @change="localFiltros.pagina = 1">
        <option value="">Todas las categorías</option>
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
          {{ cat.nombre }}
        </option>
      </select>
    </div>

    <div class="grupo-filtro">
      <label>Rango de Precio ($):</label>
      <div class="rango-inputs">
        <input type="number" v-model.number="localFiltros.precio_min" placeholder="Mín" class="control-filtro" @change="localFiltros.pagina = 1" />
        <input type="number" v-model.number="localFiltros.precio_max" placeholder="Máx" class="control-filtro" @change="localFiltros.pagina = 1" />
      </div>
    </div>

    <div class="grupo-filtro">
      <label>Ordenar por:</label>
      <select v-model="localFiltros.orden" class="control-filtro">
        <option value="nombre_az">Nombre A-Z</option>
        <option value="precio_menor">Precio: Menor a Mayor</option>
        <option value="precio_mayor">Precio: Mayor a Menor</option>
      </select>
    </div>

    <button @click="limpiarFiltros" class="btn-limpiar">
      Limpiar Filtros
    </button>
  </div>
</template>

<style scoped>
.panel-filtros { background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; width: 260px; display: flex; flex-direction: column; gap: 16px; height: fit-content; }
.panel-filtros h3 { margin-top: 0; font-size: 1.1rem; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
.grupo-filtro { display: flex; flex-direction: column; gap: 6px; }
.grupo-filtro label { font-size: 0.85rem; font-weight: bold; color: #475569; }
.control-filtro { padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; background: white; width: 100%; box-sizing: border-box; }
.rango-inputs { display: flex; gap: 8px; }
.btn-limpiar { background-color: #ef4444; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s; margin-top: 10px; }
.btn-limpiar:hover { background-color: #dc2626; }
</style>