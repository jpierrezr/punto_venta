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
            />
        </v-navigation-drawer>
    </v-container>
</template>

<script>
import { mapActions, mapState } from "vuex";
import FiltroProducto from "./FiltrosPre/FiltroProducto.vue";
export default {
    name: "ProductosView",
    components: {
        FiltroProducto,
    },
    data() {
        return {
            drawer: false,
            title: "Filtrar Productos",
            tipo: "filtrar",
            loading: false,
            headers: [
                { text: "Código", value: "sku" },
                { text: "Producto", value: "nombre" },
                { text: "Marca", value: "marca" },
                { text: "Categoría", value: "categoria" },
                // { text: "Producto", value: "descripcion" },
                { text: "Precio Costo", value: "precio_costo" },
                { text: "Precio Venta", value: "precio_venta" },
            ],
        };
    },
    async mounted() {
        this.cargarProductos();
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
            this.drawer = true;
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
    },
};
</script>
