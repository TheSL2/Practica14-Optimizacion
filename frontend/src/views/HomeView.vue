<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const ultimosProductos = ref([])
const cargando = ref(true)

onMounted(async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/productos')
    
    const lista = Array.isArray(response.data) ? response.data : (response.data.data || [])
    ultimosProductos.value = lista.slice(-3).reverse()
  } catch (error) {
    console.error('Error al cargar los últimos productos:', error)
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <div class="home-container">
    <header class="hero">
      <h1>Tienda Online</h1>
      <p>Explora nuestro catálogo con la mejor velocidad y navegación SPA.</p>
      
      <div class="nav-buttons">
        <router-link to="/catalogo" class="btn">Ver Catálogo Completo</router-link>
        <router-link to="/login" class="btn btn-secondary">Panel de Administración</router-link>
      </div>
    </header>

    <section class="recent-products">
      <h2>Novedades</h2>
      
      <div v-if="cargando" class="loading">Cargando novedades...</div>
      
      <div v-else class="products-grid">
        <div v-for="producto in ultimosProductos" :key="producto.id" class="product-card">
          <h3>{{ producto.nombre }}</h3>
          <p class="precio">${{ producto.precio }}</p>
          <router-link :to="'/catalogo/' + producto.id" class="btn-sm">Ver Detalle</router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.home-container { max-width: 1000px; margin: 0 auto; padding: 20px; font-family: sans-serif; }
.hero { background: #f8fafc; padding: 50px 20px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; margin-bottom: 40px; }
.hero h1 { font-size: 2.5rem; color: #1e293b; margin: 0 0 10px 0; }
.hero p { color: #64748b; font-size: 1.1rem; margin-bottom: 25px; }
.nav-buttons { display: flex; gap: 15px; justify-content: center; }
.btn { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold; }
.btn-secondary { background: #64748b; }
.recent-products h2 { color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 20px; }
.products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
.product-card { background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02); text-align: center; }
.product-card h3 { margin: 0 0 10px 0; color: #334155; }
.precio { font-size: 1.2rem; font-weight: bold; color: #10b981; margin-bottom: 15px; }
.btn-sm { display: inline-block; background: #e2e8f0; color: #334155; padding: 8px 16px; border-radius: 4px; text-decoration: none; font-size: 0.9rem; font-weight: 500; }
.loading { text-align: center; color: #64748b; font-style: italic; }
</style>