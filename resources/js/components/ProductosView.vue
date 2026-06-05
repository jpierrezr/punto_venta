<template>
    <v-container>
        <v-row>
            <v-col cols="12">sdssss</v-col>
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
    </v-container>
</template>

<script>
import { mapActions, mapState } from "vuex";

export default {
    name: "ProductosView",
    data() {
        return {
            search: "",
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
            });
            this.loading = false;
        },
    },
};
</script>
