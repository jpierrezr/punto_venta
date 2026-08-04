const state = {
    categoria: [],
};

const mutations = {
    SET_CATEGORIA(state, data) {
        state.categoria = data;
    },
};
const actions = {
    async cargarCategorias({ commit }) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/categorias/cargar", {
                params: { sucursal_id: sucursal.id },
            });
            console.log("Respuesta de la API de categorías:", response.data);
            if (response.data && response.data.estadoflag) {
                commit("SET_CATEGORIA", response.data.data);
            }else{
                commit("SET_CATEGORIA", []);
            }
        } catch (error) {
            console.error("Error al cargar las categorías:", error);
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
