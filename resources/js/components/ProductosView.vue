<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12" md="4" offset-md="8" class="d-flex justify-end">
                <v-btn class="mx-1" color="info" @click="abrirFiltro" small>
                    <v-icon class="mx-1">mdi-filter-variant</v-icon>
                    Filtrar
                </v-btn>

                <v-btn class="mx-1" color="success" @click="abrirNuevo" small>
                    <v-icon class="mx-1">mdi-plus</v-icon>
                    Nuevo
                </v-btn>

                <v-btn
                    class="mx-1"
                    color="default"
                    @click="limpiarFiltros"
                    small
                >
                    <v-icon class="mx-1">mdi-filter-variant-remove</v-icon>
                    Limpiar
                </v-btn>
            </v-col>
            <v-col cols="12">
                <v-data-table
                    :headers="headers"
                    :items="products"
                    pagination.sync="pagination"
                    item-key="id"
                    hide-default-footer
                    :loading="loading"
                    loading-text="Cargando productos..."
                >
                    <template v-slot:[`item.action`]="{ item }">
                        <v-btn
                            icon
                            color="warning"
                            @click="editarProducto(item)"
                        >
                            <v-icon>mdi-pencil</v-icon>
                        </v-btn>
                    </template>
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
                </v-data-table>

                <v-pagination
                    v-model="pagina_actual"
                    :length="total_paginas"
                    circle
                ></v-pagination>
            </v-col>
        </v-row>
        <v-navigation-drawer
            v-model="drawer"
            absolute
            bottom
            temporary
            right
            width="25%"
        >
            <FiltroProducto
                :title="title"
                :tipo="tipo"
                @cerrarFiltro="drawer = false"
                v-if="tipo == 'filtrar'"
            />
        </v-navigation-drawer>
        <v-dialog
            v-model="dialog"
            v-if="dialog"
            persistent
            :overlay="false"
            max-width="60%"
        >
            <v-card>
                <NuevoEditarVerProducto
                    :title="title"
                    :tipo="tipo"
                    @cerrarModal="dialog = false"
                    :item="producto"
                />
            </v-card>
        </v-dialog>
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
                { text: "Código", value: "sku" },
                { text: "Marca", value: "marca" },
                { text: "Categoría", value: "categoria" },
                { text: "Producto", value: "nombre" },
                { text: "Descripción", value: "descripcion" },
                { text: "Precio Costo", value: "precio_costo" },
                { text: "Precio Venta", value: "precio_venta" },
                { text: "", value: "action" },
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
            await this.listadoProductos({
                pagina: this.pagina_actual,
                limite: this.limite_por_pagina,
                codigo: this.search,
                nombre: this.search,
                descripcion: this.search,
                categoria: this.search,
                marca: this.search,
            });
            this.loading = false;
        },
        abrirFiltro() {
            this.title = "Filtrar Productos";
            this.tipo = "filtrar";
            this.drawer = true;
        },
        abrirNuevo() {
            this.title = "Nuevo Producto";
            this.tipo = "nuevo";

            // 💡 SOLUCIÓN: Limpiar/reiniciar el objeto producto a su estado inicial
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
            const limit = 30; // Número de caracteres a mostrar
            const text = item.descripcion || "";

            if (!text) return "";
            if (text.length <= limit || item.expanded) {
                return text;
            }
            return text.substring(0, limit) + "...";
        },
        editarProducto(item) {
            console.log(item);
            this.title = "Editar Producto";
            this.tipo = "editar";
            this.producto = { ...item };
            this.dialog = true;
        },
    },
};
</script>

<style scoped>
.text-truncate-clickable {
    cursor: pointer;
    user-select: none;
    transition: color 0.2s ease;
}

.text-truncate-clickable:hover {
    color: #2563eb; /* Azul para resaltar en hover */
}
</style>
