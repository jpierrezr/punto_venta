const state = {
    tipoDocumentoVenta: [],
};

const mutations = {
    SET_TIPO_DOCUMENTO_VENTA(state, data) {
        state.tipoDocumentoVenta = data;
    },
};

const actions = {
    async cargarTipoDocumentoVenta({ commit }, filtros) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/tipo-documento/cargar", {
                params: { ...filtros, sucursal_id: sucursal.id },
            });

            if (response.data && response.data.estadoflag) {
                commit("SET_TIPO_DOCUMENTO_VENTA", response.data.data);
                return response.data.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_TIPO_DOCUMENTO_VENTA", []);
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
            commit("SET_TIPO_DOCUMENTO_VENTA", []);
            return [];
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
