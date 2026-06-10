<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import echo from '@/plugins/echo'

const pedidosNuevos = ref([])
const alertasStock = ref([])

onMounted(() => {

  echo.private('admin-panel')
    .listen('NuevoPedidoRecibido', (e) => {
      pedidosNuevos.value.unshift(e)
      
      setTimeout(() => {
        pedidosNuevos.value.pop()
      }, 10000)
    })
    .listen('StockBajoAlerta', (e) => {
    
      if (!alertasStock.value.some(a => a.producto_id === e.producto_id)) {
        alertasStock.value.unshift(e)
      }
    })
})

onUnmounted(() => {
  echo.leave('admin-panel')
})
</script>

<template>
  <div class="notificaciones-floating-container">
    <TransitionGroup name="toast">
      <div v-for="p in pedidosNuevos" :key="p.id" class="toast-card">
        🛒 Nuevo pedido #{{ p.id }} de {{ p.cliente }} - ${{ p.total }}
      </div>
    </TransitionGroup>

    <div v-for="a in alertasStock" :key="a.producto_id" class="alerta-stock">
      ⚠️ Stock bajo: {{ a.nombre }} ({{ a.stock_actual }} unidades)
    </div>
  </div>
</template>

<style scoped>
.notificaciones-floating-container {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 350px;
}

.toast-card {
  background-color: #10b981;
  color: white;
  padding: 15px 20px;
  border-radius: 8px;
  font-weight: bold;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.alerta-stock {
  background-color: #ef4444;
  color: white;
  padding: 12px 15px;
  border-radius: 6px;
  font-size: 0.9rem;
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.toast-enter-active,
.toast-leave-active {
  transition: all 0.5s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(30px);
}
.toast-leave-to {
  opacity: 0;
  transform: translateX(30px);
}
</style>