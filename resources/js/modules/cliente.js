const state = {
    clientes: [],
};

const mutations = {
    SET_CLIENTE(state, data) {
        state.clientes = data;
    },
};
const actions = {
    async cargarCliente({ commit }, filtros) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/cliente/cargar", {
                params: { ...filtros, sucursal_id: sucursal.id },
            });

            if (response.data && response.data[0].estadoflag) {
                commit("SET_CLIENTE", response.data[0].data);
                return response.data.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_CLIENTE", []);
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
            commit("SET_CLIENTE", []);
            return [];
        }
    },
    async buscarDNIRUC({ commit }, dniruc) {
        if (dniruc.length !== 8 && dniruc.length !== 11) {
            return {};
        }

        try {
            const response = await axios.get(
                `/api/consultar-documento/${dniruc}`
            );

            if (response.data.success) {
                return response.data.data;
            }
            return {};
        } catch (error) {
            console.error("Error consultando documento en el POS:", error);
            return {};
        }
    },
    async registroCliente({ commit }, data) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.post("/api/cliente/registro", {
                datos: { ...data, sucursal_id: sucursal.id },
            });

            if (response.data && response.data.estadoflag) {
                return response.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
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
