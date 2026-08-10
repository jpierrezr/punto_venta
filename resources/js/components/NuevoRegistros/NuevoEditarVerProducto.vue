<template>
    <v-card>
        <v-card-title style="background: #e8f5e9" class="mb-5 mt-0">
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn color="default" icon @click="$emit('cerrarModal')">
                <v-icon>mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text>
            <v-form ref="formNuevoRegistro" lazy-validation>
                <v-row align="center" class="my-0">
                    <v-col cols="12" md="6" class="my-0 py-1">
                        <v-text-field
                            label="Código de Barra"
                            v-model="item.codigobarra"
                            outlined
                            dense
                            class="my-0"
                            messages="Dejar en blanco para generar el codigo de barra"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="6" class="my-0 py-1">
                        <cargarCategoria
                            class="my-0"
                            :outlined="true"
                            v-model="item.categoria"
                            :rules="reglasRequerido"
                        />
                    </v-col>
                    <v-col cols="12" md="6" class="my-0 py-1">
                        <cargarMarca
                            class="my-0"
                            :outlined="true"
                            v-model="item.marca"
                            :value="item.marca"
                            :rules="reglasRequerido"
                        />
                    </v-col>
                    <v-col
                        cols="12"
                        md="6"
                        v-if="tipo != 'nuevo'"
                        class="my-0 py-1"
                    >
                        <v-text-field
                            v-model="item.sku"
                            label="Código"
                            outlined
                            dense
                            hide-details
                            class="my-0"
                        />
                    </v-col>
                    <v-col cols="12" md="6" class="">
                        <v-text-field
                            v-model="item.nombre"
                            label="Producto"
                            outlined
                            dense
                            :rules="reglasRequerido"
                        />
                    </v-col>

                    <v-col cols="12" md="6" class="my-0 py-1">
                        <v-textarea
                            rows="1"
                            auto-grow
                            v-model="item.descripcion"
                            label="Descripción"
                            outlined
                            dense
                        />
                    </v-col>

                    <v-col cols="12" md="6" class="">
                        <v-text-field
                            v-model="item.stock_minimo"
                            label="Stock Mínimo"
                            outlined
                            dense
                        />
                    </v-col>

                    <v-col
                        cols="12"
                        md="6"
                        class="my-0 py-1 d-flex align-center"
                    >
                        <v-checkbox
                            label="Controla Stock"
                            v-model="item.controlastock"
                            dense
                            hide-details
                            class="mt-0 pt-0 my-0"
                        ></v-checkbox>
                    </v-col>
                    <v-col
                        cols="12"
                        md="6"
                        class="my-0 py-1 d-flex align-center"
                    >
                        <v-checkbox
                            label="Tiene Presentación"
                            v-model="item.tienepresentacion"
                            dense
                            hide-details
                            class="mt-0 pt-0 my-0"
                        ></v-checkbox>
                    </v-col>
                </v-row>

                <v-row align="center" class="mt-2">
                    <v-col cols="12" md="6" class="my-0 py-1">
                        <v-text-field
                            v-model="porcentaje_ganancia"
                            label="% Ganancia"
                            outlined
                            dense
                            class="my-0 px-0"
                            type="number"
                            @input="calcularPrecioVenta"
                            :rules="[
                                (v) => !!v || 'Este campo es requerido',
                                (v) => v >= 0 || 'El % no puede ser negativo',
                            ]"
                        />
                    </v-col>

                    <v-col cols="12" md="6" class="my-0 py-1">
                        <v-text-field
                            v-model="item.precio_costo"
                            label="Precio Costo"
                            outlined
                            dense
                            class="my-0 px-0"
                            type="number"
                            @input="calcularPrecioVenta"
                            :rules="[
                                (v) => !!v || 'Este campo es requerido',
                                (v) =>
                                    v >= 0 || 'El P.C. no puede ser negativo',
                            ]"
                        />
                    </v-col>
                    <v-col cols="12" md="6" class="my-0 py-1">
                        <v-text-field
                            v-model="item.precio_venta"
                            label="Precio Venta"
                            outlined
                            dense
                            class="my-0 px-0"
                            type="number"
                            @input="calcularPorcentajeGanancia"
                            :rules="[
                                (v) => !!v || 'Este campo es requerido',
                                (v) =>
                                    v >= 0 || 'El P.V. no puede ser negativo',
                            ]"
                        />
                    </v-col>
                    <v-col cols="12" md="6" class="my-0 py-1 pl-3">
                        <v-text-field
                            v-model="item.fecha_vencimiento"
                            label="Fecha Vencimiento"
                            outlined
                            dense
                            class="my-0 px-0 typeDate"
                            type="date"
                            clearable
                            id="typeDate"
                        />
                    </v-col>
                </v-row>
                <v-row v-if="item.tienepresentacion">
                    <v-col
                        cols="12"
                        md="3"
                        v-for="(presentacion, index) in presentaciones"
                        :key="index"
                    >
                        <v-card>
                            <v-card-title
                                style="background: #eeeeee; font-size: 1rem"
                                class="mt-0 mb-5"
                            >
                                {{ presentacion.descripcion }}
                            </v-card-title>
                            <v-card-text>
                                <v-text-field
                                    dense
                                    outlined
                                    label="Nombre"
                                    v-model="presentacion.nombre"
                                ></v-text-field>
                                <v-text-field
                                    dense
                                    outlined
                                    label="Cantidad"
                                    v-model="presentacion.cantidad"
                                ></v-text-field>
                                <v-text-field
                                    dense
                                    outlined
                                    label="Precio Costo"
                                    v-model="presentacion.preciocosto"
                                ></v-text-field>
                                <v-text-field
                                    label="Precio Venta"
                                    outlined
                                    dense
                                    v-model="presentacion.precioventa"
                                ></v-text-field>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-form>
        </v-card-text>
        <v-card-actions>
            <v-text-field
                label="Cantidad"
                outlined
                dense
                hide-details
                style="max-width: 120px"
            ></v-text-field>
            <v-btn color="success">
                <v-icon>mdi-printer</v-icon> Cod. Barra
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn
                color="success"
                small
                class="ml-1"
                v-if="tipo === 'nuevo'"
                @click="registro()"
            >
                Registro
            </v-btn>

            <v-btn
                color="error"
                @click="$emit('cerrarModal')"
                class="ml-1"
                small
            >
                Cancelar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapActions, mapState } from "vuex";
import cargarCategoria from "../Comun/CargarCategoria.vue";
import cargarMarca from "../Comun/CargarMarca.vue";
import { VCardText } from "vuetify/lib";

export default {
    name: "FiltroProducto",
    props: {
        title: {
            type: String,
            default: "Filtrar Productos",
        },
        tipo: {
            type: String,
            default: "filtrar",
        },
        item: {
            type: Object,
            default: () => ({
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
            }),
        },
    },
    components: {
        cargarCategoria,
        cargarMarca,
    },
    data() {
        return {
            id_categoria: null,
            id_marca: null,
            sku: null,
            producto: null,
            descripcion: null,
            porcentaje_ganancia: 0,
            reglasRequerido: [(v) => !!v || "Este campo es requerido"],
            presentaciones: [
                {
                    descripcion: "Presentación 1",
                    nombre: "Nombre 1",
                    cantidad: 0,
                    preciocosto: 0,
                    precioventa: 0,
                },
                {
                    descripcion: "Presentación 2",
                    nombre: "Nombre 2",
                    cantidad: 0,
                    preciocosto: 0,
                    precioventa: 0,
                },
                {
                    descripcion: "Presentación 3",
                    nombre: "Nombre 3",
                    cantidad: 0,
                    preciocosto: 0,
                    precioventa: 0,
                },
                {
                    descripcion: "Presentación 4",
                    nombre: "Nombre 4",
                    cantidad: 0,
                    preciocosto: 0,
                    precioventa: 0,
                },
            ],
        };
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
            },
        },
    },
    methods: {
        ...mapActions("productsModule", ["listadoProductos"]),

        calcularPrecioVenta() {
            const precioCosto = parseFloat(this.item.precio_costo);
            const porcentaje = parseFloat(this.porcentaje_ganancia);

            if (!isNaN(precioCosto) && !isNaN(porcentaje)) {
                if (porcentaje >= 100) return;
                const ventaCalculada = precioCosto / (1 - porcentaje / 100);
                this.item.precio_venta = ventaCalculada.toFixed(2);
            }
        },
        calcularPorcentajeGanancia() {
            const precioCosto = parseFloat(this.item.precio_costo);
            const precioVenta = parseFloat(this.item.precio_venta);

            if (!isNaN(precioCosto) && !isNaN(precioVenta) && precioVenta > 0) {
                const gananciaCalculada =
                    ((precioVenta - precioCosto) / precioVenta) * 100;
                this.porcentaje_ganancia = gananciaCalculada.toFixed(2);
            }
        },
        registro() {
            if (this.$refs.formNuevoRegistro.validate()) {
                // Lógica para registrar el producto
            }
        },
    },
};
</script>

<style scoped>
.typeDate {
    cursor: pointer;
}
</style>
