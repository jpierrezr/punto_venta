<template>
    <v-dialog v-model="dialog" width="70%">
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
                        <v-col cols="12" md="6" class="my-0 py-1">
                            <v-text-field
                                v-model="item.sku"
                                label="Código"
                                outlined
                                dense
                                disabled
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
                                class="mr-5"
                            ></v-checkbox>
                        </v-col>
                        <v-col
                            cols="12"
                            md="6"
                            class="my-0 py-1 d-flex align-center"
                            v-if="item.controlastock"
                        >
                            <v-text-field
                                v-model="item.stock_minimo"
                                label="Stock Mínimo"
                                outlined
                                dense
                                hide-details
                                type="number"
                                step="0.01"
                                style="max-width: 200px"
                                suffix="ud(s)"
                            />
                        </v-col>
                    </v-row>
                    <v-row align="center" class="mt-2">
                        <v-col cols="12" md="6" class="my-0 py-1 d-flex">
                            <v-file-input
                                v-model="file"
                                label="Subir Imagen Referencia"
                                outlined
                                dense
                                accept="image/*"
                                prepend-icon="mdi-camera"
                                :loading="cargandoImagen"
                                :disabled="cargandoImagen"
                                @change="subirArchivo"
                            />
                        </v-col>
                        <v-col cols="12" md="6" class="my-0 py-1 d-flex">
                            <v-img
                                class="my-2"
                                :src="item.urlimg"
                                max-width="100"
                            ></v-img>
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
                                    (v) =>
                                        v >= 0 || 'El % no puede ser negativo',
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
                                        v >= 0 ||
                                        'El P.C. no puede ser negativo',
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
                                        v >= 0 ||
                                        'El P.V. no puede ser negativo',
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
                    <v-row>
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
                    v-if="item.id"
                ></v-text-field>
                <v-btn color="success" v-if="item.id">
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
    </v-dialog>
</template>

<script>
import { mapActions, mapState } from "vuex";
import cargarCategoria from "../Comun/CargarCategoria.vue";
import cargarMarca from "../Comun/CargarMarca.vue";

export default {
    name: "FiltroProducto",
    props: {
        dialog: {
            type: Boolean,
            default: false,
        },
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
            file: null,
            cargandoImagen: false,
        };
    },
    beforeMount() {
        // this.item.urlimg = "";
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
        ...mapActions("fileModule", ["cargarImgProducto"]),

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

        async subirArchivo() {
            // 1. Si no hay archivo seleccionado (ej. limpió el v-file-input)
            if (!this.file) {
                this.item.urlimg = "";
                return;
            }

            // 2. Definir tipos MIME de imagen permitidos
            const tiposPermitidos = [
                "image/jpeg",
                "image/png",
                "image/jpg",
                "image/webp",
            ];

            // 3. Validar si el archivo es una imagen válida
            if (
                !this.file.type ||
                !tiposPermitidos.includes(this.file.type.toLowerCase())
            ) {
                // Notificación al usuario (ajusta según tu librería de alertas o snackbar)
                alert(
                    "Por favor, selecciona un archivo de imagen válido (.jpg, .jpeg, .png, .webp)"
                );

                // Limpiamos el v-model del input
                this.file = null;
                return;
            }

            // const tamanoMaximoMB = 10;
            // if (this.file.size > tamanoMaximoMB * 1024 * 1024) {
            //     alert(`La imagen no debe pesar más de ${tamanoMaximoMB} MB.`);
            //     this.file = null;
            //     return;
            // }

            // 5. Si pasa las validaciones, procede a subir la imagen
            this.cargandoImagen = true;

            try {
                const res = await this.cargarImgProducto(this.file);

                if (res && res.estadoflag) {
                    // Guardamos la URL o ruta devuelta por el servidor
                    this.item.urlimg = res.detalle.url;
                    console.log("Imagen subida con éxito:", res.detalle.url);
                } else {
                    console.error("Error del backend:", res.mensaje);
                }
            } catch (error) {
                console.error("Error al intentar subir la imagen:", error);
            } finally {
                this.cargandoImagen = false;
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
