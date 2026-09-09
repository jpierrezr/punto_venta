import "./bootstrap";
import Vue from "vue";
import Vuex from "vuex";
import VueRouter from "vue-router";
import Vuetify from "vuetify";
import "vuetify/dist/vuetify.min.css";
import App from "./App.vue";
import router from "./router";
import "vuetify/dist/vuetify.min.css";

import authModule from "./modules/auth";
import sales from "./modules/sales";
import productsModule from "./modules/products";
import tipoDocumentoVentaModule from "./modules/tipoDocumentoVenta";
import clienteModule from "./modules/cliente";
import puntoVentaModule from "./modules/puntoVenta";
import categoriaModule from "./modules/categoria";
import marcaModule from "./modules/marca.js";
import fileModule from "./modules/file.js";

// Importación de tu vista de Login
import LoginComponent from "./components/LoginView.vue";
import "@mdi/font/css/materialdesignicons.css";
// Configuración de Plugins en Vue 2
Vue.use(Vuex);
Vue.use(VueRouter);
Vue.use(Vuetify);

const vuetify = new Vuetify({
    theme: {
        dark: false,
    },
    rtl: false,
    icons: {
        iconfont: "mdi",
    },
});

// 2. Registro GLOBAL del componente para que Laravel Blade lo reconozca
Vue.component("login-component", LoginComponent);

// 3. Registro de TODOS los módulos dentro de la instancia de Vuex
const store = new Vuex.Store({
    modules: {
        authModule: authModule,
        sales: sales,
        productsModule: productsModule,
        tipoDocumentoVentaModule: tipoDocumentoVentaModule,
        clienteModule: clienteModule,
        puntoVentaModule: puntoVentaModule,
        categoriaModule: categoriaModule,
        marcaModule: marcaModule,
        fileModule: fileModule,
    },
    // Estado global "raíz" heredado
    state: {
        mostrarMenu: false,
        title:"Punto de Venta"
    },
    mutations: {},
    getters: {},
});

// Inicialización segura del token de autenticación
if (store._actions["authModule/initAuth"]) {
    store.dispatch("authModule/initAuth");
}

// 4. Instancia única de Vue montada en el contenedor raíz
new Vue({
    router,
    store,
    vuetify,
    render: (h) => h(App),
}).$mount("#pos-app");
