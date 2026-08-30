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
.login-wrapper{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;padding:24px;background:radial-gradient(circle at 15% 20%,rgba(24,178,129,.18),transparent 28%),radial-gradient(circle at 85% 80%,rgba(122,57,140,.2),transparent 30%),#153F5E;z-index:999;overflow:auto;}
.window-transparent{background:transparent!important;width:100%;max-width:430px;overflow:visible!important;}
.panel{box-sizing:border-box;text-align:left;min-height:450px;width:100%;padding:42px 44px;border-radius:18px;background:rgba(255,255,255,.97)!important;border:1px solid rgba(255,255,255,.4);box-shadow:0 24px 65px rgba(5,27,43,.3);transform:translate3d(0,0,0);}
.panel:before{content:'PUNTO DE VENTA';display:block;color:#18B281;font-size:10px;font-weight:900;letter-spacing:1.8px;margin-bottom:7px;}
h1{font-size:28px!important;font-weight:900!important;color:#153F5E!important;line-height:1.2;margin:0 0 7px!important;}
.panel>p{color:#7d8c98!important;font-size:13px!important;line-height:1.5;margin:0 0 27px!important;}
::v-deep .v-text-field--outlined .v-input__slot{min-height:49px!important;border-radius:9px!important;background:#f8fafb!important;}
::v-deep .v-text-field--outlined fieldset{border-color:#dce4e9!important;}
::v-deep .v-text-field--outlined.v-input--is-focused fieldset{border-color:#18B281!important;border-width:1.5px!important;}
::v-deep .v-text-field .v-input__icon .v-icon{color:#8796a2!important;}
.v-btn.success{min-height:49px!important;border-radius:9px!important;background:#18B281!important;color:#fff!important;font-weight:900!important;text-transform:none!important;letter-spacing:.2px!important;box-shadow:0 8px 18px rgba(24,178,129,.2)!important;}
.v-btn.error{min-height:43px!important;border-radius:9px!important;background:#fff!important;color:#E23853!important;border:1px solid rgba(226,56,83,.25);box-shadow:none!important;}
.v-alert{border-radius:8px!important;margin-top:14px!important;}
.text-right{margin-top:19px!important;text-align:center!important;}
.text-right a{color:#7A398C!important;font-size:12px!important;font-weight:800!important;}
@media(max-width:600px){.login-wrapper{padding:14px}.panel{padding:32px 24px;border-radius:15px;}.window-transparent{max-width:430px;}}
</style>