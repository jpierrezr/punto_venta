<template>
    <v-autocomplete
        :items="categoria"
        item-text="categoria"
        v-model="id"
        label="Seleccione una Categoria"
        :outlined="outlined"
        :clearable="clearable"
        :dense="dense"
        :disabled="disabled"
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
    },
    data() {
        return {};
    },
    mounted() {
        this.cargarCategorias();
    },
    computed: {
        ...mapState("categoriaModule", ["categoria"]),
        id: {
            get() {
                return this.value;
            },
            set(val) {
                this.$emit("input", val);
            },
        },
    },
    methods: {
        ...mapActions("categoriaModule", ["cargarCategorias"]),
    },
};
</script>

<style></style>
