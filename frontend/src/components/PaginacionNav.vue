<script setup>
defineProps({
  meta: {
    type: Object,
    required: true
  }
})

defineEmits(['cambio-pagina'])
</script>

<template>
  <nav v-if="meta && meta.last_page > 1" class="paginacion-container">
    <button 
      :disabled="meta.current_page === 1" 
      @click="$emit('cambio-pagina', 1)"
      class="btn-pag"
    >
      ««
    </button>

    <button 
      :disabled="meta.current_page === 1" 
      @click="$emit('cambio-pagina', meta.current_page - 1)"
      class="btn-pag"
    >
      Anterior
    </button>

    <span class="info-pag">
      Página {{ meta.current_page }} de {{ meta.last_page }} (Total: {{ meta.total }} productos)
    </span>

    <button 
      :disabled="meta.current_page === meta.last_page" 
      @click="$emit('cambio-pagina', meta.current_page + 1)"
      class="btn-pag"
    >
      Siguiente
    </button>

    <button 
      :disabled="meta.current_page === meta.last_page" 
      @click="$emit('cambio-pagina', meta.last_page)"
      class="btn-pag"
    >
      »»
    </button>
  </nav>
</template>

<style scoped>
.paginacion-container { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 30px; padding: 15px; }
.btn-pag { background-color: #ffffff; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-weight: 500; color: #334155; transition: all 0.2s; }
.btn-pag:disabled { opacity: 0.5; cursor: not-allowed; background-color: #f1f5f9; }
.btn-pag:not(:disabled):hover { background-color: #3b82f6; color: white; border-color: #3b82f6; }
.info-pag { font-size: 0.9rem; color: #64748b; font-weight: 500; }
</style>