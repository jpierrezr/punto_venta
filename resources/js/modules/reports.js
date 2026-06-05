const state = {
    reports: {
        salesByBranch: [],
        topProducts: [],
        purchasesByBranch: [],
        inventorySummary: null,
        closure: null,
    },
    reportsLoading: false,
    closureLoading: false,
};

const mutations = {
    SET_REPORTS(state, reportsData) {
        state.reports = { ...state.reports, ...reportsData };
    },
    SET_CLOSURE(state, closureData) {
        state.reports.closure = closureData;
    },
    SET_REPORTS_LOADING(state, status) {
        state.reportsLoading = status;
    },
    SET_CLOSURE_LOADING(state, status) {
        state.closureLoading = status;
    },
};

const actions = {
    // Carga de reportes generales en paralelo utilizando rootState
    async loadReports({ commit, rootState }) {
        commit("SET_REPORTS_LOADING", true);
        try {
            const branchId = rootState.dashboard?.selectedBranch?.id || null;
            const params = { sucursal_id: branchId };

            // Ejecutamos las promesas en paralelo para optimizar la carga del servidor
            const [
                salesResponse,
                topResponse,
                purchasesResponse,
                inventoryResponse,
            ] = await Promise.all([
                window.axios.get("/api/reportes/ventas-sucursal", { params }),
                window.axios.get("/api/reportes/productos-mas-vendidos", {
                    params,
                }),
                window.axios.get("/api/reportes/compras-sucursal", { params }),
                window.axios.get("/api/reportes/inventario", { params }),
            ]);

            commit("SET_REPORTS", {
                salesByBranch: salesResponse.data.data || [],
                topProducts: topResponse.data.data || [],
                purchasesByBranch: purchasesResponse.data.data || [],
                inventorySummary: inventoryResponse.data.data || null,
            });
        } catch (error) {
            console.error("Error cargando los reportes generales:", error);
        } finally {
            commit("SET_REPORTS_LOADING", false);
        }
    },

    // Carga del reporte de Cierre de Caja filtrado por el rango de fechas de la UI
    async loadClosure({ commit, rootState }, dateFilters = {}) {
        commit("SET_CLOSURE_LOADING", true);
        try {
            const branchId = rootState.dashboard?.selectedBranch?.id || null;

            const response = await window.axios.get(
                "/api/reportes/cierre-caja",
                {
                    params: {
                        sucursal_id: branchId,
                        desde: dateFilters.desde || null,
                        hasta: dateFilters.hasta || null,
                    },
                }
            );

            commit("SET_CLOSURE", response.data.data || null);
        } catch (error) {
            console.error("Error cargando el cierre de caja:", error);
        } finally {
            commit("SET_CLOSURE_LOADING", false);
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
