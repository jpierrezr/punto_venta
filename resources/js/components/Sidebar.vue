<template>
    <v-navigation-drawer
        v-model="$store.state.mostrarMenu"
        app
        class="sidebar px-3"
        width="270"
        
    >
        <!-- =====================================================
             BRAND / SUCURSAL
        ====================================================== -->
        <div class="sidebar-header">
            <div class="brand-row">
                <div class="brand-icon">
                    <v-icon>mdi-storefront-outline</v-icon>
                </div>

                <div class="brand-text">
                    <span>SISTEMA</span>
                    <strong>PUNTO DE VENTA</strong>
                </div>
            </div>

            <div class="branch-card">
                <div class="branch-icon">
                    <v-icon small>mdi-store-marker-outline</v-icon>
                </div>

                <div class="branch-info">
                    <span>SUCURSAL</span>

                    <strong>
                        {{ sucursal.nombre || "Sucursal" }}
                    </strong>

                    <small>
                        {{ sucursal.direccion || "Sin dirección registrada" }}
                    </small>
                </div>
            </div>
        </div>

        <!-- =====================================================
             USUARIO
        ====================================================== -->
        <!-- <div class="user-card">
            <div class="user-avatar">
                <span>
                    {{
                        user.nombre ? user.nombre.charAt(0).toUpperCase() : "U"
                    }}
                </span>
            </div>

            <div class="user-info">
                <span>USUARIO ACTIVO</span>

                <strong>
                    {{ user.nombre || "Usuario" }}
                </strong>

                <div class="online-status">
                    <span class="online-dot"></span>
                    Sesión activa
                </div>
            </div>
        </div> -->

        <!-- <v-divider class="sidebar-divider"></v-divider> -->

        <!-- =====================================================
             NAVEGACIÓN
        ====================================================== -->
        <div class="menu-label">MENÚ PRINCIPAL</div>

        <v-list dense nav class="navigation-list">
            <v-list-item
                v-for="item in items"
                :key="item.title"
                link
                class="menu-item"
                :class="{
                    'menu-item-active': $route.name === item.name,
                }"
                @click="navigate(item.name)"
            >
                <div class="menu-active-indicator"></div>

                <v-list-item-icon class="menu-icon">
                    <v-icon>
                        {{ item.icon }}
                    </v-icon>
                </v-list-item-icon>

                <v-list-item-content>
                    <v-list-item-title>
                        {{ item.title }}
                    </v-list-item-title>
                </v-list-item-content>

                <v-icon
                    v-if="$route.name === item.name"
                    small
                    class="active-arrow"
                >
                    mdi-chevron-right
                </v-icon>
            </v-list-item>
        </v-list>

        <!-- =====================================================
             FOOTER
        ====================================================== -->
        <template v-slot:append>
            <div class="sidebar-footer">
                <div class="footer-divider"></div>

                <v-btn block text class="logout-btn" @click="logout">
                    <div class="logout-icon">
                        <v-icon small> mdi-logout </v-icon>
                    </div>

                    <span> Cerrar sesión </span>
                </v-btn>

                <div class="version">Sistema POS</div>
            </div>
        </template>
    </v-navigation-drawer>
</template>

<script>
export default {
    name: "Sidebar",

    data() {
        return {
            user: {},
            sucursal: {},

            items: [
                {
                    title: "Dashboard",
                    icon: "mdi-view-dashboard-outline",
                    name: "dashboard",
                },

                {
                    title: "Ventas",
                    icon: "mdi-point-of-sale",
                    name: "Ventas",
                },

                {
                    title: "Productos",
                    icon: "mdi-package-variant-closed",
                    name: "productos",
                },

                {
                    title: "Clientes",
                    icon: "mdi-account-group-outline",
                    name: "clientes",
                },

                {
                    title: "Proveedores",
                    icon: "mdi-truck-delivery-outline",
                    name: "proveedores",
                },

                {
                    title: "Usuarios",
                    icon: "mdi-account-cog-outline",
                    name: "usuarios",
                },

                {
                    title: "Sucursales",
                    icon: "mdi-store-marker-outline",
                    name: "sucursales",
                },
            ],
        };
    },

    mounted() {
        this.cargarInformacionUsuario();
    },

    methods: {
        cargarInformacionUsuario() {
            try {
                const user = localStorage.getItem("user");

                if (user) {
                    this.user = JSON.parse(user);
                }
            } catch (error) {
                console.error("Error al cargar usuario:", error);
            }

            /*
             * Se mantiene la estructura existente.
             * Si la sucursal ya es cargada por otro proceso
             * de tu aplicación, seguirá utilizándose aquí.
             */
            try {
                const sucursal = localStorage.getItem("sucursal");

                if (sucursal) {
                    this.sucursal = JSON.parse(sucursal);
                }
            } catch (error) {
                console.error("Error al cargar sucursal:", error);
            }
        },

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
                    await this.$router.push({
                        name: name,
                    });
                } catch (error) {
                    console.error("Error al navegar:", error);
                }
            }
        },
    },
};
</script>

<style scoped>
/* =========================================================
   PALETA
========================================================= */
.sidebar {
    --green: #18b281;
    --red: #e23853;
    --yellow: #dac45b;
    --purple: #7a398c;
    --platinum: #e4e7eb;
    --navy: #153f5e;
}

/* =========================================================
   DRAWER
========================================================= */
::v-deep .sidebar .v-navigation-drawer__content {
    background: #ffffff;
}

::v-deep .sidebar .v-navigation-drawer__border {
    background: var(--platinum) !important;
}

/* =========================================================
   HEADER
========================================================= */
.sidebar-header {
    /* padding: 22px px 14px; */
}

.brand-row {
    display: flex;
    align-items: center;
    gap: 11px;

    margin-bottom: 20px;
}

.brand-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 43px;
    height: 43px;

    border-radius: 11px;

    color: #ffffff;
    background: var(--navy);

    box-shadow: 0 6px 15px rgba(21, 63, 94, 0.16);
}

.brand-icon .v-icon {
    font-size: 23px;
}

.brand-text span {
    display: block;

    color: var(--green);

    font-size: 8px;
    font-weight: 900;
    letter-spacing: 1.8px;
}

.brand-text strong {
    display: block;

    margin-top: 1px;

    color: var(--navy);

    font-size: 13px;
    font-weight: 900;
    letter-spacing: 0.3px;
}

/* =========================================================
   SUCURSAL
========================================================= */
.branch-card {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    padding: 12px;

    border: 1px solid #e4eaee;
    border-radius: 10px;

    background: #f7f9fa;
}

.branch-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 31px;
    height: 31px;

    border-radius: 8px;

    color: var(--purple);
    background: rgba(122, 57, 140, 0.09);
}

.branch-info {
    min-width: 0;
}

.branch-info span {
    display: block;

    color: #9aa5ad;

    font-size: 7px;
    font-weight: 900;
    letter-spacing: 1px;
}

.branch-info strong {
    display: block;

    margin-top: 2px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: var(--navy);

    font-size: 11px;
    font-weight: 900;
}

.branch-info small {
    display: block;

    margin-top: 3px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: #8d99a2;

    font-size: 8px;
}

/* =========================================================
   USUARIO
========================================================= */
.user-card {
    display: flex;
    align-items: center;
    gap: 10px;

    margin: 2px 0px 15px;
    padding: 10px 0px;

    border-radius: 10px;

    background: rgba(24, 178, 129, 0.055);
}

.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 36px;
    height: 36px;

    border-radius: 50%;

    color: #ffffff;
    background: var(--green);

    font-size: 14px;
    font-weight: 900;
}

.user-info {
    min-width: 0;
}

.user-info > span {
    display: block;

    color: #91a09a;

    font-size: 7px;
    font-weight: 900;
    letter-spacing: 0.8px;
}

.user-info strong {
    display: block;

    margin-top: 2px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: var(--navy);

    font-size: 11px;
    font-weight: 900;
}

.online-status {
    display: flex;
    align-items: center;
    gap: 4px;

    margin-top: 3px;

    color: #7c8d86;

    font-size: 8px;
}

.online-dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: var(--green);

    box-shadow: 0 0 0 3px rgba(24, 178, 129, 0.1);
}

.sidebar-divider {
    margin: 0 18px !important;

    border-color: var(--platinum) !important;
}

/* =========================================================
   MENU LABEL
========================================================= */
.menu-label {
    padding: 17px 20px 7px;

    color: #a1abb2;

    font-size: 8px;
    font-weight: 900;
    letter-spacing: 1.3px;
}

/* =========================================================
   MENU ITEMS
========================================================= */
.navigation-list {
    padding: 0 10px !important;
}

.menu-item {
    min-height: 42px !important;
    height: 42px;
    /* margin: 2px 8px; */
    padding: 0 12px !important;
    border-radius: 8px;
}

.menu-item:hover {
    color: var(--navy) !important;
    background: #f4f7f8 !important;

    transform: translateX(2px);
}

.menu-icon {
    display: flex !important;
    align-items: center;
    justify-content: center;

    width: 36px !important;
    min-width: 36px !important;

    /* margin: 0 7px 0 0 !important; */
}

.menu-icon .v-icon {
    color: #82919b;

    font-size: 20px;

    transition: color 0.15s ease;
}

::v-deep .menu-item .v-list-item__title {
    color: #687782;

    font-size: 11px;
    font-weight: 700;

    transition: color 0.15s ease;
}

.menu-item:hover .menu-icon .v-icon,
.menu-item:hover .v-list-item__title {
    color: var(--navy);
}

/* =========================================================
   ACTIVE ITEM
========================================================= */
.menu-item-active {
    color: var(--green) !important;
    background: rgba(24, 178, 129, 0.09) !important;
}

.menu-item-active .menu-icon .v-icon {
    color: var(--green) !important;
}

::v-deep .menu-item-active .v-list-item__title {
    color: var(--navy) !important;
    font-weight: 900;
}

.menu-active-indicator {
    position: absolute;
    left: 0;
    top: 8px;
    bottom: 8px;

    width: 3px;

    border-radius: 0 4px 4px 0;

    background: transparent;
}

.menu-item-active .menu-active-indicator {
    background: var(--green);
}

.active-arrow {
    margin-right: 3px;

    color: var(--green) !important;
}

/* =========================================================
   FOOTER
========================================================= */
.sidebar-footer {
    padding: 0 12px 12px;
}

.footer-divider {
    height: 1px;

    margin: 0 6px 10px;

    background: var(--platinum);
}

.logout-btn {
    justify-content: flex-start !important;

    min-height: 43px !important;

    padding: 0 10px !important;

    border-radius: 9px !important;

    color: var(--red) !important;

    font-size: 11px;
    font-weight: 800;

    text-transform: none;
}

.logout-btn:hover {
    background: rgba(226, 56, 83, 0.07) !important;
}

.logout-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 31px;
    height: 31px;

    margin-right: 9px;

    border-radius: 8px;

    background: rgba(226, 56, 83, 0.08);
}

.version {
    padding-top: 8px;

    color: #b0b8bd;

    text-align: center;

    font-size: 7px;
    font-weight: 700;
    letter-spacing: 0.7px;
}

/* =========================================================
   RESPONSIVE
========================================================= */
@media (max-width: 600px) {
    .sidebar-header {
        padding-top: 17px;
    }
}
.v-navigation-drawer {
    /* width: 250px !important; */
}

.menu-item .v-list-item__icon {
    margin-right: 12px !important;
}

.menu-item .v-list-item__title {
    font-size: 13px;
    font-weight: 600;
}

.menu-section-title {
    margin: 12px 14px 6px;
    font-size: 10px;
}
</style>
