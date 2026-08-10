<template>
    <v-app>
        <v-navigation-drawer v-model="$store.state.mostrarMenu" app>
            <v-list-item color="#F4F7FB">
                <v-list-item-content>
                    <center>
                        <p
                            class="my-1"
                            style="font-size: 1.5em; font-weight: bold"
                        >
                            {{ sucursal.nombre }}
                        </p>
                    </center>
                    <center>
                        <p
                            class="my-1"
                            style="
                                font-size: 1em;
                                font-weight: bold;
                                font-style: italic;
                            "
                        >
                            {{ sucursal.direccion }}
                        </p>
                    </center>

                    <p class="my-1" style="font-size: 1em; font-style: italic">
                        <b>Usuario:</b> {{ user.nombre }}
                    </p>
                </v-list-item-content>
            </v-list-item>

            <v-divider></v-divider>

            <v-list dense nav>
                <v-list-item
                    v-for="item in items"
                    :key="item.title"
                    link
                    @click="navigate(item.name)"
                >
                    <v-list-item-icon>
                        <v-icon>{{ item.icon }}</v-icon>
                    </v-list-item-icon>

                    <v-list-item-content>
                        <v-list-item-title>{{ item.title }}</v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list>
            <template v-slot:append>
                <div class="pa-2">
                    <v-btn class="btn-cancel" text block @click="logout">
                        Cerrar Sesión
                    </v-btn>
                </div>
            </template>
        </v-navigation-drawer>

        <v-app-bar app color="#1E293B" dark elevation="2">
            <v-app-bar-nav-icon @click="$store.state.mostrarMenu = !$store.state.mostrarMenu"></v-app-bar-nav-icon>

            <v-toolbar-title>{{ title }}</v-toolbar-title>
        </v-app-bar>
        <!--  -->

        <v-main>
            <router-view></router-view>
        </v-main>
    </v-app>
</template>

<script>
export default {
    name: "App",
    data() {
        return {
            user: {},
            sucursal: {},
            title: "Punto de Venta",
            items: [
                { title: "Dashboard", name: "", icon: "mdi-view-dashboard" },
                { title: "Ventas", name: "Ventas", icon: "mdi-cash-register" },
                {
                    title: "Productos",
                    name: "productos",
                    icon: "mdi-package-variant",
                },
                { title: "Clientes", name: "", icon: "mdi-account-group" },
                {
                    title: "Proformas",
                    name: "",
                    icon: "mdi-file-document-box-multiple",
                },
                { title: "Reportes", name: "", icon: "mdi-chart-bar" },
            ],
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
    methods: {
        logout() {
            localStorage.clear();
            this.$router.push("/login");
        },
        async navigate(name) {
            if (this.$route.name === name) {
                return;
            }
            if (name) {
                try {
                    await this.$router.push({ name: name });
                } catch (error) {
                    console.error("Error al navegar:", error);
                }
            }
        },
    },
};
</script>
<style>
:root {
    --bg-glacial: #f4f7fb;
    --dark-kaiba: #1e293b;
    --azul-ojos-azules: #2563eb;
    --azul-hover: #1d4ed8;
    --verde-magia: #10b981;
    --verde-hover: #059669;
    --rojo-trampa: #ef4444;
    --rojo-hover: #dc2626;
    --texto-oscuro: #0f172a;
}

/* 2. ESTILOS GENERALES DE LA APP */
body {
    margin: 0;
    font-family: "Segoe UI", Roboto, sans-serif;
    background-color: var(--bg-glacial);
    color: var(--texto-oscuro);
}

.pos-container {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.pos-header {
    background-color: var(--dark-kaiba);
    color: #ffffff;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pos-content {
    padding: 2rem;
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
}

.cart-preview {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    margin-bottom: 2rem;
    text-align: right;
    border: 1px solid #e2e8f0;
}

/* 3. BOTONES (ESTILO BASE Y COLORES DEL DRAGÓN) */
.actions-grid {
    display: flex;
    gap: 1rem;
}

/* Estilo Base de los Botones (UI/UX Limpio y Esquinas Suaves) */
.btn {
    flex: 1;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: bold;
    border: none;
    border-radius: 8px; /* Bordes redondeados modernos */
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Botón Interacción / Azul Ojos Azules */
.btn-action {
    background-color: var(--azul-ojos-azules) !important;
    color: #fff !important;
}
.btn-action:hover {
    background-color: var(--azul-hover);
    box-shadow: 0 0 12px rgba(37, 99, 235, 0.4); /* Efecto brillo místico */
}

/* Botón Éxito / Verde Magia */
.btn-confirm {
    background-color: var(--verde-magia) !important;
    color: #fff !important;
}
.btn-confirm:hover {
    background-color: var(--verde-hover);
    box-shadow: 0 0 12px rgba(16, 185, 129, 0.4);
}

/* Botón Peligro / Rojo Trampa */
.btn-cancel {
    background-color: var(--rojo-trampa);
    color: #fff !important;
}
.btn-cancel:hover {
    background-color: var(--rojo-hover);
    box-shadow: 0 0 12px rgba(239, 68, 68, 0.4);
}
</style>
