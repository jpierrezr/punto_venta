import { v4 as uuidv4 } from "uuid";

const state = {
    puntoVentas: [],
    serieCorrelativo: {},
};

const mutations = {
    SET_PUNTO_VENTAS(state, puntoVentas) {
        state.puntoVentas = puntoVentas;
    },
    SET_SERIE_CORRELATIVO(state, serieCorrelativo) {
        state.serieCorrelativo = serieCorrelativo;
    },
};

const actions = {
    async cargarPuntoVentas({ commit }) {
        try {
            let sucursal = JSON.parse(localStorage.getItem("sucursal"));
            const response = await axios.get("/api/punto-venta/cargar", {
                params: { sucursal_id: sucursal.id },
            });
            if (response.data && response.data.estadoflag) {
                commit("SET_PUNTO_VENTAS", response.data.data);
                return response.data.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_PUNTO_VENTAS", []);
                return [];
            }
        } catch (error) {
            console.error("Error al cargar puntos de venta:", error);
        }
    },
    async obtenerSerieCorrelativo({ commit }, filtro) {
        try {
            let sucursal = JSON.parse(localStorage.getItem("sucursal"));
            filtro.sucursal_id = sucursal.id;
            const response = await axios.get(
                "/api/punto-venta/obtener-correlativo",
                {
                    params: { ...filtro },
                }
            );
            if (response.data && response.data.estadoflag) {
                commit("SET_SERIE_CORRELATIVO", response.data.data);
                return response.data.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_SERIE_CORRELATIVO", []);
                return [];
            }
        } catch (error) {
            console.error("Error al cargar puntos de venta:", error);
        }
    },
    
};
export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
