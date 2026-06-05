<template>
  <div class="panel card">
    <div class="row gap-16">
      <div class="search-wrap">
        <input
          type="search"
          placeholder="Buscar producto por nombre o SKU"
          :value="query"
          @input="onInput"
          @focus="onSearchFocus"
          @blur="onSearchBlur"
          @keyup.enter="searchProducts"
        />
        <ul class="search-dropdown" v-if="searchFocused && products && products.length">
          <li
            v-for="p in products.slice(0, 10)"
            :key="p.id"
            class="list-item"
            @mousedown.prevent="$emit('select-product', p)"
          >
            <div>
              <strong>{{ p.nombre }}</strong>
              <div class="small">SKU: {{ p.sku || '-' }} · {{ p.categoria || 'Sin categoría' }}</div>
            </div>
            <div class="small">{{ Number(p.precio_venta).toFixed(2) }}</div>
          </li>
        </ul>
      </div>
      <button type="button" class="button-primary" @click="searchProducts">Buscar</button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductSearchPanel',
  props: {
    query: String,
    products: Array,
    searchFocused: Boolean,
  },
  methods: {
    onInput(event) {
      this.$emit('update:query', event.target.value);
      this.$emit('search-input');
    },
    onSearchFocus() {
      this.$emit('search-focus');
    },
    onSearchBlur() {
      this.$emit('search-blur');
    },
    searchProducts() {
      this.$emit('search-products');
    },
  },
};
</script>
