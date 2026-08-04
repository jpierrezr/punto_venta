const state = {
    marca: [],
};

const mutations = {
    SET_MARCA(state, data) {
        state.marca = data;
    },
};
const actions = {
    async cargarMarcas({ commit }) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/marcas/cargar", {
                params: { sucursal_id: sucursal.id },
            });
            if (response.data && response.data.estadoflag) {
                commit("SET_MARCA", response.data.data);
            } else {
                commit("SET_MARCA", []);
            }
        } catch (error) {
            console.error("Error al cargar las marcas:", error);
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
