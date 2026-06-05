<template>
  <section class="page active">
    <header class="panel-header">
      <div>
        <h1>Dashboard</h1>
        <p>Resumen de sucursal y actividad de ventas.</p>
      </div>
      <div class="header-actions">
        <button type="button" class="button-primary" @click="navigateTo('pos')">Ir a Ventas</button>
        <button type="button" class="button-secondary" @click="navigateTo('reports')">Ver Reportes</button>
      </div>
    </header>
    <div class="grid-3 gap-16">
      <div class="panel card">
        <h3>Usuarios</h3>
        <p>{{ (user && user.nombre) || '---' }}</p>
        <small>{{ (user && user.rol && user.rol.nombre) || 'No asignado' }}</small>
      </div>
      <div class="panel card">
        <h3>Sucursal activa</h3>
        <p>{{ (dashboard.sucursal && dashboard.sucursal.nombre) || (selectedBranch && selectedBranch.nombre) || '---' }}</p>
        <small>{{ (dashboard.sucursal && dashboard.sucursal.ciudad) || (selectedBranch && selectedBranch.ciudad) || '' }}</small>
      </div>
      <div class="panel card">
        <h3>Empresa</h3>
        <p>{{ (dashboard.empresa && dashboard.empresa.razon_social) || (user && user.empresa && user.empresa.razon_social) || '---' }}</p>
        <small>{{ (dashboard.empresa && dashboard.empresa.rubro) || (user && user.empresa && user.empresa.rubro) || '' }}</small>
      </div>
    </div>
    <div class="grid-3 gap-16 mt-16">
      <div class="panel card">
        <h3>Productos</h3>
        <p>{{ dashboard.total_productos }}</p>
      </div>
      <div class="panel card">
        <h3>Clientes</h3>
        <p>{{ dashboard.total_clientes }}</p>
      </div>
      <div class="panel card">
        <h3>Ventas recientes</h3>
        <p>{{ dashboard.ventas_recientes.length }}</p>
      </div>
    </div>
    <div class="panel mt-16">
      <h2>Ventas recientes</h2>
      <ul class="list">
        <li v-for="venta in dashboard.ventas_recientes" :key="venta.id" class="list-item">
          <strong>{{ venta.documento }}</strong>
          <span>{{ Number(venta.total).toFixed(2) }}</span><br />
          <small>{{ new Date(venta.fecha_venta).toLocaleString() }}</small>
        </li>
      </ul>
    </div>
  </section>
</template>

<script>
export default {
  name: 'DashboardView',
  created() {
    if (!this.dashboard || !this.dashboard.ventas_recientes) {
      this.loadDashboard().catch(console.error);
    }
  },
};
</script>
