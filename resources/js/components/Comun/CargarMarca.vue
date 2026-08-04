<template>
    <v-autocomplete
        :items="marca"
        item-text="marca"
        v-model="id"
        label="Seleccione una Marca"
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
        return {
            // id: "",
        };
    },
    mounted() {
        this.cargarMarcas();
    },
    computed: {
        ...mapState("marcaModule", ["marca"]),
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
        ...mapActions("marcaModule", ["cargarMarcas"]),
    },
};
</script>

<style></style>
