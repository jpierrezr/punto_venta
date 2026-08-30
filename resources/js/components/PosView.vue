<template>
    <v-container fluid class="pos-container">
        <!-- =========================================================
             CONTENIDO PRINCIPAL
        ========================================================== -->
        <v-row class="main-row no-gutters">
            <!-- =====================================================
                 COLUMNA IZQUIERDA - VENTAS
            ====================================================== -->
            <v-col cols="12" lg="8" class="left-column">
                <v-card class="sales-card" elevation="0">
                    <!-- Tabs de ventas -->
                    <div class="sales-header">
                        <div class="sales-title">
                            <div class="section-icon green-icon">
                                <v-icon small>mdi-receipt-text-outline</v-icon>
                            </div>

                            <div>
                                <h2>Ventas abiertas</h2>
                                <span>
                                    {{ ventas.length }}
                                    {{
                                        ventas.length === 1
                                            ? "venta activa"
                                            : "ventas activas"
                                    }}
                                </span>
                            </div>
                        </div>

                        <v-btn
                            class="new-sale-btn"
                            depressed
                            small
                            @click="anadirVentana"
                        >
                            <v-icon left small>mdi-plus</v-icon>
                            Nueva venta
                        </v-btn>
                    </div>

                    <div class="sale-tabs-wrapper">
                        <v-tabs
                            v-model="tabIndex"
                            background-color="transparent"
                            color="#18B281"
                            class="sale-tabs"
                            show-arrows
                        >
                            <v-tab
                                v-for="(venta, index) in ventas"
                                :key="index"
                            >
                                <span class="sale-tab-number">
                                    {{ index + 1 }}
                                </span>
                                Venta {{ index + 1 }}
                            </v-tab>
                        </v-tabs>
                    </div>

                    <v-tabs-items v-model="tabIndex" class="sale-tabs-items">
                        <v-tab-item
                            v-for="(venta, index) in ventas"
                            :key="index"
                            :value="index"
                        >
                            <Venta :venta="venta" :id="index" />
                        </v-tab-item>
                    </v-tabs-items>
                </v-card>

                <!-- =================================================
                     ACCIONES + RESUMEN
                ================================================== -->
                <v-row class="bottom-row">
                    <!-- Acciones -->
                    <v-col cols="12" md="7">
                        <v-card class="actions-card" elevation="0">
                            <div class="card-mini-title">
                                <v-icon small>
                                    mdi-lightning-bolt-outline
                                </v-icon>
                                Acciones
                            </div>

                            <v-row>
                                <v-col cols="12" sm="6">
                                    <v-btn
                                        block
                                        class="secondary-action"
                                        depressed
                                        @click="anadirVentana"
                                    >
                                        <v-icon left small>
                                            mdi-tab-plus
                                        </v-icon>
                                        Nueva ventana
                                    </v-btn>
                                </v-col>

                                <v-col cols="12" sm="6">
                                    <v-btn
                                        block
                                        class="secondary-action"
                                        depressed
                                    >
                                        <v-icon left small>
                                            mdi-file-document-multiple-outline
                                        </v-icon>
                                        Ver proformas
                                    </v-btn>
                                </v-col>

                                <v-col cols="12" sm="6">
                                    <v-btn
                                        block
                                        class="secondary-action"
                                        depressed
                                        :loading="loadingProforma"
                                        @click="guardarProforma"
                                    >
                                        <v-icon left small>
                                            mdi-file-document-edit-outline
                                        </v-icon>
                                        Generar proforma
                                    </v-btn>
                                </v-col>

                                <v-col cols="12" sm="6" v-if="tabIndex !== 0">
                                    <v-btn
                                        block
                                        class="cancel-action"
                                        depressed
                                    >
                                        <v-icon left small>
                                            mdi-close-circle-outline
                                        </v-icon>
                                        Anular venta
                                    </v-btn>
                                </v-col>
                            </v-row>

                            <v-btn
                                block
                                class="confirm-action"
                                depressed
                                :loading="loadingVenta"
                                @click="guardarVenta"
                            >
                                <v-icon left> mdi-check-circle-outline </v-icon>
                                Generar venta
                                <v-icon right small> mdi-arrow-right </v-icon>
                            </v-btn>
                        </v-card>
                    </v-col>

                    <!-- Resumen -->
                    <v-col cols="12" md="5">
                        <v-card class="summary-card" elevation="0">
                            <div class="summary-header">
                                <div>
                                    <span>RESUMEN</span>
                                    <h3>Total de la venta</h3>
                                </div>

                                <div class="summary-icon">
                                    <v-icon
                                        >mdi-calculator-variant-outline</v-icon
                                    >
                                </div>
                            </div>

                            <div class="summary-lines">
                                <div class="summary-line">
                                    <span>Subtotal</span>
                                    <strong>
                                        S/. {{ calcularSubTotal() }}
                                    </strong>
                                </div>

                                <div class="summary-line discount-line">
                                    <span> Descuento </span>
                                    <strong>
                                        - S/. {{ calcularDescuento() }}
                                    </strong>
                                </div>
                            </div>

                            <div class="total-line">
                                <span>TOTAL</span>
                                <strong> S/. {{ calcularTotal() }} </strong>
                            </div>

                            <div class="payment-section">
                                <v-text-field
                                    label="Pago recibido"
                                    outlined
                                    dense
                                    hide-details
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    v-model.number="pagocon"
                                    prepend-inner-icon="mdi-cash"
                                    class="payment-field"
                                ></v-text-field>

                                <div
                                    class="change-box"
                                    :class="
                                        vuelto() >= 0
                                            ? 'change-positive'
                                            : 'change-negative'
                                    "
                                >
                                    <span>Vuelto</span>
                                    <strong> S/. {{ vuelto() }} </strong>
                                </div>
                            </div>
                        </v-card>
                    </v-col>
                </v-row>
            </v-col>

            <!-- =====================================================
                 COLUMNA DERECHA - PRODUCTOS
            ====================================================== -->
            <v-col cols="12" lg="4" class="right-column">
                <v-card class="products-card" elevation="0">
                    <!-- Cabecera -->
                    <div class="products-header">
                        <div class="products-title">
                            <div class="section-icon purple-icon">
                                <v-icon small>
                                    mdi-package-variant-closed
                                </v-icon>
                            </div>

                            <div>
                                <h2>Productos</h2>
                                <span> Agrega productos a la venta </span>
                            </div>
                        </div>
                    </div>

                    <!-- Información del punto de venta -->
                    <div class="seller-info">
                        <div class="seller-field">
                            <span>VENDEDOR</span>
                            <strong>{{ vendedor || "—" }}</strong>
                        </div>

                        <div class="seller-divider"></div>

                        <div class="seller-field">
                            <span>PUNTO DE VENTA</span>
                            <strong>{{ puntoVenta || "—" }}</strong>
                        </div>
                    </div>

                    <!-- Buscador -->
                    <div class="search-wrapper">
                        <v-text-field
                            label="Buscar producto"
                            v-model="buscarProducto"
                            outlined
                            dense
                            hide-details
                            clearable
                            prepend-inner-icon="mdi-magnify"
                            class="product-search"
                        ></v-text-field>
                    </div>

                    <!-- Categorías -->
                    <div class="categories-section">
                        <div class="categories-title">
                            <span>Categorías</span>

                            <small> Desliza para ver más </small>
                        </div>

                        <v-tabs
                            background-color="transparent"
                            color="#18B281"
                            class="category-tabs"
                            show-arrows
                            next-icon="mdi-chevron-right"
                            prev-icon="mdi-chevron-left"
                        >
                            <v-tab
                                v-for="(cat, index) in categorias"
                                :key="index"
                                @click="filtrarCategoria(cat.categoria)"
                            >
                                {{ cat.categoria }}
                            </v-tab>
                        </v-tabs>
                    </div>

                    <v-divider></v-divider>

                    <!-- Productos -->
                    <div
                        :class="
                            products.length > 6
                                ? 'products-scroll'
                                : 'products-grid-wrapper'
                        "
                    >
                        <v-row class="products-grid">
                            <v-col
                                cols="6"
                                sm="4"
                                md="4"
                                xl="4"
                                v-for="(product, index) in products"
                                :key="index"
                                class="product-col"
                            >
                                <div
                                    class="product-item"
                                    @click="anadir(product)"
                                >
                                    <!-- Precio -->
                                    <div class="product-price">
                                        S/. {{ product.precio_venta }}
                                    </div>

                                    <!-- Imagen -->
                                    <div class="product-image-wrapper">
                                        <v-img
                                            :src="
                                                product.urlimg ||
                                                '../images/png/no-photo.png'
                                            "
                                            height="82"
                                            contain
                                            class="product-image"
                                        ></v-img>
                                    </div>

                                    <!-- Nombre -->
                                    <center>
                                        <div class="product-name">
                                            {{ product.nombre }}
                                        </div>
                                    </center>
                                </div>
                            </v-col>

                            <!-- Sin productos -->
                            <v-col v-if="products.length === 0" cols="12">
                                <div class="empty-products">
                                    <div class="empty-product-icon">
                                        <v-icon>
                                            mdi-package-variant-remove
                                        </v-icon>
                                    </div>

                                    <strong>
                                        No se encontraron productos
                                    </strong>

                                    <span>
                                        Prueba con otro término de búsqueda.
                                    </span>
                                </div>
                            </v-col>
                        </v-row>
                    </div>
                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<script>
import { mapState, mapActions } from "vuex";
import Venta from "../components/pos/Venta.vue";
import { v4 as uuidv4 } from "uuid";
import Swal from "sweetalert2";

export default {
    name: "PosView",

    components: {
        Venta,
    },

    data() {
        return {
            tabIndex: 0,

            ventas: [
                {
                    lstProductos: [],
                    id_tipodocumentoventa: 1,
                    id_cliente: null,
                    serieCorrelativo: {},
                },
            ],

            buscarProducto: "",
            pagocon: 0,
            categoria: "",
            vendedor: "",
            puntoVenta: "",
            Idempotency_Key: [],
            loadingProforma: false,
            loadingVenta: false,
        };
    },

    async mounted() {
        this.vendedor = JSON.parse(localStorage.getItem("user")).nombre;

        this.initValue();

        this.$store.state.mostrarMenu = false;
    },

    computed: {
        ...mapState("productsModule", ["products", "categorias"]),

        ...mapState("tipoDocumentoVentaModule", ["tipoDocumentoVenta"]),

        ...mapState("puntoVentaModule", ["puntoVentas"]),
    },

    methods: {
        ...mapActions("productsModule", [
            "buscarProductosParaPos",
            "buscarProductosCategoria",
        ]),

        ...mapActions("tipoDocumentoVentaModule", ["cargarTipoDocumentoVenta"]),

        ...mapActions("puntoVentaModule", ["cargarPuntoVentas"]),

        ...mapActions("sales", ["setProforma", "setVenta"]),

        async initValue() {
            this.ventas = [
                {
                    lstProductos: [],
                    id_tipodocumentoventa: 1,
                    id_cliente: null,
                    serieCorrelativo: {},
                },
            ];

            this.pagocon = 0;

            await Promise.all([
                this.cargarPuntoVentas(),

                this.buscarProductosParaPos({
                    nombre: "",
                    marca: "",
                    categoria: "",
                }),

                this.buscarProductosCategoria({}),

                this.cargarTipoDocumentoVenta(),
            ]);

            this.puntoVenta = this.puntoVentas[0].descripcion;

            this.ventas[this.tabIndex].Idempotency_Key = uuidv4();
        },

        anadir(producto) {
            let ventaActual = this.ventas[this.tabIndex];

            let prod = ventaActual.lstProductos.find(
                (v) => v.id === producto.id
            );

            if (prod) {
                prod.cantidad++;
            } else {
                ventaActual.lstProductos.unshift({
                    ...producto,
                    cantidad: 1,
                    descuento: 0,
                });
            }
        },

        anadirVentana() {
            this.ventas.push({
                lstProductos: [],
                id_tipodocumentoventa: 1,
                id_cliente: null,
                serieCorrelativo: {},
            });

            this.tabIndex = this.ventas.length - 1;

            this.ventas[this.tabIndex].Idempotency_Key = uuidv4();
        },

        async filtrarCategoria(categoriaSeleccionada) {
            this.categoria =
                categoriaSeleccionada === "Todos" ? "" : categoriaSeleccionada;

            await this.buscarProductosParaPos({
                nombre: this.buscarProducto,
                marca: "",
                categoria: this.categoria,
            });
        },

        calcularSubTotal() {
            let venta = this.ventas[this.tabIndex];

            if (!venta || !venta.lstProductos) {
                return "0.00";
            }

            let total = venta.lstProductos.reduce(
                (sum, p) =>
                    sum + Number(p.precio_venta) * Number(p.cantidad || 0),
                0
            );

            return total.toFixed(2);
        },

        calcularDescuento() {
            let venta = this.ventas[this.tabIndex];

            if (!venta || !venta.lstProductos) {
                return "0.00";
            }

            let totalDesc = venta.lstProductos.reduce((sum, p) => {
                let desc = p.descuento ? Number(p.descuento) : 0;

                return (
                    sum +
                    (Number(p.precio_venta) * Number(p.cantidad || 0) * desc) /
                        100
                );
            }, 0);

            return totalDesc.toFixed(2);
        },

        calcularTotal() {
            let sub = parseFloat(this.calcularSubTotal());

            let desc = parseFloat(this.calcularDescuento());

            return (sub - desc).toFixed(2);
        },

        vuelto() {
            let pago = Number(this.pagocon) || 0;

            let total = parseFloat(this.calcularTotal()) || 0;

            if (pago === 0) {
                return "0.00";
            }

            return (pago - total).toFixed(2);
        },

        async guardarProforma() {
            let venta = this.ventas[this.tabIndex];

            if (venta.lstProductos.length == 0) {
                return;
            }

            this.loadingProforma = true;

            let res = await this.setProforma(venta);

            this.loadingProforma = false;

            if (this.ventas.length > 1) {
                this.ventas.splice(this.tabIndex, 1);
            } else {
                this.initValue();
            }

            Swal.fire({
                icon: "success",
                title: res.mensaje,
                html: `Correlativo: ${res.data.anio} - ${res.data.numero}`,
            });
        },

        async guardarVenta() {
            let res = await this.setVenta(this.ventas[this.tabIndex]);

            if (res.estadoflag) {
                Swal.fire({
                    icon: "success",
                    title: "Confirmación",
                    text: res.mensaje,
                });
            }

            if (this.ventas.length > 1) {
                this.ventas.splice(this.tabIndex, 1);
            } else {
                this.initValue();
            }
        },
    },

    watch: {
        async buscarProducto(nuevoValor) {
            await this.buscarProductosParaPos({
                nombre: nuevoValor,
                marca: "",
                categoria: this.categoria,
            });
        },
    },
};
</script>

<style scoped>
/* =========================================================
   VARIABLES
========================================================= */
.pos-container {
    --green: #18b281;
    --red: #e23853;
    --yellow: #dac45b;
    --purple: #7a398c;
    --platinum: #e4e7eb;
    --navy: #153f5e;

    min-height: 100vh;
    padding: 1rem 28px 32px;
    background: #f4f7f9;
}

/* =========================================================
   HEADER
========================================================= */
.pos-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    border-radius: 12px;

    color: #ffffff;
    background: var(--navy);

    box-shadow: 0 8px 18px rgba(21, 63, 94, 0.18);
}

.header-overline {
    display: block;

    color: var(--green);

    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.7px;
}

.header-title h1 {
    margin: 2px 0 2px;

    color: var(--navy);

    font-size: 25px;
    line-height: 1.2;
    font-weight: 900;
}

.header-title p {
    margin: 0;

    color: #7d8b97;

    font-size: 12px;
}

.operator-info {
    display: flex;
    align-items: center;
    gap: 10px;

    min-width: 190px;
    padding: 10px 14px;

    border: 1px solid var(--platinum);
    border-radius: 11px;

    background: #ffffff;
}

.operator-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    border-radius: 9px;

    color: var(--navy);
    background: rgba(21, 63, 94, 0.08);
}

.operator-info span {
    display: block;

    color: #94a0aa;

    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.operator-info strong {
    display: block;

    max-width: 130px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: var(--navy);

    font-size: 12px;
}

/* =========================================================
   CARDS
========================================================= */
.sales-card,
.products-card,
.actions-card,
.summary-card {
    border: 1px solid var(--platinum) !important;
    border-radius: 14px !important;

    background: #ffffff !important;

    box-shadow: 0 5px 20px rgba(21, 63, 94, 0.055) !important;
}

/* =========================================================
   SALES
========================================================= */
.sales-header,
.products-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 18px 20px;
}

.sales-title,
.products-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.section-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 38px;
    height: 38px;

    border-radius: 10px;
}

.green-icon {
    color: var(--green);
    background: rgba(24, 178, 129, 0.1);
}

.purple-icon {
    color: var(--purple);
    background: rgba(122, 57, 140, 0.1);
}

.sales-title h2,
.products-title h2 {
    margin: 0;

    color: var(--navy);

    font-size: 15px;
    font-weight: 900;
}

.sales-title span,
.products-title span {
    display: block;

    margin-top: 2px;

    color: #8a98a3;

    font-size: 11px;
}

.new-sale-btn {
    border-radius: 8px !important;

    color: #ffffff !important;
    background: var(--green) !important;

    font-size: 11px;
    font-weight: 800;

    text-transform: none;
}

.sale-tabs-wrapper {
    padding: 0 20px;

    border-top: 1px solid #eef1f3;
    border-bottom: 1px solid #e5eaed;

    background: #f8fafb;
}

.sale-tabs {
    min-height: 45px;
}

::v-deep .sale-tabs .v-tab {
    min-width: 110px;
    height: 45px;

    color: #7b8994 !important;

    font-size: 11px;
    font-weight: 800;

    text-transform: none;
}

::v-deep .sale-tabs .v-tab--active {
    color: var(--navy) !important;
}

.sale-tab-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 20px;
    height: 20px;

    margin-right: 7px;

    border-radius: 50%;

    color: var(--navy);
    background: var(--platinum);

    font-size: 9px;
    font-weight: 900;
}

::v-deep .sale-tabs .v-tab--active .sale-tab-number {
    color: #ffffff;
    background: var(--green);
}

::v-deep .sale-tabs-slider {
    background: var(--green) !important;
}

.sale-tabs-items {
    background: transparent !important;
}

/* =========================================================
   BOTTOM
========================================================= */
.bottom-row {
    margin-top: 18px;
}

.actions-card {
    padding: 18px;
}

.card-mini-title {
    display: flex;
    align-items: center;
    gap: 7px;

    margin-bottom: 13px;

    color: var(--navy);

    font-size: 12px;
    font-weight: 900;
}

.card-mini-title .v-icon {
    color: var(--yellow);
}

.secondary-action,
.cancel-action {
    min-height: 39px !important;

    border-radius: 8px !important;

    color: var(--navy) !important;
    background: #f2f5f7 !important;

    font-size: 10px;
    font-weight: 800;

    text-transform: none;
}

.secondary-action:hover {
    background: var(--platinum) !important;
}

.cancel-action {
    color: var(--red) !important;
    background: rgba(226, 56, 83, 0.07) !important;
}

.confirm-action {
    min-height: 47px !important;

    margin-top: 8px;

    border-radius: 9px !important;

    color: #ffffff !important;
    background: var(--green) !important;

    font-size: 12px;
    font-weight: 900;

    text-transform: none;

    box-shadow: 0 7px 16px rgba(24, 178, 129, 0.2) !important;
}

.confirm-action:hover {
    background: #129c70 !important;
}

/* =========================================================
   SUMMARY
========================================================= */
.summary-card {
    padding: 18px;
}

.summary-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.summary-header span {
    color: var(--green);

    font-size: 9px;
    font-weight: 900;
    letter-spacing: 1.3px;
}

.summary-header h3 {
    margin: 2px 0 0;

    color: var(--navy);

    font-size: 14px;
    font-weight: 900;
}

.summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    border-radius: 9px;

    color: var(--navy);
    background: rgba(21, 63, 94, 0.08);
}

.summary-lines {
    margin-top: 16px;
}

.summary-line {
    display: flex;
    justify-content: space-between;

    padding: 7px 0;

    color: #687784;

    font-size: 11px;
}

.summary-line strong {
    color: var(--navy);
}

.discount-line strong {
    color: var(--red);
}

.total-line {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-top: 7px;
    padding: 13px 0;

    border-top: 1px solid var(--platinum);
    border-bottom: 1px solid var(--platinum);
}

.total-line span {
    color: #82909b;

    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1px;
}

.total-line strong {
    color: var(--navy);

    font-size: 23px;
    font-weight: 900;
}

.payment-section {
    display: flex;
    align-items: center;
    gap: 10px;

    margin-top: 15px;
}

.payment-field {
    flex: 1;
}

::v-deep .payment-field .v-input__slot {
    min-height: 42px !important;

    border-radius: 8px !important;
}

::v-deep .payment-field.v-text-field--outlined fieldset {
    border-color: #dce3e8 !important;
}

::v-deep .payment-field.v-text-field--outlined.v-input--is-focused fieldset {
    border-color: var(--green) !important;
}

.change-box {
    display: flex;
    flex-direction: column;
    justify-content: center;

    min-width: 105px;
    min-height: 42px;

    padding: 5px 10px;

    border-radius: 8px;
}

.change-box span {
    font-size: 9px;
    font-weight: 800;
}

.change-box strong {
    font-size: 13px;
    font-weight: 900;
}

.change-positive {
    color: var(--green);
    background: rgba(24, 178, 129, 0.09);
}

.change-negative {
    color: var(--red);
    background: rgba(226, 56, 83, 0.09);
}

/* =========================================================
   PRODUCTS
========================================================= */
.products-card {
    overflow: hidden;
}

.product-count {
    display: flex;
    align-items: center;
    justify-content: center;

    min-width: 28px;
    height: 28px;

    padding: 0 8px;

    border-radius: 8px;

    color: var(--purple);
    background: rgba(122, 57, 140, 0.09);

    font-size: 11px;
    font-weight: 900;
}

.seller-info {
    display: flex;

    margin: 0 18px 14px;
    padding: 12px;

    border-radius: 9px;

    background: #f6f8fa;
}

.seller-field {
    flex: 1;
    min-width: 0;
}

.seller-field span {
    display: block;

    color: #94a0aa;

    font-size: 8px;
    font-weight: 900;
    letter-spacing: 0.8px;
}

.seller-field strong {
    display: block;

    margin-top: 3px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: var(--navy);

    font-size: 11px;
}

.seller-divider {
    width: 1px;

    margin: 0 12px;

    background: #dfe5e9;
}

.search-wrapper {
    padding: 0 18px 12px;
}

.product-search {
    margin: 0 !important;
}

::v-deep .product-search .v-input__slot {
    min-height: 42px !important;

    border-radius: 9px !important;

    background: #ffffff !important;
}

::v-deep .product-search.v-text-field--outlined fieldset {
    border-color: #dce3e8 !important;
}

::v-deep .product-search.v-text-field--outlined.v-input--is-focused fieldset {
    border-color: var(--green) !important;
}

.categories-section {
    padding: 0 18px 11px;
}

.categories-title {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-bottom: 4px;
}

.categories-title span {
    color: var(--navy);

    font-size: 10px;
    font-weight: 900;
}

.categories-title small {
    color: #a0aab2;

    font-size: 8px;
}

.category-tabs {
    min-height: 38px;
}

::v-deep .category-tabs .v-tab {
    min-width: auto;
    height: 34px;

    padding: 0 10px;

    color: #7d8b96 !important;

    font-size: 10px;
    font-weight: 800;

    text-transform: none;
}

::v-deep .category-tabs .v-tab--active {
    color: var(--green) !important;
}

::v-deep .category-tabs .v-tabs-slider {
    background: var(--green) !important;
}

/* =========================================================
   PRODUCT GRID
========================================================= */
.products-scroll {
    max-height: 530px;

    padding: 8px 12px 14px;

    overflow-y: auto;
    overflow-x: hidden;
}

.products-grid-wrapper {
    padding: 8px 12px 14px;
}

.products-grid {
    margin: 0;
}

.product-col {
    padding: 5px;
}

.product-item {
    position: relative;

    min-height: 172px;

    padding: 8px;

    border: 1px solid #e5eaed;
    border-radius: 10px;

    background: #ffffff;

    cursor: pointer;

    transition: transform 0.16s ease, box-shadow 0.16s ease,
        border-color 0.16s ease;
}

.product-item:hover {
    transform: translateY(-2px);

    border-color: rgba(24, 178, 129, 0.45);

    box-shadow: 0 7px 18px rgba(21, 63, 94, 0.1);
}

.product-price {
    display: inline-block;

    padding: 4px 7px;

    border-radius: 6px;

    color: #ffffff;
    background: var(--navy);

    font-size: 12px;
    font-weight: 900;
}

.product-image-wrapper {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    height: 91px;

    margin: 4px 0;
}

.product-image {
    width: 100%;
}

.add-product {
    position: absolute;
    right: 1px;
    bottom: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 24px;
    height: 24px;

    border-radius: 7px;

    color: #ffffff;
    background: var(--green);

    opacity: 0;

    transform: scale(0.85);

    transition: opacity 0.15s ease, transform 0.15s ease;
}

.product-item:hover .add-product {
    opacity: 1;
    transform: scale(1.5);
}

.product-name {
    display: -webkit-box;

    overflow: hidden;

    color: var(--navy);

    font-size: 12px;
    font-weight: 800;
    line-height: 1.35;

    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.empty-products {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    min-height: 250px;

    text-align: center;
}

.empty-product-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 55px;
    height: 55px;

    margin-bottom: 10px;

    border-radius: 50%;

    color: var(--purple);
    background: rgba(122, 57, 140, 0.08);
}

.empty-products strong {
    color: var(--navy);

    font-size: 12px;
}

.empty-products span {
    margin-top: 4px;

    color: #94a0aa;

    font-size: 10px;
}

/* =========================================================
   SCROLLBAR
========================================================= */
.products-scroll::-webkit-scrollbar {
    width: 5px;
}

.products-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.products-scroll::-webkit-scrollbar-thumb {
    border-radius: 10px;
    background: #cbd5dc;
}

/* =========================================================
   RESPONSIVE
========================================================= */
@media (max-width: 1260px) {
    .pos-container {
        padding: 20px;
    }

    .products-scroll {
        max-height: 470px;
    }
}

@media (max-width: 960px) {
    .pos-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .operator-info {
        width: 100%;
    }

    .right-column {
        margin-top: 4px;
    }

    .products-scroll {
        max-height: 520px;
    }
}

@media (max-width: 600px) {
    .pos-container {
        padding: 14px;
    }

    .header-title h1 {
        font-size: 21px;
    }

    .header-icon {
        width: 42px;
        height: 42px;
    }

    .sales-header,
    .products-header {
        padding: 15px;
    }

    .new-sale-btn {
        padding: 0 9px !important;
    }

    .seller-info {
        margin-left: 14px;
        margin-right: 14px;
    }

    .payment-section {
        align-items: stretch;
        flex-direction: column;
    }

    .change-box {
        width: 100%;
    }

    .summary-total strong {
        font-size: 20px;
    }
}
.main-row {
    margin: 0 !important;
    align-items: flex-start;
}

.left-column {
    padding: 0 8px 0 0 !important;
}

.right-column {
    padding: 0 0 0 8px !important;
}

/* Evita que el contenido de las tarjetas genere separación adicional */
.sales-card,
.products-card {
    width: 100%;
    margin: 0 !important;
}

@media (max-width: 1263px) {
    .left-column,
    .right-column {
        padding: 0 !important;
    }

    .right-column {
        margin-top: 18px !important;
    }
}
</style>
