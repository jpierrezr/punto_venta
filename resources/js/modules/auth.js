const state = {
    authenticated: false,
    token: window.localStorage.getItem("pos_auth_token") || null,
    user: null,
    error: null,
    loadingCurrentUser: false,
    step: "login",
};

const mutations = {
    SET_TOKEN(state, token) {
        state.token = token;
        state.authenticated = !!token;
        if (token) {
            window.localStorage.setItem("pos_auth_token", token);
            window.axios.defaults.headers.common[
                "Authorization"
            ] = `Bearer ${token}`;
        } else {
            window.localStorage.removeItem("pos_auth_token");
            delete window.axios.defaults.headers.common["Authorization"];
        }
    },
    SET_USER(state, user) {
        state.user = user;
        if (user) state.authenticated = true;
    },
    SET_ERROR(state, error) {
        state.error = error;
    },
    SET_LOADING_USER(state, status) {
        state.loadingCurrentUser = status;
    },
    SET_STEP(state, step) {
        state.step = step;
    },
    RESET_AUTH(state) {
        state.authenticated = false;
        state.token = null;
        state.user = null;
        state.step = "login";
        state.error = null;
    },
};

const actions = {
    initAuth({ commit, state }) {
        if (state.token) {
            window.axios.defaults.headers.common[
                "Authorization"
            ] = `Bearer ${state.token}`;
        }
    },

    async login({ commit }, credentials) {
        commit("SET_ERROR", null);
        try {
            const response = await window.axios.post("/api/login", credentials);
            commit("SET_TOKEN", response.data.token);
            commit("SET_USER", response.data.user);
            commit("SET_STEP", "dashboard");
            return response.data;
        } catch (error) {
            const errMsg = error.response?.data?.message || error.message;
            commit("SET_ERROR", errMsg);
            throw error;
        }
    },

    async loadCurrentUser({ commit, state }) {
        if (state.loadingCurrentUser) return;

        commit("SET_LOADING_USER", true);
        try {
            const response = await window.axios.get("/api/me");
            commit("SET_USER", response.data);
            commit("SET_STEP", "dashboard");
        } catch (error) {
            if (error.response?.status === 429) {
                commit(
                    "SET_ERROR",
                    "Demasiadas solicitudes. Por favor espere un momento."
                );
            }
            commit("SET_TOKEN", null);
            commit("SET_STEP", "login");
        } finally {
            commit("SET_LOADING_USER", false);
        }
    },

    async logout({ commit }) {
        try {
            await window.axios.post("/api/logout");
        } catch (error) {
            console.warn(error);
        }

        commit("RESET_AUTH");

        try {
            history.pushState(null, "", "/login");
        } catch (e) {
            window.location.hash = "login";
        }
    },
};

export default {
    namespaced: true, // ¡Clave para evitar colisiones de nombres!
    state,
    mutations,
    actions,
};
