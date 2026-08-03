import puntoVentaModule from "../modules/puntoVenta";
import Swal from "sweetalert2";
const { state: puntoVentaState } = puntoVentaModule;
const state = {
    user: JSON.parse(localStorage.getItem("user")),
    sucursal: JSON.parse(localStorage.getItem("sucursal")),
    empresa: JSON.parse(localStorage.getItem("empresa")),
};

const mutations = {};

const actions = {
    async setProforma({}, data) {
        let Idempotency_Key = data.Idempotency_Key;
        let body = {
            ...data,
            usuario: state.user,
            sucursal: state.sucursal,
            empresa: state.empresa,
        };
        try {
            // 3. Hacemos el POST pasando la cabecera
            const response = await axios.post("/api/proforma", body, {
                headers: {
                    "Idempotency-Key": Idempotency_Key,
                },
            });

            return response.data;
        } catch (error) {
            console.error("Error al guardar proforma:", error);
            throw error; // Lo relanzamos para que el componente sepa que falló
        }
    },
    async setVenta({}, data) {
        let res = {};
        try {
            let sucursal = JSON.parse(localStorage.getItem("sucursal"));
            let body = {
                ...data,
                usuario_id: state.user.id,
                sucursal_id: state.sucursal.id,
                empresa_id: state.empresa.id,
                puntoventa_id: puntoVentaState.puntoVentas[0].id,
            };
            const response = await axios.post("/api/punto-venta/venta", {
                venta: body,
            });
            res = response.data;
            if (response.data && response.data.estadoflag) {
                Swal.fire({
                    icon: "success",
                    title: "Confirmación",
                    text: response.data.mensaje,
                });
            } else {
            }
            return res;
        } catch (error) {
            console.error(error);
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
