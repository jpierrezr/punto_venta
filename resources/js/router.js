import Vue from "vue";
import Router from "vue-router";
import LoginView from "./components/LoginView.vue";
// import DashboardView from "./components/DashboardView.vue";
import PosView from "./components/PosView.vue";
// import ComprasView from "./components/ComprasView.vue";
import ProductosView from "./components/ProductosView.vue";
// import InventarioView from "./components/InventarioView.vue";
// import ReportsView from "./components/ReportsView.vue";

Vue.use(Router);

const routes = [
    // El Login ahora es la raíz de la URL si no está autenticado
    {
        path: "/",
        name: "login",
        component: LoginView,
    },
    // Cualquier otra ruta extraña redirige a la raíz
    {
        path: "*",
        redirect: "/",
    },
    // { path: "/", name: "dashboard", component: DashboardView },
    { path: "/venta", name: "Ventas", component: PosView },
    // { path: "/compras", name: "compras", component: ComprasView },
    { path: "/productos", name: "productos", component: ProductosView },
    // { path: "/inventario", name: "inventario", component: InventarioView },
    // { path: "/reports", name: "reports", component: ReportsView },
    // { path: "*", redirect: "/" },
];

const router = new Router({
    mode: "history", // <-- Cambiado a history para que haga match con Laravel web.php
    routes,
});

router.beforeEach((to, from, next) => {
    next();
});

export default router;
