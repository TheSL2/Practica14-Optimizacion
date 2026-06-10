<script setup>
import { ref, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCarritoStore } from '@/stores/carrito'
import axios from 'axios'

import FiltrosPanel from '../components/FiltrosPanel.vue'
import PaginacionNav from '../components/PaginacionNav.vue'

const auth = useAuthStore()
const carrito = useCarritoStore()
const route = useRoute()
const router = useRouter()


const categorias = ref([])
const productos = ref([])
const cargando = ref(true)

const metaPaginacion = ref({})

const filtros = ref({
  busqueda: route.query.busqueda || '',
  categoria: route.query.categoria || '',
  precio_min: route.query.precio_min || '',
  precio_max: route.query.precio_max || '',
  orden: route.query.orden || 'nombre_az',
  pagina: parseInt(route.query.pagina) || 1
})

onMounted(async () => {
    try {
        const { data } = await axios.get('http://localhost:8000/api/categorias')
        categorias.value = data.data
    } catch (error) {
        console.error("Error al cargar categorías:", error)
    }
})

const cargarProductosFiltrados = async () => {
  cargando.value = true
  try {
    const params = {
      busqueda: filtros.value.busqueda,
      categoria: filtros.value.categoria,
      precio_min: filtros.value.precio_min,
      precio_max: filtros.value.precio_max,
      orden: filtros.value.orden,
      page: filtros.value.pagina
    }

    const { data } = await axios.get('http://localhost:8000/api/productos', { params })
    
    productos.value = data.data
    
    metaPaginacion.value = {
      current_page: data.current_page,
      last_page: data.last_page,
      total: data.total
    }
  } catch (error) {
    console.error("Error al procesar el catálogo:", error)
  } finally {
    cargando.value = false
  }
}

const aplicarFiltrosMenu = (nuevosFiltros) => {
  const query = {}
  if (nuevosFiltros.busqueda) query.busqueda = nuevosFiltros.busqueda
  if (nuevosFiltros.categoria) query.categoria = nuevosFiltros.categoria
  if (nuevosFiltros.precio_min) query.precio_min = nuevosFiltros.precio_min
  if (nuevosFiltros.precio_max) query.precio_max = nuevosFiltros.precio_max
  if (nuevosFiltros.orden) query.orden = nuevosFiltros.orden
  if (nuevosFiltros.pagina > 1) query.pagina = nuevosFiltros.pagina

  router.push({ query })
}

const seleccionarPestañaCategoria = (idCategoria) => {
  const nuevaQuery = { ...route.query, categoria: idCategoria, pagina: 1 }
  if (!idCategoria) delete nuevaQuery.categoria
  router.push({ query: nuevaQuery })
}

watch(
  () => JSON.stringify(route.query),
  () => {
    filtros.value.busqueda = route.query.busqueda || ''
    filtros.value.categoria = route.query.categoria || ''
    filtros.value.precio_min = route.query.precio_min || ''
    filtros.value.precio_max = route.query.precio_max || ''
    filtros.value.orden = route.query.orden || 'nombre_az'
    filtros.value.pagina = parseInt(route.query.pagina) || 1

    cargarProductosFiltrados()
  },
  { immediate: true }
);

</script>

<template>
  <div class="catalogo-wrapper-layout">
    
    <FiltrosPanel :modelValue="{ ...filtros }" @update:modelValue="aplicarFiltrosMenu" />

    <div class="catalogo-container">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Nuestro Catálogo por Categorías</h2>
      
      <button v-can="'crear'" class="btn btn-primary" @click="crearProducto">
        Nuevo Producto
      </button>
    </div>

    <div class="acciones-card">
      
      <button v-can="'eliminar'" class="btn bg-danger text-white micro-btn" @click="eliminar(prod.id)">
        Eliminar
      </button>
    </div>

    <div class="mb-3">
      Rol actual: <span class="badge bg-secondary">{{ auth.user?.rol || 'Invitado' }}</span>
    </div>

      <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
          <button 
            class="nav-link px-4 py-2" 
            :class="{ active: filtros.categoria === '' }"
            @click="seleccionarPestañaCategoria('')"
            type="button"
          >
            Todos
          </button>
        </li>
        <li class="nav-item" v-for="cat in categorias" :key="cat.id">
          <button 
            class="nav-link px-4 py-2" 
            :class="{ active: String(filtros.categoria) === String(cat.id) }"
            @click="seleccionarPestañaCategoria(cat.id)"
            type="button"
          >
            {{ cat.nombre }}
          </button>
        </li>
      </ul>

      <div v-if="cargando" class="loading-state">
        Consultando inventario en tiempo real...
      </div>

      <div v-else>
        <div class="products-grid" v-if="productos.length > 0">
          <div class="product-card" v-for="prod in productos" :key="prod.id">
            <div>
              <div class="contenedor-foto">
                <img 
                  :src="prod.imagen_url || 'https://via.placeholder.com/300x200?text=Sin+Imagen'" 
                  class="producto-imagen" 
                  alt="Imagen del producto"
                >
              </div>
              <h3>{{ prod.nombre }}</h3>
              <p class="description">{{ prod.descripcion || 'Sin descripción disponible.' }}</p>
            </div>
            
            <div>
              <span class="categoria-badge">{{ prod.categoria?.nombre || 'General' }}</span>
              <p class="precio">${{ prod.precio }}</p>
              <p class="stock">Stock: {{ prod.stock }} u</p>
              
              <div class="acciones-card">
                <button class="btn-cart" @click="carrito.agregar(prod)">🛒 Añadir al Carrito</button>
              </div>
            </div>
          </div>
        </div>

        <div class="no-results" v-else>
          No se encontraron productos registrados con los criterios de búsqueda seleccionados.
        </div>

        <PaginacionNav 
          :meta="metaPaginacion"
          @cambio-pagina="aplicarFiltrosMenu({ ...filtros, pagina: $event })"
        />
      </div>

      <div class="back-home">
        <router-link to="/">← Volver al Inicio</router-link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.catalogo-wrapper-layout {
  display: flex;
  gap: 25px;
  max-width: 1300px;
  margin: 0 auto;
  padding: 90px 20px 40px 20px;
}

.catalogo-container { 
  flex: 1;
  padding: 0; 
  font-family: sans-serif; 
}

h2 { color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 20px; }

.nav-tabs .nav-link {
  color: #64748b;
  font-weight: 600;
  border: 1px solid transparent;
  border-top-left-radius: 6px;
  border-top-right-radius: 6px;
  cursor: pointer;
}
.nav-tabs .nav-link.active {
  color: #3b82f6 !important;
  background-color: #fff;
  border-color: #e2e8f0 #e2e8f0 #fff;
}

.products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
.product-card { background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.product-card h3 { margin: 10px 0 8px 0; color: #1e293b; font-size: 1.1rem; }
.description { color: #64748b; font-size: 0.85rem; margin-bottom: 12px; line-height: 1.4; }

.categoria-badge { font-size: 0.75rem; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 12px; font-weight: bold; display: inline-block; margin-bottom: 8px; }

.precio { font-size: 1.3rem; font-weight: bold; color: #10b981; margin: 0 0 4px 0; }
.stock { font-size: 0.85rem; color: #94a3b8; margin-bottom: 15px; }

.contenedor-foto {
  width: 100%;
  height: 160px;
  background-color: #f8fafc;
  border-radius: 6px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #f1f5f9;
}
.producto-imagen {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}
.product-card:hover .producto-imagen {
  transform: scale(1.05);
}

.acciones-card { display: flex; gap: 10px; margin-top: auto; }
.btn-cart {
  width: 100%;
  display: block;
  text-align: center;
  padding: 10px;
  border-radius: 6px;
  font-weight: bold;
  font-size: 0.9rem;
  border: none;
  cursor: pointer;
  background: #10b981; 
  color: white;
  transition: background 0.2s ease;
}
.btn-cart:hover { background: #059669; }

.loading-state, .no-results { text-align: center; color: #64748b; font-style: italic; padding: 60px 0; font-size: 1.1rem; background: #fafafa; border-radius: 8px; border: 1px dashed #e2e8f0; }
.back-home { margin-top: 40px; text-align: center; }
.back-home a { color: #64748b; text-decoration: none; font-weight: 500; }
.back-home a:hover { color: #1e293b; }
</style>