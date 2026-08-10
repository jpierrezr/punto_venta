<template>
    <v-autocomplete
        :items="marca"
        item-text="marca"
        item-value="marca"
        v-model="id"
        label="Seleccione una Marca"
        :outlined="outlined"
        :clearable="clearable"
        :dense="dense"
        :disabled="disabled"
        :rules="rules"
        :search-input.sync="busqueda"
        @blur="asignarTextoSiNoExiste"
        @keydown.enter="asignarTextoSiNoExiste"
    >
    </v-autocomplete>
</template>

<script>
import { mapActions, mapState } from "vuex";

export default {
    props: {
        value: {
            type: String,
            default: null,
        },
        outlined: {
            type: Boolean,
            default: false,
        },
        clearable: {
            type: Boolean,
            default: false,
        },
        dense: {
            type: Boolean,
            default: true,
        },
        disabled: {
            type: Boolean,
            default: false,
        },
        rules: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            busqueda: null,
        };
    },
    mounted() {
        this.cargarMarcas();
    },
    computed: {
        ...mapState("marcaModule", ["marca"]),
        id: {
            get() {
                return this.value ? this.value.toUpperCase() : null;
            },
            set(val) {
                this.$emit("input", val);
            },
        },
    },
    methods: {
        ...mapActions("marcaModule", ["cargarMarcas"]),
        asignarTextoSiNoExiste() {
            if (this.busqueda && this.busqueda.trim() !== "") {
                const nuevoTexto = this.busqueda.toUpperCase();
                const existe = this.categoria.some(
                    (item) => item.categoria === nuevoTexto
                );
                if (!existe) {
                    this.marca.push({ marca: nuevoTexto });
                }
                this.id = nuevoTexto;
                this.busqueda = null;
            }
        },
    },
};
</script>

<style></style>
