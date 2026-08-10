<template>
    <v-container fluid>
        <p class="text-h5" style="text-transform: uppercase">
            {{ title }}
        </p>
        <cargarCategoria class="my-0" :outlined="true" v-model="id_categoria" />
        <cargarMarca class="my-0" :outlined="true" v-model="id_marca" />
        <v-text-field
            v-model="codigo"
            label="Código"
            outlined
            dense
            class="my-0"
        />
        <v-text-field
            v-model="producto"
            label="Producto"
            outlined
            dense
            class="my-0"
        />
        <v-text-field
            v-model="descripcion"
            label="Descripción"
            outlined
            dense
            class="my-0"
        />
        <v-row>
            <v-col cols="12" class="text-right">
                <v-btn
                    color="primary"
                    @click="filtrar"
                    small
                    class="ml-1"
                    v-if="tipo === 'filtrar'"
                >
                    Filtrar
                </v-btn>

                <v-btn
                    color="success"
                    @click="$emit('filtrar', { id_categoria, id_marca })"
                    small
                    class="ml-1"
                    v-if="tipo === 'nuevo'"
                >
                    Regitro
                </v-btn>

                <v-btn
                    color="error"
                    @click="$emit('limpiar')"
                    class="ml-1"
                    small
                >
                    Cancelar
                </v-btn>
            </v-col>
        </v-row>
    </v-container>
</template>
<script>
import { mapActions, mapState } from "vuex";
import cargarCategoria from "../Comun/CargarCategoria.vue";
import cargarMarca from "../Comun/CargarMarca.vue";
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
    },
    components: {
        cargarCategoria,
        cargarMarca,
    },
    data() {
        return {
            id_categoria: null,
            id_marca: null,
            codigo: null,
            producto: null,
            descripcion: null,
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
                // this.cargarProductos();
            },
        },
    },
    methods: {
        ...mapActions("productsModule", ["listadoProductos"]),
        async filtrar() {
            this.pagina_actual = 1
            await this.listadoProductos({
                pagina: this.pagina_actual,
                limite: this.limite_por_pagina,
                codigo: this.codigo,
                nombre: this.producto,
                descripcion: this.descripcion,
                categoria: this.id_categoria,
                marca: this.id_marca,
            });
            this.$emit("cerrarFiltro");
        },
    },
};
</script>

<style></style>
