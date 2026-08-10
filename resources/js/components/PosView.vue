<template>
    <v-container fluid>
        <v-row align="start">
            <v-col cols="12" md="8" align-self="start">
                <v-tabs
                    v-model="tabIndex"
                    background-color="#0D47A1"
                    dark
                    center-active
                >
                    <v-tab v-for="(venta, index) in ventas" :key="index">
                        Venta {{ index + 1 }}
                    </v-tab>
                </v-tabs>

                <v-tabs-items v-model="tabIndex">
                    <v-tab-item
                        v-for="(venta, index) in ventas"
                        :key="index"
                        :value="index"
                    >
                        <Venta :venta="venta" :id="index" />
                    </v-tab-item>
                </v-tabs-items>

                <v-row>
                    <v-col cols="12" md="4" class="px-10">
                        <v-btn
                            block
                            rounded
                            class="my-1"
                            color="info"
                            @click="anadirVentana"
                        >
                            Nueva Ventana
                        </v-btn>
                        <v-btn block rounded class="my-1 btn-action">
                            Ver Proformas
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="4" class="px-10">
                        <v-btn
                            block
                            rounded
                            class="my-1 btn-action"
                            @click="guardarProforma"
                            :loading="loadingProforma"
                        >
                            Generar Proforma
                        </v-btn>
                        <v-btn
                            block
                            rounded
                            class="my-1 btn-confirm"
                            :loading="loadingVenta"
                            @click="guardarVenta"
                        >
                            Generar Venta
                        </v-btn>
                        <v-btn
                            block
                            rounded
                            class="my-1"
                            color="error"
                            v-if="tabIndex !== 0"
                        >
                            Anular Venta
                        </v-btn>
                    </v-col>

                    <v-col cols="12" md="4">
                        <v-simple-table>
                            <tbody>
                                <tr style="background: #e3f2fd">
                                    <td></td>
                                    <td>SubTotal</td>
                                    <td>S/. {{ calcularSubTotal() }}</td>
                                </tr>
                                <tr style="background: #ffebee">
                                    <td></td>
                                    <td>Descuento</td>
                                    <td>- S/. {{ calcularDescuento() }}</td>
                                </tr>
                                <tr style="background: #e8f5e9">
                                    <td></td>
                                    <td>Total</td>
                                    <td>
                                        <b>S/. {{ calcularTotal() }}</b>
                                    </td>
                                </tr>
                            </tbody>
                        </v-simple-table>

                        <v-row>
                            <v-col cols="12" md="6">
                                <v-text-field
                                    label="Pagó Con"
                                    outlined
                                    class="mt-5"
                                    dense
                                    type="number"
                                    step="0.01"
                                    v-model.number="pagocon"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" md="6" class="d-flex align-center">
                                <p class="mb-0 font-weight-bold">
                                    Vuelto:
                                    <span
                                        :class="
                                            vuelto() >= 0
                                                ? 'green--text'
                                                : 'red--text'
                                        "
                                        >S/. {{ vuelto() }}</span
                                    >
                                </p>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-col>

            <v-col cols="12" md="4" align-self="start" class="dvRigth">
                <v-row>
                    <v-col cols="12" md="6" class="py-1">
                        <v-text-field
                            class="my-1"
                            readonly
                            outlined
                            label="Vendedor"
                            v-model="vendedor"
                            dense
                            hide-details
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="6" class="py-1">
                        <v-text-field
                            class="my-1"
                            readonly
                            outlined
                            label="P. Venta"
                            v-model="puntoVenta"
                            dense
                            hide-details
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" class="py-1">
                        <v-tabs
                            background-color="#01579B"
                            dark
                            next-icon="mdi-arrow-right-bold-box-outline"
                            prev-icon="mdi-arrow-left-bold-box-outline"
                            show-arrows
                        >
                            <v-tabs-slider color="#01579B"></v-tabs-slider>
                            <v-tab
                                @click="filtrarCategoria(cat.categoria)"
                                v-for="(cat, index) in categorias"
                                :key="index"
                            >
                                {{ cat.categoria }}
                            </v-tab>
                        </v-tabs>
                    </v-col>
                    <v-col cols="12" class="py-1">
                        <v-text-field
                            label="Buscar Producto"
                            id="id"
                            outlined
                            v-model="buscarProducto"
                            dense
                            hide-details
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" class="pt-0">
                        <div
                            :class="
                                products.length > 6
                                    ? 'scroll-rigth px-2'
                                    : 'px-2'
                            "
                        >
                            <v-row class="pt-0">
                                <v-col
                                    class="pt-2"
                                    cols="12"
                                    sm="6"
                                    md="4"
                                    v-for="(product, index) in products"
                                    :key="index"
                                >
                                    <div
                                        class="clsProductos"
                                        @click="anadir(product)"
                                    >
                                        <p
                                            style="
                                                background: #000000;
                                                color: #ffffff;
                                            "
                                            class="mb-1"
                                        >
                                            <b
                                                >S/.
                                                {{ product.precio_venta }}</b
                                            >
                                        </p>
                                        <v-img
                                            :src="
                                                product.urlimg ||
                                                '../images/png/no-photo.png'
                                            "
                                            height="80"
                                            contain
                                            class="my-5"
                                        ></v-img>
                                        <p class="mb-0 text-caption">
                                            <b>{{ product.nombre }}</b>
                                        </p>
                                    </div>
                                </v-col>
                            </v-row>
                        </div>
                    </v-col>
                </v-row>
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
    components: { Venta },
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
            // 🎯 Ahora las nuevas pestañas heredan correctamente el tipo documento 1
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
            // 🎯 Si presiona "Todos", limpiamos la variable local para que el watcher mande un string vacío a Laravel
            this.categoria =
                categoriaSeleccionada === "Todos" ? "" : categoriaSeleccionada;

            await this.buscarProductosParaPos({
                nombre: this.buscarProducto,
                marca: "",
                categoria: this.categoria, // Mandamos la variable limpia
            });
        },

        calcularSubTotal() {
            let venta = this.ventas[this.tabIndex];
            if (!venta || !venta.lstProductos) return "0.00";
            let total = venta.lstProductos.reduce(
                (sum, p) =>
                    sum + Number(p.precio_venta) * Number(p.cantidad || 0),
                0
            );
            return total.toFixed(2);
        },

        calcularDescuento() {
            let venta = this.ventas[this.tabIndex];
            if (!venta || !venta.lstProductos) return "0.00";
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
            if (pago === 0) return "0.00";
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
.clsProductos {
    border-radius: 12px;
    padding: 10px;
    min-height: 180px;
    text-align: center;
    box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.15);
    cursor: pointer;
    background: #ffffff;
    transition: transform 0.2s;
}
.clsProductos:hover {
    transform: scale(1.03);
}
.dvRigth {
    border-left: 1px solid #e0e0e0;
    min-height: 100vh;
    background: #fdfdfd;
}

.scroll-rigth {
    max-height: 65vh;
    overflow-y: auto;
    overflow-x: hidden;
}
</style>
