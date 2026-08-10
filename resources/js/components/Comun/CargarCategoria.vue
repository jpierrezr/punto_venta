<template>
    <v-autocomplete
        :items="categoria"
        item-text="categoria"
        item-value="categoria"
        v-model="id"
        :search-input.sync="busqueda"
        label="Seleccione una Categoria"
        :outlined="outlined"
        :clearable="clearable"
        :dense="dense"
        :disabled="disabled"
        :rules="rules"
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
        return { busqueda: null };
    },
    mounted() {
        this.cargarCategorias();
    },
    computed: {
        ...mapState("categoriaModule", ["categoria"]),
        id: {
            get() {
                // Validación para evitar el crash con null, undefined o valores vacíos
                return this.value ? this.value.toUpperCase() : null;
            },
            set(val) {
                this.$emit("input", val ? val.toUpperCase() : null);
            },
        },
    },
    methods: {
        ...mapActions("categoriaModule", ["cargarCategorias"]),
        asignarTextoSiNoExiste() {
            if (this.busqueda && this.busqueda.trim() !== "") {
                const nuevoTexto = this.busqueda.toUpperCase();

                // Evitamos mutar directamente el estado de Vuex si el elemento no existe localmente
                const existe = (this.categoria || []).some(
                    (item) =>
                        item.categoria &&
                        item.categoria.toUpperCase() === nuevoTexto
                );

                if (!existe) {
                    // Si tienes una mutación/acción en Vuex para agregar, úsala.
                    // Si no, agregamos el elemento clonando o delegando la inserción.
                    this.categoria.push({ categoria: nuevoTexto });
                }

                this.id = nuevoTexto;
                this.busqueda = null;
            }
        },
    },
};
</script>
