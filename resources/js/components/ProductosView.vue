<template>
    <v-container fluid class="productos-view pa-4">
        <!-- HEADER -->
        <div class="page-header mb-4">
            <div class="d-flex align-center">
                <div class="section-icon mr-3">
                    <v-icon>mdi-package-variant-closed</v-icon>
                </div>

                <div>
                    <div class="page-title">Productos</div>
                    <div class="page-subtitle">
                        Administra tu catálogo de productos
                    </div>
                </div>
            </div>

            <div class="header-actions">
                <v-btn
                    class="action-btn filter-btn"
                    depressed
                    @click="abrirFiltro"
                >
                    <v-icon left small>mdi-filter-variant</v-icon>
                    Filtrar
                </v-btn>

                <v-btn class="action-btn new-btn" depressed @click="abrirNuevo">
                    <v-icon left small>mdi-plus</v-icon>
                    Nuevo producto
                </v-btn>

                <v-btn
                    class="action-btn clear-btn"
                    depressed
                    @click="limpiarFiltros"
                >
                    <v-icon left small>mdi-filter-variant-remove</v-icon>
                    Limpiar
                </v-btn>
            </div>
        </div>

        <!-- CONTENIDO -->
        <v-card class="main-card" flat>
            <!-- BARRA SUPERIOR -->
            <div class="table-toolbar">
                <div class="toolbar-title">
                    <v-icon class="mr-2">mdi-format-list-bulleted</v-icon>
                    Lista de productos
                </div>

                <div class="toolbar-info">{{ products.length }} productos</div>
            </div>

            <v-divider></v-divider>

            <!-- TABLA -->
            <div class="table-wrapper">
                <v-data-table
                    :headers="headers"
                    :items="products"
                    pagination.sync="pagination"
                    item-key="id"
                    hide-default-footer
                    :loading="loading"
                    loading-text="Cargando productos..."
                    class="products-table"
                >
                    <!-- CÓDIGO -->
                    <template v-slot:[`item.sku`]="{ item }">
                        <span class="sku-text">
                            {{ item.sku || "-" }}
                        </span>
                    </template>

                    <!-- MARCA -->
                    <template v-slot:[`item.marca`]="{ item }">
                        <span class="table-text">
                            {{ item.marca || "-" }}
                        </span>
                    </template>

                    <!-- CATEGORÍA -->
                    <template v-slot:[`item.categoria`]="{ item }">
                        <span class="category-badge">
                            {{ item.categoria || "-" }}
                        </span>
                    </template>

                    <!-- PRODUCTO -->
                    <template v-slot:[`item.nombre`]="{ item }">
                        <div class="product-name">
                            {{ item.nombre || item.producto || "-" }}
                        </div>
                    </template>

                    <!-- DESCRIPCIÓN -->
                    <template v-slot:[`item.descripcion`]="{ item }">
                        <span
                            class="text-truncate-clickable"
                            @click="toggleDescription(item)"
                            :title="
                                item.expanded
                                    ? 'Haz clic para contraer'
                                    : 'Haz clic para expandir'
                            "
                        >
                            {{ formatDescription(item) }}
                        </span>
                    </template>

                    <!-- PRECIO COSTO -->
                    <template v-slot:[`item.precio_costo`]="{ item }">
                        <span class="price-text">
                            S/ {{ formatPrice(item.precio_costo) }}
                        </span>
                    </template>

                    <!-- PRECIO VENTA -->
                    <template v-slot:[`item.precio_venta`]="{ item }">
                        <span class="sale-price">
                            S/ {{ formatPrice(item.precio_venta) }}
                        </span>
                    </template>

                    <!-- ACCIONES -->
                    <template v-slot:[`item.action`]="{ item }">
                        <v-btn
                            icon
                            small
                            class="edit-btn"
                            @click="editarProducto(item)"
                            title="Editar producto"
                        >
                            <v-icon small>mdi-pencil-outline</v-icon>
                        </v-btn>
                    </template>

                    <!-- LOADING -->
                    <template v-slot:loading>
                        <div class="loading-state">
                            <v-progress-circular
                                indeterminate
                                size="28"
                                width="3"
                            ></v-progress-circular>

                            <span>Cargando productos...</span>
                        </div>
                    </template>

                    <!-- SIN DATOS -->
                    <template v-slot:no-data>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <v-icon>mdi-package-variant</v-icon>
                            </div>

                            <div class="empty-title">No hay productos</div>

                            <div class="empty-text">
                                No se encontraron productos con los filtros
                                actuales.
                            </div>

                            <v-btn
                                small
                                depressed
                                class="empty-btn"
                                @click="abrirNuevo"
                            >
                                <v-icon left small>mdi-plus</v-icon>
                                Crear producto
                            </v-btn>
                        </div>
                    </template>
                </v-data-table>
            </div>

            <!-- PAGINACIÓN -->
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Página {{ pagina_actual }} de {{ total_paginas || 1 }}
                </div>

                <v-pagination
                    v-model="pagina_actual"
                    :length="total_paginas"
                    circle
                    class="products-pagination"
                ></v-pagination>
            </div>
        </v-card>

        <!-- DRAWER DE FILTROS -->
        <v-navigation-drawer
            v-model="drawer"
            absolute
            bottom
            temporary
            right
            width="25%"
            class="filter-drawer"
        >
            <FiltroProducto
                :title="title"
                :tipo="tipo"
                @cerrarFiltro="drawer = false"
                v-if="tipo == 'filtrar'"
            />
        </v-navigation-drawer>

        <NuevoEditarVerProducto
            :title="title"
            :tipo="tipo"
            @cerrarModal="dialog = false"
            :item="producto"
            :dialog="dialog"
        />
    </v-container>
</template>

<script>
import { mapActions, mapState } from "vuex";
import FiltroProducto from "./FiltrosPre/FiltroProducto.vue";
import NuevoEditarVerProducto from "./NuevoRegistros/NuevoEditarVerProducto.vue";

export default {
    name: "ProductosView",

    components: {
        FiltroProducto,
        NuevoEditarVerProducto,
    },

    data() {
        return {
            drawer: false,

            title: "Filtrar Productos",

            tipo: "filtrar",

            loading: false,

            dialog: false,

            headers: [
                {
                    text: "Código",
                    value: "sku",
                    width: "120px",
                },
                {
                    text: "Marca",
                    value: "marca",
                    width: "130px",
                },
                {
                    text: "Categoría",
                    value: "categoria",
                    width: "150px",
                },
                {
                    text: "Producto",
                    value: "nombre",
                    width: "220px",
                },
                {
                    text: "Descripción",
                    value: "descripcion",
                    width: "250px",
                },
                {
                    text: "Precio Costo",
                    value: "precio_costo",
                    width: "130px",
                    align: "right",
                },
                {
                    text: "Precio Venta",
                    value: "precio_venta",
                    width: "130px",
                    align: "right",
                },
                {
                    text: "",
                    value: "action",
                    sortable: false,
                    width: "60px",
                    align: "center",
                },
            ],

            producto: {
                id: null,
            },
        };
    },

    async mounted() {
        this.cargarProductos();

        this.$store.state.mostrarMenu = false;
    },

    computed: {
        ...mapState("productsModule", [
            "products",
            "pagina_actual",
            "limite_por_pagina",
            "total_paginas",
        ]),

        pagina_actual: {
            get() {
                return this.$store.state.productsModule.pagina_actual;
            },

            async set(nuevaPagina) {
                this.$store.state.productsModule.pagina_actual = nuevaPagina;

                this.cargarProductos();
            },
        },
    },

    methods: {
        ...mapActions("productsModule", ["listadoProductos"]),

        async cargarProductos() {
            this.loading = true;

            try {
                await this.listadoProductos({
                    pagina: this.pagina_actual,
                    limite: this.limite_por_pagina,
                    codigo: this.search,
                    nombre: this.search,
                    descripcion: this.search,
                    categoria: this.search,
                    marca: this.search,
                });
            } finally {
                this.loading = false;
            }
        },

        abrirFiltro() {
            this.title = "Filtrar Productos";
            this.tipo = "filtrar";
            this.drawer = true;
        },

        abrirNuevo() {
            this.title = "Nuevo Producto";
            this.tipo = "nuevo";

            this.producto = {
                id: null,
                categoria: null,
                id_marca: null,
                sku: null,
                producto: null,
                descripcion: null,
                precio_costo: 0,
                precio_venta: 0,
                fecha_vencimiento: null,
                urlimg: null,
                tienepresentacion: false,
                controlastock: true,
                stock_minimo: 1,
            };

            this.dialog = true;
        },

        async limpiarFiltros() {
            await this.listadoProductos({
                pagina: 1,
                limite: 10,
                codigo: null,
                nombre: null,
                descripcion: null,
                categoria: null,
                marca: null,
            });
        },

        toggleDescription(item) {
            if (item.expanded === undefined) {
                this.$set(item, "expanded", true);
            } else {
                item.expanded = !item.expanded;
            }
        },

        formatDescription(item) {
            const limit = 30;
            const text = item.descripcion || "";

            if (!text) {
                return "-";
            }

            if (text.length <= limit || item.expanded) {
                return text;
            }

            return text.substring(0, limit) + "...";
        },

        formatPrice(value) {
            const number = Number(value);

            if (isNaN(number)) {
                return "0.00";
            }

            return number.toFixed(2);
        },

        editarProducto(item) {
            console.log(item);

            this.title = "Editar Producto";
            this.tipo = "editar";

            this.producto = {
                ...item,
            };

            this.dialog = true;
        },
    },
};
</script>

<style scoped>
/* =========================================================
   CONTENEDOR PRINCIPAL
   ========================================================= */

.productos-view {
    min-height: 100%;
    background: #f7f8fa;
}

/* =========================================================
   HEADER
   ========================================================= */

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.section-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: #e8f8f2;
}

.section-icon .v-icon {
    color: #18b281;
    font-size: 24px;
}

.page-title {
    font-size: 22px;
    font-weight: 700;
    line-height: 1.2;
    color: #1f2937;
}

.page-subtitle {
    margin-top: 4px;

    font-size: 13px;
    color: #8a94a6;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.action-btn {
    height: 38px !important;

    border-radius: 9px !important;

    text-transform: none !important;

    font-size: 13px !important;
    font-weight: 600 !important;

    letter-spacing: 0 !important;
}

.filter-btn {
    color: #4b5563 !important;
    background: #ffffff !important;

    border: 1px solid #e5e7eb;
}

.filter-btn .v-icon {
    color: #6b7280;
}

.new-btn {
    color: #ffffff !important;
    background: #18b281 !important;
}

.new-btn:hover {
    background: #159e73 !important;
}

.clear-btn {
    color: #6b7280 !important;
    background: #ffffff !important;

    border: 1px solid #e5e7eb;
}

/* =========================================================
   CARD PRINCIPAL
   ========================================================= */

.main-card {
    background: #ffffff !important;

    border: 1px solid #edf0f2 !important;

    border-radius: 14px !important;

    overflow: hidden;
}

/* =========================================================
   TOOLBAR
   ========================================================= */

.table-toolbar {
    min-height: 58px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 20px;
}

.toolbar-title {
    display: flex;
    align-items: center;

    color: #374151;

    font-size: 14px;
    font-weight: 700;
}

.toolbar-title .v-icon {
    color: #18b281;
    font-size: 19px;
}

.toolbar-info {
    font-size: 12px;
    color: #9ca3af;
}

/* =========================================================
   TABLA
   ========================================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.products-table {
    border-radius: 0 !important;
}

.products-table >>> table {
    border-collapse: collapse;
}

.products-table >>> thead tr {
    background: #fafbfc;
}

.products-table >>> thead th {
    height: 48px !important;

    padding: 0 14px !important;

    border-bottom: 1px solid #edf0f2 !important;

    color: #8a94a6 !important;

    font-size: 11px !important;
    font-weight: 700 !important;

    text-transform: uppercase;

    letter-spacing: 0.03em;
}

.products-table >>> tbody tr {
    transition: background 0.15s ease;
}

.products-table >>> tbody tr:hover {
    background: #fafcfb !important;
}

.products-table >>> tbody td {
    height: 58px !important;

    padding: 8px 14px !important;

    border-bottom: 1px solid #f0f2f4 !important;

    color: #4b5563;

    font-size: 13px;
}

/* =========================================================
   DATOS
   ========================================================= */

.sku-text {
    display: inline-block;

    padding: 4px 8px;

    border-radius: 6px;

    background: #f4f6f8;

    color: #667085;

    font-size: 12px;
    font-weight: 600;
}

.table-text {
    color: #667085;

    font-size: 13px;
}

.category-badge {
    display: inline-block;

    max-width: 140px;

    padding: 4px 9px;

    overflow: hidden;

    border-radius: 6px;

    background: #f1f5f9;

    color: #64748b;

    font-size: 11px;
    font-weight: 600;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-name {
    color: #1f2937;

    font-size: 13px;
    font-weight: 600;
}

.price-text {
    color: #6b7280;

    font-size: 13px;
    font-weight: 500;
}

.sale-price {
    color: #18a879;

    font-size: 13px;
    font-weight: 700;
}

/* =========================================================
   DESCRIPCIÓN
   ========================================================= */

.text-truncate-clickable {
    display: inline-block;

    max-width: 220px;

    overflow: hidden;

    color: #7b8494;

    cursor: pointer;

    font-size: 12px;

    text-overflow: ellipsis;
    white-space: nowrap;

    user-select: none;

    transition: color 0.2s ease;
}

.text-truncate-clickable:hover {
    color: #18a879;
}

/* =========================================================
   BOTÓN EDITAR
   ========================================================= */

.edit-btn {
    color: #7b8494 !important;

    background: transparent !important;
}

.edit-btn:hover {
    color: #18b281 !important;

    background: #e8f8f2 !important;
}

/* =========================================================
   LOADING
   ========================================================= */

.loading-state {
    min-height: 180px;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;

    gap: 12px;

    color: #8a94a6;

    font-size: 13px;
}

/* =========================================================
   EMPTY STATE
   ========================================================= */

.empty-state {
    min-height: 280px;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;

    padding: 40px 20px;
}

.empty-icon {
    width: 56px;
    height: 56px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 14px;

    border-radius: 16px;

    background: #f1f8f5;
}

.empty-icon .v-icon {
    color: #18b281;
    font-size: 28px;
}

.empty-title {
    color: #374151;

    font-size: 15px;
    font-weight: 700;
}

.empty-text {
    max-width: 360px;

    margin-top: 5px;

    color: #9ca3af;

    font-size: 12px;

    text-align: center;
}

.empty-btn {
    margin-top: 18px;

    color: #ffffff !important;

    background: #18b281 !important;

    border-radius: 8px !important;

    text-transform: none !important;

    font-size: 12px !important;
}

/* =========================================================
   PAGINACIÓN
   ========================================================= */

.pagination-wrapper {
    min-height: 70px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 20px;

    border-top: 1px solid #edf0f2;
}

.pagination-info {
    color: #9ca3af;

    font-size: 12px;
}

.products-pagination >>> .v-pagination__item {
    box-shadow: none !important;

    border: 1px solid #edf0f2;

    color: #667085;

    font-size: 12px;
}

.products-pagination >>> .v-pagination__item--active {
    color: #ffffff !important;

    background: #18b281 !important;

    border-color: #18b281 !important;
}

.products-pagination >>> .v-pagination__navigation {
    box-shadow: none !important;

    border: 1px solid #edf0f2;

    color: #667085;
}

/* =========================================================
   DRAWER
   ========================================================= */

.filter-drawer {
    border-left: 1px solid #edf0f2;

    box-shadow: -8px 0 30px rgba(15, 23, 42, 0.08);
}

/* =========================================================
   MODAL
   ========================================================= */

.product-modal {
    border-radius: 14px !important;

    overflow: hidden;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 960px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-actions {
        width: 100%;

        flex-wrap: wrap;
    }

    .action-btn {
        flex: 1;
    }
}

@media (max-width: 600px) {
    .productos-view {
        padding: 12px !important;
    }

    .page-title {
        font-size: 19px;
    }

    .header-actions {
        display: grid;

        grid-template-columns: 1fr 1fr;

        width: 100%;
    }

    .new-btn {
        grid-column: span 2;
    }

    .table-toolbar {
        padding: 0 14px;
    }

    .pagination-wrapper {
        align-items: flex-start;
        flex-direction: column;

        gap: 8px;

        padding: 12px 14px;
    }
}
</style>
