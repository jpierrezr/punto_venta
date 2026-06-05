const state = {
    step: "login",
    sidebarOpen: true,
    validSteps: [
        "dashboard",
        "pos",
        "compras",
        "productos",
        "inventario",
        "reports",
    ],
};

const mutations = {
    SET_STEP(state, step) {
        state.step = step;
    },
    TOGGLE_SIDEBAR(state) {
        state.sidebarOpen = !state.sidebarOpen;
    },
    SET_SIDEBAR(state, status) {
        state.sidebarOpen = status;
    },
};

const actions = {
    // Alternar la barra lateral (Sidebar)
    toggleSidebar({ commit }) {
        commit("TOGGLE_SIDEBAR");
    },

    // Retorna el step válido basándose en la URL o el Router
    getPathStep({ state }, routerInstance) {
        if (routerInstance && routerInstance.currentRoute) {
            const currentName = routerInstance.currentRoute.name;
            return state.validSteps.includes(currentName)
                ? currentName
                : "dashboard";
        }

        // Fallback manual si no se usa router
        const path = window.location.pathname.replace(/^\/+|\/+$/g, "");
        if (path === "" || path === "/") return "dashboard";
        return state.validSteps.includes(path) ? path : null;
    },

    // Lógica principal de redirección y disparo de cargas de datos automáticas
    async navigateTo({ commit, dispatch, state }, { step, router }) {
        const routeName = step === "dashboard" ? "dashboard" : step;

        // Navegación física/virtual
        if (router) {
            router.push({ name: routeName }).catch(() => {});
        } else {
            const path = step === "dashboard" ? "/" : `/${step}`;
            try {
                history.pushState(null, "", path);
            } catch (e) {
                window.location.hash = step;
            }
        }

        commit("SET_STEP", step);

        // Disparar las cargas de datos correspondientes en sus respectivos módulos de Vuex
        try {
            if (step === "pos") {
                // Asumiendo que tu salesModule o productsModule tiene la búsqueda de productos
                await dispatch("products/searchProducts", null, {
                    root: true,
                }).catch(() => {});
            } else if (step === "reports") {
                await dispatch("reports/loadReports", null, {
                    root: true,
                }).catch(() => {});
            } else if (step === "compras") {
                await dispatch("purchases/loadSuppliers", null, {
                    root: true,
                }).catch(() => {});
                await dispatch("purchases/loadCompras", null, {
                    root: true,
                }).catch(() => {});
            } else if (step === "productos") {
                await dispatch("products/loadProductos", null, {
                    root: true,
                }).catch(() => {});
            } else if (step === "inventario") {
                await dispatch("inventory/loadInventory", null, {
                    root: true,
                }).catch(() => {});
            }
        } catch (error) {
            console.error(
                `Error cargando datos automáticos al ir a ${step}:`,
                error
            );
        }
    },

    // Escucha los cambios del historial del navegador (para cuando no hay vue-router activo)
    setupFallbackNavigation({ commit, dispatch }) {
        window.addEventListener("popstate", async () => {
            const step = await dispatch("getPathStep", null);
            if (step) {
                commit("SET_STEP", step);
            }
        });
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
