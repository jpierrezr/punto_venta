<template>
    <v-app>
        <Sidebar />

        <v-app-bar app color="#1E293B" dark elevation="2">
            <v-app-bar-nav-icon
                @click="$store.state.mostrarMenu = !$store.state.mostrarMenu"
            ></v-app-bar-nav-icon>

            <v-toolbar-title>
                <BarraSuperior />
            </v-toolbar-title>
        </v-app-bar>
        <!--  -->

        <v-main>
            <router-view></router-view>
        </v-main>
    </v-app>
</template>

<script>
import { mapActions, mapState } from "vuex";
import BarraSuperior from "./components/DashBoard/BarraSuperior.vue";
import Sidebar from "./components/Sidebar.vue";
export default {
    name: "App",
    components: {
        BarraSuperior,
        Sidebar,
    },
    data() {
        return {
            user: {},
            sucursal: {},
        };
    },
    mounted() {
        this.user = localStorage.getItem("user")
            ? JSON.parse(localStorage.getItem("user"))
            : {};
        this.sucursal = localStorage.getItem("sucursal")
            ? JSON.parse(localStorage.getItem("sucursal"))
            : {};
    },
    methods: {},
    computed: {
        ...mapState(["title"]),
    },
};
</script>
<style></style>
