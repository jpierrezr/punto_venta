<template>
  <section class="page">
    <header class="panel-header">
      <h1>Inventario</h1>
      <p>Revisa stock, productos con bajo nivel y estado general del inventario.</p>
    </header>
    <div class="grid-3 gap-16">
      <div class="panel card">
        <h3>Total de productos</h3>
        <p>{{ inventorySummary.total_productos || 0 }}</p>
      </div>
      <div class="panel card">
        <h3>Stock total</h3>
        <p>{{ Number(inventorySummary.total_stock || 0).toFixed(2) }}</p>
      </div>
      <div class="panel card">
        <h3>Productos en bajo stock</h3>
        <p>{{ inventorySummary.low_stock_count || 0 }}</p>
      </div>
    </div>
    <div class="panel card mt-16">
      <h2>Productos con bajo stock</h2>
      <ul class="list">
        <li v-if="!inventorySummary.low_stock_products || inventorySummary.low_stock_products.length === 0" class="list-item">No hay productos en bajo stock.</li>
        <li v-for="product in inventorySummary.low_stock_products" :key="product.id" class="list-item">
          <strong>{{ product.nombre }}</strong>
          <span>{{ product.stock }} / {{ product.stock_minimo }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>

<script>
export default {
  name: 'InventarioView',
  created() {
    this.loadInventory().catch(console.error);
  },
};
</script>
