<template>
  <section class="page">
    <header class="panel-header">
      <h1>Compras</h1>
      <p>Registra la entrada de inventario y controla proveedores.</p>
    </header>
    <div class="panel card">
      <div class="form-grid gap-16">
        <div class="supplier-search">
          <input
            type="text"
            placeholder="Buscar proveedor"
            v-model="supplierQuery"
            @input="scheduleSupplierSearch"
            @focus="supplierSearchFocused = true; loadSuppliers().catch(console.error)"
            @blur="setTimeout(() => supplierSearchFocused = false, 200)"
          />
          <ul class="search-dropdown" v-if="supplierSearchFocused && suppliers.length">
            <li v-for="proveedor in suppliers.slice(0, 10)" :key="proveedor.id" class="list-item" @mousedown.prevent="selectSupplier(proveedor)">
              <div>
                <strong>{{ proveedor.nombre }}</strong>
                <div class="small">{{ proveedor.email || 'Sin email' }}</div>
              </div>
            </li>
          </ul>
        </div>
        <button type="button" class="button-secondary" @click="openProveedorModal">Nuevo proveedor</button>
        <input type="text" placeholder="Documento" v-model="compraDocumento" />
        <select v-model="compraMetodoPago">
          <option value="efectivo">Efectivo</option>
          <option value="tarjeta">Tarjeta</option>
          <option value="transferencia">Transferencia</option>
        </select>
        <select v-model="compraEstadoPago">
          <option value="pagado">Pagado</option>
          <option value="pendiente">Pendiente</option>
        </select>
      </div>
    </div>
    <div class="grid-2 gap-16 mt-16">
      <div class="panel card">
        <h2>Productos para compra</h2>
        <ul class="list">
          <li v-if="filteredProducts.length === 0" class="list-item">No se encontraron productos.</li>
          <li v-for="product in filteredProducts" :key="product.id" class="list-item product-row">
            <div>
              <strong>{{ product.nombre }}</strong>
              <div class="small">SKU: {{ product.sku || '-' }} · {{ product.categoria || 'Sin categoría' }}</div>
              <div class="small">Costo: {{ Number(product.precio_costo || product.precio_venta).toFixed(2) }} · Stock: {{ product.stock }}</div>
            </div>
            <button type="button" class="button-secondary" @click="addToPurchaseCart(product)">Agregar</button>
          </li>
        </ul>
      </div>
      <div class="panel card">
        <h2>Carrito de compra</h2>
        <ul class="list">
          <li v-for="(item, index) in purchaseCart" :key="item.producto_id" class="list-item">
            <div>
              <strong>{{ item.nombre_producto }}</strong>
              <div class="small">x{{ item.cantidad }} · {{ item.sku || '' }}</div>
            </div>
            <button type="button" class="button-text" @click="removeFromPurchaseCart(index)">Eliminar</button>
          </li>
          <li v-if="purchaseCart.length === 0" class="list-item">No hay productos en la compra.</li>
        </ul>
        <div class="cart-summary">
          <div><strong>Subtotal:</strong> {{ purchaseSubtotal.toFixed(2) }}</div>
          <div><strong>Impuesto:</strong> {{ purchaseTax.toFixed(2) }}</div>
          <div><strong>Total:</strong> {{ purchaseTotal.toFixed(2) }}</div>
        </div>
        <div class="mt-16">
          <label>
            Fecha de compra
            <input type="date" v-model="compraFecha" />
          </label>
          <label>
            Observaciones
            <textarea v-model="compraObservaciones" rows="3"></textarea>
          </label>
        </div>
        <button type="button" class="button-primary full-width mt-16" @click="createPurchase">Registrar Compra</button>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'ComprasView',
  created() {
    this.loadProductos().catch(console.error);
    this.loadSuppliers().catch(console.error);
    this.loadCompras().catch(console.error);
  },
  watch: {
    selectedBranch(newBranch, oldBranch) {
      if (newBranch && newBranch !== oldBranch) {
        this.loadProductos().catch(console.error);
        this.loadSuppliers().catch(console.error);
        this.loadCompras().catch(console.error);
      }
    },
  },
};
</script>
