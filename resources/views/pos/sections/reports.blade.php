<section v-if="step === 'reports'" class="page">
    <header class="panel-header">
        <h1>Reportes</h1>
        <p>Ventas por sucursal, productos más vendidos y cierres de caja.</p>
    </header>
    <div class="panel card">
        <h2>Ventas por sucursal</h2>
        <ul class="list">
            <li v-for="report in reports.salesByBranch" :key="report.sucursal_id" class="list-item">
                <strong>@{{ (report.sucursal && report.sucursal.nombre) || 'Sucursal' }}</strong>
                <span>@{{ Number(report.monto_total).toFixed(2) }}</span>
                <br />
                <small>Ventas: @{{ report.total_ventas }}</small>
            </li>
            <li v-if="reports.salesByBranch.length === 0" class="list-item">No hay datos disponibles.</li>
        </ul>
    </div>
    <div class="panel card mt-16">
        <h2>Productos más vendidos</h2>
        <ul class="list">
            <li v-for="product in reports.topProducts" :key="product.producto_id" class="list-item">
                <strong>@{{ product.nombre_producto }}</strong>
                <span>@{{ product.cantidad_vendida }} uds</span>
                <br />
                <small>@{{ Number(product.monto_total).toFixed(2) }}</small>
            </li>
            <li v-if="reports.topProducts.length === 0" class="list-item">No hay datos.</li>
        </ul>
    </div>
    <div class="panel card mt-16">
        <h2>Compras por sucursal</h2>
        <ul class="list">
            <li v-for="report in reports.purchasesByBranch" :key="report.sucursal_id" class="list-item">
                <strong>@{{ (report.sucursal && report.sucursal.nombre) || 'Sucursal' }}</strong>
                <span>@{{ Number(report.monto_total).toFixed(2) }}</span>
                <br />
                <small>Compras: @{{ report.total_compras }}</small>
            </li>
            <li v-if="reports.purchasesByBranch.length === 0" class="list-item">No hay datos de compras.</li>
        </ul>
    </div>
    <div class="panel card mt-16">
        <h2>Inventario</h2>
        <div class="grid-3 gap-16">
            <div class="panel card">
                <h3>Total de productos</h3>
                <p>@{{ (reports.inventorySummary && reports.inventorySummary.total_productos) || 0 }}</p>
            </div>
            <div class="panel card">
                <h3>Stock total</h3>
                <p>@{{ Number((reports.inventorySummary && reports.inventorySummary.total_stock) || 0).toFixed(2) }}</p>
            </div>
            <div class="panel card">
                <h3>Bajo stock</h3>
                <p>@{{ (reports.inventorySummary && reports.inventorySummary.low_stock_count) || 0 }}</p>
            </div>
        </div>
    </div>
    <div class="panel card mt-16">
        <h2>Cierre de caja</h2>
        <p>Selecciona rango y sucursal para generar cierre.</p>
        <div class="row gap-16 wrap">
            <input type="date" v-model="reportDesde" />
            <input type="date" v-model="reportHasta" />
            <button type="button" class="button-primary" @click="loadClosure">Cargar</button>
        </div>
        <div v-if="reports.closure" class="mt-16 closure-card">
            <div><strong>Ventas:</strong> @{{ reports.closure.total_ventas }}</div>
            <div><strong>Monto total:</strong> @{{ Number(reports.closure.monto_total).toFixed(2) }}</div>
            <div><strong>Impuesto:</strong> @{{ Number(reports.closure.monto_impuesto).toFixed(2) }}</div>
            <div><strong>Descuento:</strong> @{{ Number(reports.closure.monto_descuento).toFixed(2) }}</div>
        </div>
    </div>
</section>
