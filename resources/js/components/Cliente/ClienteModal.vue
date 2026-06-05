<template>
    <v-container fluid>
        <v-card class="px-5" elevation="0">
            <v-card-title>
                Registro Nuevo Cliente
                <v-spacer></v-spacer>
                <v-btn icon @click="$emit('cerrar')">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-form ref="frmNuevoCliente">
                    <v-text-field
                        label="DNI / RUC"
                        v-model="formulario.dniruc"
                        outlined
                        dense
                        @click:append-outer="search"
                        :rules="[(v) => !!v || 'Dato Requerido']"
                    >
                        <template v-slot:append-outer>
                            <v-btn
                                color="primary"
                                small
                                class="mt-n1"
                                @click="search"
                            >
                                <v-icon left>mdi-magnify</v-icon>
                                Buscar
                            </v-btn>
                        </template></v-text-field
                    >

                    <v-text-field
                        label="Nombre Completo"
                        v-model="formulario.nombrecompleto"
                        outlined
                        dense
                        :rules="[(v) => !!v || 'Dato Requerido']"
                    ></v-text-field>
                    <v-text-field
                        label="Dirección 1"
                        v-model="formulario.direccion1"
                        outlined
                        dense
                    ></v-text-field>
                    <v-text-field
                        label="Dirección 2"
                        v-model="formulario.direccion2"
                        outlined
                        dense
                    ></v-text-field>

                    <v-text-field
                        label="Dirección 2"
                        v-model="formulario.direccion2"
                        outlined
                        dense
                    ></v-text-field>

                    <v-text-field
                        label="Teléfono"
                        v-model="formulario.telefono"
                        outlined
                        dense
                    ></v-text-field>

                    <v-text-field
                        label="Email"
                        v-model="formulario.email"
                        outlined
                        dense
                    ></v-text-field>
                </v-form>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn small color="success" @click="guardar">Guardar</v-btn>
                <v-btn small color="error">Cancelar</v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>

<script>
import { mapActions } from "vuex";

export default {
    props: {
        dniruc: {
            type: String,
            default: "",
        },
    },
    data() {
        return {
            formulario: {
                dniruc: "",
                nombrecompleto: "",
                direccion: "",
                direccion1: "",
                direccion2: "",
                direccion2: "",
                telefono: "",
                email: "",
            },
        };
    },
    async mounted() {
        this.formulario.dniruc = this.dniruc;
        if (!this.dniruc) {
            return;
        }

        let value = await this.buscarDNIRUC(this.dniruc);

        if (value) {
            this.formulario.dniruc = value.dni || value.ruc || this.dniruc;

            this.formulario.nombrecompleto =
                value.nombre || value.cliente || value.razon_social || "";
            this.formulario.direccion = value.direccion;
        }

        console.log("Formulario reactivo final listo:", this.formulario);
    },
    methods: {
        ...mapActions("clienteModule", ["buscarDNIRUC", "registroCliente"]),
        async search() {
            let value = await this.buscarDNIRUC(this.formulario.dniruc);

            if (value) {
                this.formulario.nombrecompleto =
                    value.nombre || value.cliente || value.razon_social || "";
                this.formulario.direccion = value.direccion || "";
            }
        },
        async guardar() {
            if (this.$refs.frmNuevoCliente.validate()) {
                let res = await this.registroCliente(this.formulario);

                if (res && res.estadoflag) {
                    this.$emit("cliente-creado", {
                        id: res.data.id_cliente,
                        documento_nombre:
                            res.data.documento_nombre ||
                            this.formulario.nombrecompleto,
                    });
                }
            }
        },
    },
};
</script>
