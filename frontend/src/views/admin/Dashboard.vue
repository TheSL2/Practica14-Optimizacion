<template>
  <div class="dashboard-box">
    <h3>Estadísticas Rápidas</h3>
    <p>Bienvenido al panel principal de administración</p>
    
    <div class="mt-4 pt-3 border-top">
      <GraficaVentas />
    </div>
  </div>
</template>

<script setup>
import { defineAsyncComponent } from 'vue'

const Spinner = {
  template: `
    <div class="d-flex align-items-center gap-2 text-primary my-3">
      <div class="spinner-border spinner-border-sm" role="status"></div>
      <span>Cargando analíticas pesadas...</span>
    </div>
  `
}

const ErrorBoundary = {
  template: `
    <div class="alert alert-danger my-3" role="alert">
      Error: No se pudo cargar el módulo de gráficos.
    </div>
  `
}

const GraficaVentas = defineAsyncComponent({
  loader: () => import('@/components/GraficaVentas.vue'),
  loadingComponent: Spinner,
  delay: 200,
  errorComponent: ErrorBoundary,
  timeout: 5000
})
</script>

<style scoped>
.dashboard-box { background: white; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; }
.mt-4 { margin-top: 1.5rem; }
.pt-3 { padding-top: 1rem; }
.border-top { border-top: 1px solid #e2e8f0; }
</style>