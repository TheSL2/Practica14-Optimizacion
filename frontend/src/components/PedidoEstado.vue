<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const props = defineProps(['pedidoId'])
const emailListo = ref(false)
let intervalo = null

onMounted(() => {
  intervalo = setInterval(async () => {
    try {
      const { data } = await axios.get(`http://localhost:8000/api/pedidos/${props.pedidoId}`)
      
      if (data.email_enviado_at) {
        emailListo.value = true
        clearInterval(intervalo)
      }
    } catch (error) {
      console.error('Consultando actualización del pedido...', error)
    }
  }, 3000)
})

onUnmounted(() => {
  if (intervalo) clearInterval(intervalo)
})
</script>

<template>
  <div class="polling-container" style="padding: 20px; text-align: center; border: 1px solid #ccc; margin: 20px 0;">
    <div v-if="!emailListo">
      <p>Procesando tu pedido en segundo plano...</p>
    </div>
    <div v-else>
      <p>¡Pedido confirmado! El correo ha llegado a tu bandeja de entrada.</p>
    </div>
  </div>
</template>