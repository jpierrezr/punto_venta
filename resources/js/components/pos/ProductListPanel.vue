<template>
  <div class="panel card">
    <h2>Lista de productos</h2>
    <ul class="list">
      <li v-if="products.length === 0" class="list-item">No se encontraron productos.</li>
      <li v-for="product in products" :key="product.id" class="list-item product-row">
        <div>
          <strong>{{ product.nombre }}</strong>
          <div class="small">SKU: {{ product.sku || '-' }} · {{ product.categoria || 'Sin categoría' }}</div>
          <div class="small">Precio: {{ Number(product.precio_venta).toFixed(2) }} · Stock: {{ product.stock }}</div>
        </div>
        <button type="button" class="button-secondary" @click="$emit('add-to-cart', product)">Agregar</button>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'ProductListPanel',
  props: {
    products: {
      type: Array,
      default: () => [],
    },
  },
};
</script>
