<template>
  <div class="grafica-mock">
    <h5>[Módulo Asíncrono] Gráfica Mensual de Ventas</h5>
    <div class="barras-simuladas">
      <div class="barra" style="height: 60px;"></div>
      <div class="barra" style="height: 80px;"></div>
      <div class="barra" style="height: 45px;"></div>
      <div class="barra" style="height: 100px;"></div>
    </div>
  </div>
</template>

<style scoped>
.grafica-mock { background: #f8fafc; padding: 15px; border-radius: 6px; border: 1px dashed #cbd5e1; }
.barras-simuladas { display: flex; align-items: flex-end; gap: 10px; height: 120px; margin-top: 15px; }
.barra { flex: 1; background: #3b82f6; border-radius: 4px 4px 0 0; }
</style>