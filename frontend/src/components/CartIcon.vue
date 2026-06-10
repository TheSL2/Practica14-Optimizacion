<script setup>
import { useCarritoStore } from '../stores/carrito'
const carrito = useCarritoStore()
</script>

<template>
  <router-link to="/carrito" class="nav-cart-link">
    <span class="cart-icon-wrapper">
      🛒
      <span v-if="carrito.totalItems > 0" class="badge-count">
        {{ carrito.totalItems }}
      </span>
    </span>
  </router-link>
</template>

<style scoped>
.nav-cart-link { text-decoration: none; font-size: 1.4rem; position: relative; cursor: pointer; }
.cart-icon-wrapper { position: relative; display: inline-block; }
.badge-count {
  position: absolute;
  top: -8px;
  right: -10px;
  background-color: #ef4444;
  color: white;
  border-radius: 50%;
  padding: 2px 6px;
  font-size: 0.75rem;
  font-family: sans-serif;
  font-weight: bold;
}
</style>