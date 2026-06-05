<template>
  <aside class="sidebar" :class="{ hidden: !sidebarOpen }">
    <div class="brand">
      <button type="button" class="icon-menu" @click="toggleSidebar"><i class="mdi mdi-menu"></i></button>
      <h2>POS Multi-Sucursal</h2>
      <small>{{ (dashboard.empresa && dashboard.empresa.nombre) || (user && user.empresa && user.empresa.nombre) || 'Empresa' }}</small>
    </div>
    <div class="sidebar-section">
      <label for="branch-select">Sucursal</label>
      <select id="branch-select" v-model="selectedBranch" @change="onBranchChange">
        <option v-for="sucursal in branchOptions" :key="sucursal.id" :value="sucursal">
          {{ sucursal.nombre }}
        </option>
      </select>
    </div>
    <nav class="sidebar-nav">
      <button type="button" class="nav-button" :class="{ active: step === 'dashboard' }" @click="navigateTo('dashboard')">Dashboard</button>
      <button type="button" class="nav-button" :class="{ active: step === 'pos' }" @click="navigateTo('pos')">Ventas</button>
      <button type="button" class="nav-button" :class="{ active: step === 'compras' }" @click="navigateTo('compras')">Compras</button>
      <button type="button" class="nav-button" :class="{ active: step === 'productos' }" @click="navigateTo('productos')">Productos</button>
      <button type="button" class="nav-button" :class="{ active: step === 'inventario' }" @click="navigateTo('inventario')">Inventario</button>
      <button type="button" class="nav-button" :class="{ active: step === 'reports' }" @click="navigateTo('reports')">Reportes</button>
    </nav>
    <div class="sidebar-footer">
      <button type="button" @click="logout" class="button-secondary">Cerrar sesión</button>
    </div>
  </aside>
</template>

<script>
export default {
  name: 'Sidebar',
};
</script>
