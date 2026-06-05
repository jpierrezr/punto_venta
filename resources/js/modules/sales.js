const state = {
    user: JSON.parse(localStorage.getItem("user")),
    sucursal: JSON.parse(localStorage.getItem("sucursal")),
    empresa: JSON.parse(localStorage.getItem("empresa")),
};

const mutations = {};

const actions = {
    async setProforma({}, data) {
        console.log('data',data)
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
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
