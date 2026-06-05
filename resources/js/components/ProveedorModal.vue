<template>
  <div class="modal-overlay">
    <div class="modal-card">
      <div class="modal-header">
        <h2>Nuevo proveedor</h2>
        <button type="button" class="button-text" @click="closeProveedorModal">Cerrar</button>
      </div>
      <div class="form-grid gap-16">
        <input type="text" placeholder="Nombre" v-model="newProveedor.nombre" />
        <input type="text" placeholder="Documento" v-model="newProveedor.documento" />
        <input type="text" placeholder="Teléfono" v-model="newProveedor.telefono" />
        <input type="email" placeholder="Email" v-model="newProveedor.email" />
        <input type="text" placeholder="Dirección" v-model="newProveedor.direccion" />
      </div>
      <div class="mt-16 row gap-16">
        <button type="button" class="button-secondary" @click="closeProveedorModal">Cancelar</button>
        <button type="button" class="button-primary" @click="createProveedor">Guardar proveedor</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProveedorModal',
};
</script>
