<template>
  <div class="modal-overlay">
    <div class="modal-card">
      <div class="modal-header">
        <h2>Registrar cliente</h2>
        <button type="button" class="button-text" @click="$emit('close')">Cerrar</button>
      </div>
      <div class="form-grid gap-16">
        <input type="text" placeholder="Nombre del cliente" :value="name" @input="$emit('update:name', $event.target.value)" />
        <input type="email" placeholder="Email del cliente (opcional)" :value="email" @input="$emit('update:email', $event.target.value)" />
      </div>
      <div class="mt-16 row gap-16">
        <button type="button" class="button-secondary" @click="$emit('close')">Cancelar</button>
        <button type="button" class="button-primary" @click="$emit('save-client')">Guardar cliente</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ClientModal',
  props: {
    name: String,
    email: String,
  },
};
</script>
