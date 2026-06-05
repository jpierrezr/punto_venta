<template>
  <div class="panel card">
    <h2>Cliente</h2>
    <div class="form-grid mt-16">
      <div class="search-wrap">
        <input
          type="text"
          placeholder="Buscar cliente o crear nuevo"
          :value="clientQuery"
          @input="onQueryInput"
          @focus="onClientSearchFocus"
          @blur="onClientSearchBlur"
        />
        <ul class="search-dropdown" v-if="clientSearchFocused">
          <li
            v-for="cliente in clients.slice(0, 10)"
            :key="cliente.id"
            class="list-item"
            @mousedown.prevent="$emit('select-client', cliente)"
          >
            <div>
              <strong>{{ cliente.nombre }}</strong>
              <div class="small">{{ cliente.email || 'Sin email' }}</div>
            </div>
          </li>
          <li v-if="clients.length === 0 && canCreateClient" class="list-item client-add" @mousedown.prevent="$emit('create-client')">
            <div>
              <strong>Crear cliente: {{ clientQuery }}</strong>
              <div class="small">Haz clic para registrar este cliente y seleccionarlo.</div>
            </div>
          </li>
        </ul>
      </div>
      <button type="button" class="button-secondary" @click="$emit('open-client-modal')">Registrar cliente</button>
      <input type="email" placeholder="Email cliente (opcional)" :value="clientEmail" @input="$emit('update:client-email', $event.target.value)" />
      <input type="text" placeholder="Documento" :value="documento" @input="$emit('update:documento', $event.target.value)" />
    </div>
  </div>
</template>

<script>
export default {
  name: 'ClientSection',
  props: {
    clientQuery: String,
    clientEmail: String,
    documento: String,
    clients: {
      type: Array,
      default: () => [],
    },
    clientSearchFocused: Boolean,
    canCreateClient: Boolean,
  },
  methods: {
    onQueryInput(event) {
      this.$emit('update:client-query', event.target.value);
      this.$emit('client-search-input');
    },
    onClientSearchFocus() {
      this.$emit('client-search-focus');
    },
    onClientSearchBlur() {
      this.$emit('client-search-blur');
    },
  },
};
</script>
