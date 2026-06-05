<section v-if="step === 'pos'" class="page">
    <header class="panel-header">
        <h1>Módulo POS</h1>
        <p>Busca productos, arma el carrito y procesa el pago.</p>
    </header>
    <div class="panel card">
        <div class="row gap-16">
            <div class="search-wrap">
                <input type="search" placeholder="Buscar producto por nombre o SKU" v-model="query" @input="scheduleProductSearch" @focus="onSearchFocus" @blur="onSearchBlur" @keyup.enter="searchProducts" />
                <ul class="search-dropdown" v-if="searchFocused && products && products.length">
                    <li v-for="p in products.slice(0,10)" :key="p.id" class="list-item" @mousedown.prevent="selectProduct(p)">
                        <div>
                            <strong>@{{ p.nombre }}</strong>
                            <div class="small">SKU: @{{ p.sku || '-' }} · @{{ p.categoria || 'Sin categoría' }}</div>
                        </div>
                        <div class="small">@{{ Number(p.precio_venta).toFixed(2) }}</div>
                    </li>
                </ul>
            </div>
            <button type="button" class="button-primary" @click="searchProducts">Buscar</button>
        </div>
    </div>
    <div class="grid-2 gap-16 mt-16">
        <div class="panel card">
            <h2>Lista de productos</h2>
            <ul class="list">
                <li v-if="filteredProducts.length === 0" class="list-item">No se encontraron productos.</li>
                <li v-for="product in filteredProducts" :key="product.id" class="list-item product-row">
                    <div>
                        <strong>@{{ product.nombre }}</strong>
                        <div class="small">SKU: @{{ product.sku || '-' }} · @{{ product.categoria || 'Sin categoría' }}</div>
                        <div class="small">Precio: @{{ Number(product.precio_venta).toFixed(2) }} · Stock: @{{ product.stock }}</div>
                    </div>
                    <button type="button" class="button-secondary" @click="addToCart(product)">Agregar</button>
                </li>
            </ul>
        </div>
        <div class="panel card">
            <h2>Carrito</h2>
            <ul class="list">
                <li v-for="(item, index) in cart" :key="item.producto_id" class="list-item">
                    <div>
                        <strong>@{{ item.nombre_producto }}</strong>
                        <div class="small">x@{{ item.cantidad }} · @{{ item.sku || '' }}</div>
                    </div>
                    <button type="button" class="button-text" @click="removeFromCart(index)">Eliminar</button>
                </li>
                <li v-if="cart.length === 0" class="list-item">No hay productos en el carrito.</li>
            </ul>
            <div class="cart-summary">
                <div><strong>Subtotal:</strong> @{{ cartSubtotal.toFixed(2) }}</div>
                <div><strong>Impuesto:</strong> @{{ cartTax.toFixed(2) }}</div>
                <div><strong>Total:</strong> @{{ cartTotal.toFixed(2) }}</div>
            </div>
            <div class="form-grid mt-16">
                <div class="search-wrap">
                    <input type="text" placeholder="Buscar cliente o crear nuevo" v-model="clientQuery" @input="scheduleClientSearch" @focus="onClientSearchFocus" @blur="onClientSearchBlur" />
                    <ul class="search-dropdown" v-if="clientSearchFocused && clients && clients.length">
                        <li v-for="cliente in clients.slice(0, 10)" :key="cliente.id" class="list-item" @mousedown.prevent="selectClient(cliente)">
                            <div>
                                <strong>@{{ cliente.nombre }}</strong>
                                <div class="small">@{{ cliente.email || 'Sin email' }}</div>
                            </div>
                        </li>
                    </ul>
                </div>
                <input type="email" placeholder="Email cliente (opcional)" v-model="clientEmail" />
                <input type="text" placeholder="Documento" v-model="documento" />
            </div>
            <div class="form-grid mt-16">
                <select v-model="metodo_pago">
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="transferencia">Transferencia</option>
                </select>
                <select v-model="estado_pago">
                    <option value="pagado">Pagado</option>
                    <option value="pendiente">Pendiente</option>
                </select>
                <select v-model="tipo_venta">
                    <option value="mostrador">Mostrador</option>
                    <option value="pedido">Pedido</option>
                </select>
            </div>
            <div class="mt-16">
                <label>
                    Fecha de venta
                    <input type="date" v-model="fecha_venta" />
                </label>
                <label>
                    Observaciones
                    <textarea v-model="observaciones" rows="3"></textarea>
                </label>
            </div>
            <button type="button" class="button-primary full-width mt-16" @click="createSale">Procesar Pago</button>
        </div>
    </div>
</section>
