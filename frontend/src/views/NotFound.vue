<template>
  <div class="not-found-container">
    <div class="error-card">
      <span class="error-code">404</span>
      <h2>Página No Encontrada</h2>
      <p>Lo sentimos, el enlace que intentas visitar no existe o ha sido movido.</p>
      
      <router-link to="/" class="btn-home">
        Regresar a la Página Principal
      </router-link>
    </div>
  </div>
</template>

<style scoped>
.not-found-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  font-family: sans-serif;
  background-color: #f8fafc;
}
.error-card {
  text-align: center;
  background: white;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  border: 1px solid #e2e8f0;
  max-width: 450px;
}
.error-code {
  font-size: 5rem;
  font-weight: 800;
  color: #ef4444;
  display: block;
  line-height: 1;
  margin-bottom: 10px;
}
h2 {
  color: #1e293b;
  margin-top: 0;
  margin-bottom: 12px;
}
p {
  color: #64748b;
  font-size: 1rem;
  margin-bottom: 25px;
  line-height: 1.5;
}
.btn-home {
  display: inline-block;
  background: #3b82f6;
  color: white;
  padding: 12px 24px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  transition: background 0.2s;
}
.btn-home:hover {
  background: #2563eb;
}
</style>