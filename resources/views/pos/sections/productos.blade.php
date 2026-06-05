<section v-if="step === 'productos'" class="page">
    <header class="panel-header">
        <h1>Productos</h1>
        <p>Registra y administra el catálogo de productos.</p>
    </header>
    <div class="panel card">
        <h2>Registrar producto</h2>
        <div class="form-grid gap-16">
            <input type="text" placeholder="Nombre" v-model="newProduct.nombre" />
            <input type="text" placeholder="SKU" v-model="newProduct.sku" />
            <input type="text" placeholder="Categoría" v-model="newProduct.categoria" />
            <input type="text" placeholder="Marca" v-model="newProduct.marca" />
            <input type="text" placeholder="Unidad de medida" v-model="newProduct.unidad_medida" />
            <input type="number" min="0" placeholder="Precio de costo" v-model="newProduct.precio_costo" />
            <input type="number" min="0" placeholder="Precio de venta" v-model="newProduct.precio_venta" />
            <input type="number" min="0" placeholder="Stock inicial" v-model="newProduct.stock" />
            <input type="number" min="0" placeholder="Stock mínimo" v-model="newProduct.stock_minimo" />
            <textarea placeholder="Descripción" v-model="newProduct.descripcion" rows="3"></textarea>
        </div>
        <button type="button" class="button-primary full-width mt-16" @click="createProduct">Guardar producto</button>
    </div>
    <div class="panel card mt-16">
        <h2>Catálogo de productos</h2>
        <ul class="list">
            <li v-if="products.length === 0" class="list-item">No hay productos registrados.</li>
            <li v-for="producto in products" :key="producto.id" class="list-item">
                <div>
                    <strong>@{{ producto.nombre }}</strong>
                    <div class="small">SKU: @{{ producto.sku || '—' }} · @{{ producto.categoria || 'Sin categoría' }}</div>
                </div>
                <div class="small">Precio: @{{ Number(producto.precio_venta || 0).toFixed(2) }} · Stock: @{{ producto.stock || 0 }}</div>
            </li>
        </ul>
    </div>
</section>
