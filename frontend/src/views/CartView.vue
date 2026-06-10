<script setup>
import axios from 'axios'
import { ref } from 'vue'
import { useCarritoStore } from '../stores/carrito'
import PedidoEstado from '@/components/PedidoEstado.vue'

const carrito = useCarritoStore()

const compraExitosa = ref(false)
const idPedidoCreado = ref(null)

const confirmarVaciar = () => {
  if (confirm('¿Estás seguro de que deseas vaciar el carrito?')) {
    carrito.vaciar()
  }
}

const finalizarCompra = async () => {
  try {
    const itemsFormateados = carrito.items.map(item => ({
      producto_id: item.id,
      cantidad: item.cantidad,
      precio_unitario: item.precio
    }))

    const { data } = await axios.post('http://localhost:8000/api/pedidos', {
      items: itemsFormateados
    }, {
      headers: {
        Authorization: `Bearer ${localStorage.getItem('token')}`
      }
    })

    idPedidoCreado.value = data.pedido_id
    compraExitosa.value = true
    
    carrito.vaciar()
    
  } catch (error) {
    console.error('Error al procesar el pedido:', error)
    alert('Hubo un error al conectar con el servidor. Asegúrate de haber iniciado sesión.')
  }
}
</script>

<template>
  <div class="cart-container">
    <h2>Resumen de tu Carrito</h2>

    <div v-if="compraExitosa">
      <PedidoEstado :pedidoId="idPedidoCreado" />
    </div>

    <div v-else-if="carrito.items.length === 0" class="empty-cart">
      <p>Tu carrito está vacío actualmente.</p>
      <router-link to="/catalogo" class="btn-back">Ir al Catálogo</router-link>
    </div>

    <div v-else class="cart-content">
      <div class="cart-table">
        <div v-for="item in carrito.items" :key="item.id" class="cart-item">
          <div class="item-details">
            <h4>{{ item.nombre }}</h4>
            <p class="unit-price">Precio unitario: ${{ item.precio.toFixed(2) }}</p>
          </div>

          <div class="item-controls">
            <button @click="carrito.quitar(item.id)" class="btn-ctrl btn-menos">-</button>
            <span class="qty">{{ item.cantidad }}</span>
            <button @click="carrito.agregar(item)" class="btn-ctrl btn-mas">+</button>
          </div>

          <div class="item-subtotal">
            <p>Subtotal: ${{ (item.precio * item.cantidad).toFixed(2) }}</p>
          </div>
        </div>
      </div>

      <div class="cart-summary">
        <h3>Total General: ${{ carrito.totalPrecio.toFixed(2) }}</h3>
        <div class="summary-actions">
          <button @click="confirmarVaciar" class="btn-empty">Vaciar Carrito</button>
          <button @click="finalizarCompra" class="btn-checkout">Finalizar Compra</button>
        </div>
      </div>
    </div>
  </div>
</template>
<style scoped>
.cart-container { max-width: 800px; margin: 40px auto; padding: 20px; font-family: sans-serif; }
h2 { color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
.empty-cart { text-align: center; padding: 40px; color: #64748b; }
.btn-back { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
.cart-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
.item-details h4 { margin: 0 0 5px 0; color: #1e293b; }
.unit-price { margin: 0; color: #64748b; font-size: 0.9rem; }
.item-controls {display: flex; align-items: center; justify-content: center; gap: 12px;}
.btn-ctrl {width: 36px; height: 36px; border: none; border-radius: 6px; font-size: 1.2rem; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background-color 0.2s, transform 0.1s;}
.btn-menos {background-color: #e2e8f0; color: #475569;}
.btn-menos:hover {background-color: #cbd5e1; color: #1e293b;}
.btn-mas {background-color: #3b82f6;color: white;}
.btn-mas:hover {background-color: #2563eb;}
.btn-ctrl:active {transform: scale(0.95);}
.qty {font-weight: bold;font-size: 1.2rem;color: #1e293b;min-width: 24px;text-align: center;}
.item-subtotal p { margin: 0; font-weight: bold; color: #1e293b; }
.cart-summary { margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; text-align: right; }
.cart-summary h3 { margin: 0 0 20px 0; color: #10b981; font-size: 1.5rem; }
.summary-actions { display: flex; justify-content: flex-end; gap: 15px; }
.btn-empty, .btn-checkout { padding: 12px 20px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; }
.btn-empty { background: #ef4444; color: white; }
.btn-checkout { background: #10b981; color: white; }
.btn-empty:hover { background: #dc2626; }
.btn-checkout:hover { background: #059669; }
</style>