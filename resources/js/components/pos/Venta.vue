<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12" md="8">
                <v-row>
                    <v-col cols="12" md="6" class="py-0">
                        <v-autocomplete
                            outlined
                            label="Doc. Venta"
                            id="id"
                            dense
                            hide-details
                            class="my-2"
                            :items="tipoDocumentoVenta"
                            item-text="descripcion"
                            item-value="id"
                            auto-select-first
                            v-model="venta.id_tipodocumentoventa"
                            @change="getSerieCorrelativo()"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" class="py-0">
                        <v-autocomplete
                            outlined
                            label="Cliente"
                            id="id"
                            dense
                            hide-details
                            class="my-2"
                            v-model="venta.id_cliente"
                            :items="clientes"
                            @update:search-input="recargarClientes"
                            item-text="documento_nombre"
                            item-value="id"
                        >
                            <template v-slot:append-outer>
                                <v-btn
                                    @click="dialogNuevoCliente = true"
                                    small
                                    color="primary"
                                    class="mt-n1"
                                >
                                    Nuevo Cliente
                                </v-btn>
                            </template>
                        </v-autocomplete>
                    </v-col>
                </v-row>
            </v-col>
            <v-col cols="12" md="4">
                <center>
                    <span class="font-weight-bold" style="font-size: 24px">
                        <p>
                            {{ venta.serieCorrelativo.serie }} -
                            {{ venta.serieCorrelativo.numero }}
                        </p>
                        <p
                            style="
                                padding: 2px 0px;
                                border-radius: 15px;
                                width: 80%;
                                background: yellow;
                                font-size: 1rem;
                            "
                        >
                            Valor Referencial
                        </p>
                    </span>
                </center>
            </v-col>
        </v-row>

        <v-data-table
            :headers="headers"
            :items="venta.lstProductos"
            item-key="id"
            dense
            hide-default-footer
            class="my-5 tblProductosEstilo"
            fixed-header
            height="250px"
        >
            <template v-slot:[`item.cantidad`]="{ item }">
                <v-text-field
                    v-model.number="item.cantidad"
                    type="number"
                    step="0.01"
                    min="0.01"
                    hide-details
                    dense
                    outlined
                    style="width: 90px"
                ></v-text-field>
            </template>

            <template v-slot:[`item.subtotal`]="{ item }">
                <b> {{ calcularSubtotal(item) }}</b>
            </template>

            <template v-slot:[`item.descuento`]="{ item }">
                <v-text-field
                    v-model.number="item.descuento"
                    type="number"
                    step="1"
                    min="0"
                    max="100"
                    suffix="%"
                    hide-details
                    dense
                    outlined
                    style="width: 85px"
                    @input="validarDescuento(item)"
                ></v-text-field>
            </template>

            <template v-slot:[`item.total`]="{ item }">
                <span class="green--text font-weight-bold">
                    {{ calcularTotal(item) }}
                </span>
            </template>

            <template v-slot:[`item.action`]="{ item }">
                <v-btn icon color="red" small @click="eliminarRegistro(item)">
                    <v-icon>mdi-delete</v-icon>
                </v-btn>
            </template>
        </v-data-table>

        <v-dialog
            v-model="dialogNuevoCliente"
            v-if="dialogNuevoCliente"
            max-width="30%"
        >
            <v-card>
                <cliente-modal
                    :dniruc="dniruc"
                    @cerrar="dialogNuevoCliente = false"
                    @cliente-creado="onClienteCreado"
                ></cliente-modal>
            </v-card>
        </v-dialog>
    </v-container>
</template>
<script>
import { mapActions, mapState } from "vuex";
import ClienteModal from "../Cliente/ClienteModal.vue";

export default {
    components: { ClienteModal },
    props: {
        venta: {
            type: Object,
            default: () => ({
                lstProductos: [],
                id_tipodocumentoventa: "",
                id_cliente: "",
            }),
        },
    },
    data() {
        return {
            vendedor: "",
            puntoVenta: "",
            headers: [
                { text: "Producto", value: "nombre", sortable: false },
                { text: "Marca", value: "marca", sortable: false },
                { text: "Categoria", value: "categoria", sortable: false },
                {
                    text: "Cantidad",
                    value: "cantidad",
                    width: "110px",
                    sortable: false,
                },
                { text: "P.V.", value: "precio_venta", sortable: false },
                { text: "Sub. Total", value: "subtotal", sortable: false },
                {
                    text: "Desc.",
                    value: "descuento",
                    width: "105px",
                    sortable: false,
                },
                { text: "Total", value: "total", sortable: false },
                { text: "", value: "action", width: "50px", sortable: false },
            ],
            dniruc: "",
            dialogNuevoCliente: false,
        };
    },
    async mounted() {
        await Promise.all([this.cargarCliente({})]);
        let clienteVarios = this.clientes.find(
            (v) => v.documento == "00000000"
        );
        this.venta.id_cliente = clienteVarios.id || null;

        // this.puntoVenta = JSON.parse(localStorage.getItem("user")).punto_venta;
    },
    computed: {
        ...mapState("tipoDocumentoVentaModule", ["tipoDocumentoVenta"]),
        ...mapState("clienteModule", ["clientes"]),
        ...mapState("puntoVentaModule", ["serieCorrelativo"]),
        ...mapState("puntoVentaModule", ["puntoVentas"]),
    },
    methods: {
        ...mapActions("clienteModule", ["cargarCliente"]),
        ...mapActions("puntoVentaModule", ["obtenerSerieCorrelativo"]),
        async getSerieCorrelativo() {
            let response = await this.obtenerSerieCorrelativo({
                id_puntoventa: this.puntoVentas[0].id,
                id_tipodoc: this.venta.id_tipodocumentoventa,
            });
            this.venta.serieCorrelativo = response;
        },
        recargarClientes(value) {
            this.dniruc = value;
            if (!value || !value.trim()) return;
            const busqueda = value.trim().toUpperCase();
            const esSeleccionado = this.clientes.some(
                (c) =>
                    c.documento_nombre &&
                    c.documento_nombre.toUpperCase() === busqueda
            );

            if (esSeleccionado) return;
            clearTimeout(this.busquedaTimer);

            this.busquedaTimer = setTimeout(async () => {
                await this.cargarCliente({
                    filtro: value.trim(),
                });
            }, 400);
        },
        calcularSubtotal(item) {
            const cantidad = item.cantidad || 0;
            const precio = item.precio_venta || 0;
            return (cantidad * precio).toFixed(2);
        },

        calcularTotal(item) {
            const subtotal = (item.cantidad || 0) * (item.precio_venta || 0);
            const descuentoPorcentaje = item.descuento || 0; // Asegura que no sea undefined

            const montoDescuento = subtotal * (descuentoPorcentaje / 100);
            return (subtotal - montoDescuento).toFixed(2);
        },

        // Evita que el usuario ponga descuentos negativos o mayores a 100
        validarDescuento(item) {
            if (item.descuento < 0 || !item.descuento) item.descuento = 0;
            if (item.descuento > 100) item.descuento = 100;
        },

        // Remueve la fila mediante su índice dentro del array reactivo
        eliminarRegistro(item) {
            const index = this.venta.lstProductos.indexOf(item);
            if (index > -1) {
                this.venta.lstProductos.splice(index, 1);
            }
        },
        onClienteCreado(nuevoCliente) {
            console.log("nuevoCliente", nuevoCliente);
            const clienteFormateado = {
                id: nuevoCliente.id,
                documento_nombre: nuevoCliente.documento_nombre,
            };

            if (!this.clientes.some((v) => v.id == nuevoCliente.id)) {
                this.clientes.push(clienteFormateado);
            }

            console.log(this.clientes);

            this.venta.id_cliente = nuevoCliente.id;

            this.dialogNuevoCliente = false;
        },
    },
    watch: {
        async tipoDocumentoVenta(newVal) {
            if (newVal.length > 0) {
                let val = this.tipoDocumentoVenta.find(
                    (v) => v.codsunat == "12"
                );
                this.venta.id_tipodocumentoventa = val.id;
                let response = await this.obtenerSerieCorrelativo({
                    id_puntoventa: this.puntoVentas[0].id,
                    id_tipodoc: val.id,
                });
                this.venta.serieCorrelativo = response;
            }
        },
    },
};
</script>

<style scoped>
/* =========================================================
   POS — Diseño profesional / Paleta corporativa
   Verde #18B281 | Magenta #E23853 | Ocre #DAC45B
   Violeta #7A398C | Platino #E4E7EB | Navy #153F5E
   ========================================================= */
.v-container { background:#f4f7f9; }
.pos-card { background:#fff; border:1px solid #e4e7eb; border-radius:14px; box-shadow:0 6px 22px rgba(21,63,94,.06); }
.v-container > .v-row:first-child { margin-bottom:4px; }
.v-container > .v-row:first-child .v-col:first-child { padding:20px 24px 8px; }
.v-container > .v-row:first-child .v-col:last-child { padding:20px 24px 8px; }
.v-container > .v-row:first-child .v-col:first-child:before { content:'PUNTO DE VENTA'; display:block; color:#18B281; font-size:10px; font-weight:900; letter-spacing:1.6px; margin-bottom:5px; }
.v-container > .v-row:first-child .v-col:first-child:after { content:'Datos de la operación'; display:block; color:#153F5E; font-size:24px; font-weight:800; margin-bottom:10px; }
.v-container > .v-row:first-child .v-col:first-child .v-row { position:relative; }
.v-container > .v-row:first-child .v-col:first-child .v-row:before { content:'Configura el documento y selecciona el cliente'; position:absolute; left:0; top:-3px; color:#7c8b98; font-size:12px; }
.v-container > .v-row:first-child .v-col:first-child .v-row .v-col { padding-top:24px !important; }
.v-container > .v-row:first-child .v-col:last-child center { background:#153F5E; border-radius:13px; padding:14px 16px 12px; box-shadow:0 7px 18px rgba(21,63,94,.12); }
.v-container > .v-row:first-child .v-col:last-child center span { color:#fff; }
.v-container > .v-row:first-child .v-col:last-child center p:first-child { margin:0 0 8px !important; font-size:18px !important; letter-spacing:.4px; }
.v-container > .v-row:first-child .v-col:last-child center p:last-child { margin:0 auto !important; width:auto !important; display:inline-block; padding:4px 11px !important; border-radius:20px !important; background:#DAC45B !important; color:#153F5E; font-size:10px !important; font-weight:900; text-transform:uppercase; letter-spacing:.7px; }
::v-deep .v-autocomplete .v-input__slot { min-height:46px !important; border-radius:9px !important; background:#fff !important; }
::v-deep .v-autocomplete.v-text-field--outlined fieldset { border-color:#dce3e8 !important; }
::v-deep .v-autocomplete.v-text-field--outlined.v-input--is-focused fieldset { border-color:#18B281 !important; }
.v-btn[color="primary"] { background:#18B281 !important; border-radius:8px; text-transform:none; font-weight:800; }
.tblProductosEstilo { margin:18px 0 !important; border:1px solid #e4e7eb; border-radius:14px; overflow:hidden; background:#fff; box-shadow:0 6px 22px rgba(21,63,94,.06); }
::v-deep .tblProductosEstilo thead th { background:#f6f8fa !important; color:#667785 !important; font-size:10px !important; font-weight:900 !important; text-transform:uppercase; letter-spacing:.5px; height:42px !important; border-bottom:1px solid #e4e7eb !important; }
::v-deep .tblProductosEstilo tbody td { color:#425466; height:54px !important; font-size:12px; border-bottom:1px solid #edf1f4 !important; }
::v-deep .tblProductosEstilo tbody tr:hover { background:#f8fbfa !important; }
::v-deep .tblProductosEstilo .v-text-field--outlined .v-input__slot { min-height:34px !important; border-radius:7px !important; }
::v-deep .tblProductosEstilo .green--text { color:#18B281 !important; }
::v-deep .tblProductosEstilo .v-btn--icon[color="red"] { color:#E23853 !important; background:rgba(226,56,83,.07); }
.v-card { border-radius:14px; }
@media(max-width:700px){ .v-container{padding:12px !important;} .v-container > .v-row:first-child .v-col:first-child,.v-container > .v-row:first-child .v-col:last-child{padding:12px !important;} }
</style>