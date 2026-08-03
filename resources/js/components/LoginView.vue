<template>
    <div class="login-wrapper">
        <v-window v-model="pasoActual" class="window-transparent">
            <v-window-item :value="0">
                <div class="panel">
                    <h1>Iniciar sesión</h1>
                    <p>Accede a tu panel de Punto de Venta</p>
                    <v-form ref="frmLogin">
                        <v-text-field
                            append-icon="mdi-email"
                            label="Correo electrónico"
                            type="email"
                            v-model="loginEmail"
                            required
                            outlined
                            autocomplete="username"
                            :rules="[(v) => !!v || 'Dato Requerido']"
                        />

                        <v-text-field
                            :append-icon="ocultar ? 'mdi-eye' : 'mdi-eye-off'"
                            @click:append="ocultar = !ocultar"
                            label="Contraseña"
                            :type="ocultar ? 'password' : 'text'"
                            v-model="loginPassword"
                            required
                            outlined
                            autocomplete="current-password"
                            :rules="[(v) => !!v || 'Dato Requerido']"
                        />

                        <v-btn
                            block
                            class="success my-1"
                            @click="acceder"
                            :loading="loadingLogin"
                        >
                            Entrar
                        </v-btn>

                        <v-alert
                            v-if="error"
                            type="error"
                            dense
                            class="my-2 text-left"
                        >
                            {{ error }}
                        </v-alert>

                        <div class="text-right mt-2">
                            <a
                                class="blue--text text-decoration-none font-weight-medium"
                            >
                                ¿Recuperar contraseña?
                            </a>
                        </div>
                    </v-form>
                </div>
            </v-window-item>

            <v-window-item :value="1">
                <div class="panel">
                    <h1>Selecciona una sucursal</h1>
                    <p>Accede a tu panel de Punto de Venta</p>

                    <v-autocomplete
                        :items="lstSucursales"
                        item-text="nombre"
                        item-value="id"
                        v-model="sucursalSeleccionada"
                        return-object
                        outlined
                        class="mt-4"
                        hide-details
                    />
                    <p
                        v-if="errorSucursal"
                        class="red--text"
                        style="
                            font-size: 14px;
                            margin-top: 8px;
                            background: #ffebee;
                            padding: 8px;
                            border-radius: 6px;
                        "
                    >
                        <strong>{{ errorSucursal }}</strong>
                    </p>
                    <v-btn block class="success my-1" @click="continuar">
                        Continuar
                    </v-btn>
                    <v-btn block class="error my-1" @click="pasoActual = 0">
                        Cancelar
                    </v-btn>
                </div>
            </v-window-item>
        </v-window>
    </div>
</template>

<script>
import { mapActions } from "vuex";

export default {
    name: "LoginView",
    data() {
        return {
            ocultar: true,
            loginEmail: "",
            loginPassword: "",
            error: null,
            lstSucursales: [],
            sucursalSeleccionada: null,
            pasoActual: 0,
            loadingLogin: false,
            errorSucursal: null,
        };
    },
    mounted() {
        console.log("LoginView montada");
        this.loginEmail = null;
        this.loginPassword = null;
        this.loadingLogin = null;
        this.errorSucursal = null;
        this.$refs.frmLogin.resetValidation()
    },
    methods: {
        ...mapActions("authModule", ["login"]),

        async acceder() {
            if (!this.$refs.frmLogin.validate()) {
                return;
            }
            this.error = null;
            this.loadingLogin = true;
            try {
                let res = await this.login({
                    email: this.loginEmail,
                    password: this.loginPassword,
                });

                if (res.estadoflag) {
                    // Guardamos la sesión inicial en LocalStorage
                    localStorage.setItem("token", res.token);
                    localStorage.setItem("user", JSON.stringify(res.user));
                    localStorage.setItem(
                        "empresa",
                        JSON.stringify(res.user.empresa)
                    );
                    localStorage.setItem("rol", JSON.stringify(res.user.rol));
                    localStorage.setItem(
                        "sucursal",
                        JSON.stringify(res.user.sucursal)
                    );

                    if (res.sucursales && res.sucursales.length > 1) {
                        this.lstSucursales = res.sucursales;

                        // 🎯 1. AUTOSELECCIÓN: Buscamos la sucursal por defecto en la lista
                        const porDefecto = res.sucursales.find(
                            (s) => s.id === res.user.sucursal.id
                        );

                        // Si la encuentra la preselecciona, si no, agarra la primera de la lista
                        this.sucursalSeleccionada = porDefecto
                            ? porDefecto
                            : res.sucursales[0];

                        // 🔄 2. ANIMACIÓN: Hace el Slide hacia el panel de sucursales
                        this.pasoActual = 1;
                    } else {
                        this.irAlDashboard();
                    }
                } else {
                    this.error =
                        res.message ||
                        "Error al iniciar sesión. Por favor, verifica tus credenciales.";
                    console.error("Error de login:", this.error);
                }
            } catch (err) {
                this.error =
                    "Error al iniciar sesión. Por favor, verifica tus credenciales.";
                console.error(err);
            } finally {
                this.loadingLogin = false;
            }
        },

        continuar() {
            this.errorSucursal = null;
            if (this.sucursalSeleccionada) {
                localStorage.setItem(
                    "sucursal",
                    JSON.stringify(this.sucursalSeleccionada)
                );
                this.irAlDashboard();
            } else {
                this.errorSucursal =
                    "Por favor, selecciona una sucursal para continuar.";
            }
        },

        irAlDashboard() {
            console.log("Redirigiendo a dashboard...");
            this.$router.push({ name: "Ventas" });
        },
    },
};
</script>

<style scoped>
/* Contenedor de pantalla completa que maneja la imagen con la capa oscura */
.login-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(67, 72, 115, 0.55)),
        url("/images/fondo_post.png") no-repeat center center;
    background-size: cover;
    z-index: 999;
}

/* Forzamos a que el slider de Vuetify no meta fondos raros ni scrolls */
.window-transparent {
    background: transparent !important;
    width: 100%;
    max-width: 410px;
    overflow: visible !important;
}

/* El panel con efecto desenfoque translúcido (Glassmorphism) */
.panel {
    text-align: center;
    align-items: center;
    align-content: center;
    min-height: 450px;

    width: 100%;
    padding: 32px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.75) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    /* Asegura que el blur se mueva correctamente junto con el slide */
    transform: translate3d(0, 0, 0);
}

label {
    display: block;
    margin-bottom: 12px;
    font-weight: bold;
    color: #2c3e50;
}

input {
    width: 100%;
    padding: 11px;
    margin-top: 5px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background: #f8fafc !important;
    color: #334155;
    transition: border 0.2s;
}

input:focus {
    outline: none;
    border-color: #4caf50;
}

h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 24px;
}

.v-btn {
    text-transform: uppercase;
    font-weight: bold;
    letter-spacing: 1px;
}

::v-deep .v-text-field--outlined .v-input__control .v-input__slot {
    background: #ffffff !important;
    border-radius: 6px !important;
}

/* También nos aseguramos de que el input de texto interno sea blanco */
::v-deep .v-autocomplete input {
    background: #ffffff !important;
}
</style>
