import "./bootstrap";
import Vue from "vue";
import Vuex from "vuex";
import VueRouter from "vue-router";
import Vuetify from "vuetify";
import "vuetify/dist/vuetify.min.css";
import App from "./App.vue";
import router from "./router";
import "vuetify/dist/vuetify.min.css";
// 1. Importación de TODOS tus módulos de Vuex
import authModule from "./modules/auth";
// import dashboardModule from "./modules/dashboard";
import sales from "./modules/sales";
// import purchasesModule from "./modules/purchases";
import productsModule from "./modules/products";
import tipoDocumentoVentaModule from "./modules/tipoDocumentoVenta";
import clienteModule from "./modules/cliente";
import puntoVentaModule from "./modules/puntoVenta";
// import inventoryModule from "./modules/inventory";
// import reportsModule from "./modules/reports";
// import navigationModule from "./modules/navigation";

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
        // dashboard: dashboardModule,
        // sales: salesModule,
        // purchases: purchasesModule,
        productsModule: productsModule,
        tipoDocumentoVentaModule: tipoDocumentoVentaModule,
        clienteModule: clienteModule,
        // inventory: inventoryModule,
        // reports: reportsModule,
        puntoVentaModule: puntoVentaModule,
    },
    // Estado global "raíz" heredado
    state: {
        suppliers: [],
        clients: [],
        products: [],
        cart: [],
        purchaseCart: [],
        selectedBranch: null,
        selectedClient: null,
        selectedSupplier: null,
        reports: {
            salesByBranch: [],
            topProducts: [],
            purchasesByBranch: [],
            inventorySummary: null,
            closure: null,
        },
    },
    mutations: {
        setSuppliers(state, payload) {
            state.suppliers = payload;
        },
        setClients(state, payload) {
            state.clients = payload;
        },
        setProducts(state, payload) {
            state.products = payload;
        },
        setCart(state, payload) {
            state.cart = payload;
        },
        setPurchaseCart(state, payload) {
            state.purchaseCart = payload;
        },
        setSelectedBranch(state, payload) {
            state.selectedBranch = payload;
        },
        setSelectedClient(state, payload) {
            state.selectedClient = payload;
        },
        setSelectedSupplier(state, payload) {
            state.selectedSupplier = payload;
        },
        setReports(state, payload) {
            state.reports = payload;
        },
        addCartItem(state, item) {
            state.cart.push(item);
        },
        removeCartItem(state, index) {
            state.cart.splice(index, 1);
        },
        addPurchaseItem(state, item) {
            state.purchaseCart.push(item);
        },
        removePurchaseItem(state, index) {
            state.purchaseCart.splice(index, 1);
        },
        clearCart(state) {
            state.cart = [];
        },
        clearPurchaseCart(state) {
            state.purchaseCart = [];
        },
    },
    getters: {
        cartSubtotal(state) {
            return state.cart.reduce(
                (sum, item) => sum + item.precio_unitario * item.cantidad,
                0
            );
        },
        cartTax(state) {
            return state.cart.reduce(
                (sum, item) =>
                    sum +
                    ((item.impuesto || 0) / 100) *
                        item.precio_unitario *
                        item.cantidad,
                0
            );
        },
        purchaseSubtotal(state) {
            return state.purchaseCart.reduce(
                (sum, item) => sum + item.precio_unitario * item.cantidad,
                0
            );
        },
        purchaseTax(state) {
            return state.purchaseCart.reduce(
                (sum, item) =>
                    sum +
                    ((item.impuesto || 0) / 100) *
                        item.precio_unitario *
                        item.cantidad,
                0
            );
        },
    },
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
