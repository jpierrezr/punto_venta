<template>
  <div class="panel card">
    <h2>Carrito</h2>
    <ul class="list">
      <li v-for="(item, index) in cart" :key="item.producto_id" class="list-item">
        <div>
          <strong>{{ item.nombre_producto }}</strong>
          <div class="small">x{{ item.cantidad }} · {{ item.sku || '' }}</div>
        </div>
        <button type="button" class="button-text" @click="$emit('remove-item', index)">Eliminar</button>
      </li>
      <li v-if="cart.length === 0" class="list-item">No hay productos en el carrito.</li>
    </ul>
    <div class="cart-summary">
      <div><strong>Subtotal:</strong> {{ cartSubtotal.toFixed(2) }}</div>
      <div><strong>Impuesto:</strong> {{ cartTax.toFixed(2) }}</div>
      <div><strong>Total:</strong> {{ cartTotal.toFixed(2) }}</div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CartPanel',
  props: {
    cart: {
      type: Array,
      default: () => [],
    },
    cartSubtotal: {
      type: Number,
      default: 0,
    },
    cartTax: {
      type: Number,
      default: 0,
    },
    cartTotal: {
      type: Number,
      default: 0,
    },
  },
};
</script>
