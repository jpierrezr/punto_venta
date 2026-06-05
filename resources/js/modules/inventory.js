const state = {
    inventory: [],
    inventorySummary: {
        total_productos: 0,
        total_stock: 0,
        low_stock_count: 0,
        low_stock_products: [],
    },
    inventoryLoading: false,
};

const mutations = {
    SET_INVENTORY(state, inventory) {
        state.inventory = inventory;
    },
    SET_INVENTORY_SUMMARY(state, summary) {
        state.inventorySummary = summary;
    },
    SET_INVENTORY_LOADING(state, status) {
        state.inventoryLoading = status;
    },
};

const actions = {
    async loadInventory({ commit, rootState }) {
        commit("SET_INVENTORY_LOADING", true);
        try {
            const params = {};

            // Accedemos a la sucursal seleccionada que vive en el módulo 'dashboard'
            const selectedBranch = rootState.dashboard?.selectedBranch;
            if (selectedBranch?.id) {
                params.sucursal_id = selectedBranch.id;
            }

            const response = await window.axios.get("/api/inventario", {
                params,
            });

            // Asignamos el listado de productos del inventario
            commit("SET_INVENTORY", response.data.data || []);

            // Si tu backend envía el resumen integrado (ej. response.data.summary), úsalo aquí.
            // Si viene directo en data, dejamos un fallback seguro para que no rompa tu interfaz.
            commit(
                "SET_INVENTORY_SUMMARY",
                response.data.summary || {
                    total_productos: response.data.total_productos || 0,
                    total_stock: response.data.total_stock || 0,
                    low_stock_count: response.data.low_stock_count || 0,
                    low_stock_products: response.data.low_stock_products || [],
                }
            );
        } catch (error) {
            console.error("Error cargando el inventario:", error);
        } finally {
            commit("SET_INVENTORY_LOADING", false);
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
