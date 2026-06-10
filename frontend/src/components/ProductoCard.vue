<script setup>
defineProps({
  producto: {
    type: Object,
    required: true
  }
})

defineEmits(['agregar-carrito'])
</script>

<template>
  <div class="producto-card">
    <h4>{{ producto.nombre }}</h4>
    <p>Precio: ${{ parseFloat(producto.precio).toFixed(2) }}</p>
    <p>Stock: {{ producto.stock }} unidades</p>
    
    <button 
      data-test="btn-agregar" 
      @click="$emit('agregar-carrito', producto)"
    >
      Agregar al carrito
    </button>
  </div>
</template>

<style scoped>
.producto-card {
  border: 1px solid #cbd5e1;
  padding: 15px;
  border-radius: 8px;
  background: white;
  margin-bottom: 10px;
}
button {
  background-color: #10b981;
  color: white;
  border: none;
  padding: 8px 12px;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {
  background-color: #059669;
}
</style>