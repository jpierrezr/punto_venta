const state = {
    products: [],
    categorias: [],
    productsLoading: false,
    pagina_actual: 1,
    total_registros: 1,
    total_paginas: 1,
    limite_por_pagina: 10,
};

const mutations = {
    SET_PRODUCTS(state, data) {
        state.products = data.productos || [];
        state.pagina_actual = data.pagina_actual || 1;
        state.total_registros = data.total_registros || 1;
        state.limite_por_pagina = data.limite_por_pagina || 1;
        state.total_paginas = Math.ceil(state.total_registros / state.limite_por_pagina);
    },
    ADD_PRODUCT_TO_LIST(state, product) {
        // Inserta el nuevo producto al inicio de la lista para que se vea reflejado inmediatamente
        state.products.unshift(product);
    },
    SET_PRODUCTS_LOADING(state, status) {
        state.productsLoading = status;
    },
    SET_CATALOGO_PRODUCTOS(state, status) {
        state.products = status;
    },
    SET_CATALOGO_CATEGORIA(state, status) {
        state.categorias = status;
    },
};

const actions = {
    // Acción para cargar los productos desde la API de Laravel

    async buscarProductosParaPos({ commit }, filtros) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/productos/buscar-listado", {
                params: {
                    nombre: filtros.nombre,
                    marca: filtros.marca,
                    sucursal_id: sucursal.id,
                    categoria: filtros.categoria,
                },
            });

            if (response.data && response.data.estadoflag) {
                commit("SET_CATALOGO_PRODUCTOS", response.data.data);
                return response.data.data;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_CATALOGO_PRODUCTOS", []);
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
            commit("SET_CATALOGO_PRODUCTOS", []);
            return [];
        }
    },
    async buscarProductosCategoria({ commit }, filtros) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get(
                "/api/productos/categoria-listado",
                {
                    params: {
                        nombre: filtros.nombre,
                        marca: filtros.marca,
                        sucursal_id: sucursal.id,
                    },
                }
            );

            if (response.data && response.data.estadoflag) {
                let res = [{ categoria: "Todos" }, ...response.data.data];
                commit("SET_CATALOGO_CATEGORIA", res);
                return res;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_CATALOGO_CATEGORIA", []);
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
            commit("SET_CATALOGO_PRODUCTOS", []);
            return [];
        }
    },

    async listadoProductos({ commit }, filtros) {
        let sucursal = JSON.parse(localStorage.getItem("sucursal"));
        try {
            const response = await axios.get("/api/productos/listado", {
                params: {
                    ...filtros,
                    sucursal_id: sucursal.id,
                },
            });

            if (response.data && response.data.estadoflag) {
                let res = response.data.data;
                commit("SET_PRODUCTS", res);
                return res;
            } else {
                console.warn(
                    "Mensaje del sistema:",
                    response.data.mensaje || "No se hallaron registros."
                );
                commit("SET_PRODUCTS", []);
                return [];
            }
        } catch (error) {
            console.error(
                "Error crítico al buscar productos en el módulo:",
                error
            );
            commit("SET_PRODUCTS", []);
            return [];
        }
    },

    // Acción para crear un nuevo producto
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
