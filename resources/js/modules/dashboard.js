const state = {
    dashboard: {
        total_productos: 0,
        total_clientes: 0,
        ventas_recientes: [],
        sucursal: null,
        empresa: null,
    },
    sucursales: [],
    selectedBranch: null,
    dashboardLoading: false,
};

const getters = {
    branchOptions(state) {
        return state.sucursales;
    },
};

const mutations = {
    SET_DASHBOARD(state, payload) {
        state.dashboard = payload;
    },
    SET_SUCURSALES(state, sucursales) {
        state.sucursales = sucursales;
    },
    SET_SELECTED_BRANCH(state, branch) {
        state.selectedBranch = branch;
    },
    SET_DASHBOARD_LOADING(state, status) {
        state.dashboardLoading = status;
    },
    UPDATE_DASHBOARD_BRANCH(state, branch) {
        state.dashboard.sucursal = branch;
    },
};

const actions = {
    async loadDashboard({ commit, state, rootState }) {
        if (state.dashboardLoading) return;

        commit("SET_DASHBOARD_LOADING", true);
        try {
            const params = {};
            if (state.selectedBranch?.id) {
                params.sucursal_id = state.selectedBranch.id;
            }

            const response = await window.axios.get("/api/dashboard", {
                params,
            });
            const data = response.data.data;

            // Accedemos a rootState para jalar los datos de usuario si están en authModule
            const userEmpresa = rootState.authModule?.user?.empresa || null;

            commit("SET_DASHBOARD", {
                total_productos: data.total_productos || 0,
                total_clientes: data.total_clientes || 0,
                ventas_recientes: data.ventas_recientes || [],
                sucursal: data.sucursal || state.selectedBranch,
                empresa: data.empresa || userEmpresa,
            });

            commit("SET_SUCURSALES", data.sucursales || state.sucursales);

            const defaultBranch =
                data.sucursal ||
                state.selectedBranch ||
                data.sucursales?.[0] ||
                null;
            commit("SET_SELECTED_BRANCH", defaultBranch);
        } catch (error) {
            if (error.response?.status === 429) {
                console.warn("API dashboard rate limited:", error);
            } else {
                console.error(error);
            }
        } finally {
            commit("SET_DASHBOARD_LOADING", false);
        }
    },

    // Esta acción coordina llamadas a otros módulos mediante { root: true }
    async loadData({ dispatch }) {
        try {
            await Promise.all([
                dispatch("products/loadProductos", null, { root: true }),
                dispatch("clients/loadClientes", null, { root: true }),
                dispatch("purchases/loadSuppliers", null, { root: true }),
            ]);
        } catch (error) {
            console.error(
                "Error cargando los datos iniciales paralelos:",
                error
            );
        }
    },

    async onBranchChange({ commit, dispatch, rootState }) {
        try {
            // 1. Cargar catálogos básicos de productos, clientes, etc.
            await dispatch("loadData");

            // 2. Actualizar la sucursal actual en el estado local
            commit("UPDATE_DASHBOARD_BRANCH", state.selectedBranch);

            // 3. Recargar métricas del dashboard
            await dispatch("loadDashboard");

            // 4. Leer el 'step' desde el módulo que maneje la navegación
            const currentStep =
                rootState.navigation?.step || rootState.authModule?.step;

            // 5. Cargar datos específicos dependiendo de la sección activa
            if (currentStep === "reports") {
                await dispatch("reports/loadReports", null, { root: true });
            }
            if (currentStep === "compras") {
                await dispatch("purchases/loadSuppliers", null, { root: true });
                await dispatch("purchases/loadCompras", null, { root: true });
            }
            if (currentStep === "inventario") {
                await dispatch("inventory/loadInventory", null, { root: true });
            }
        } catch (error) {
            console.error("Error en el cambio de sucursal:", error);
        }
    },
};

export default {
    namespaced: true,
    state,
    getters,
    mutations,
    actions,
};
