import salesService from '../../services/salesService';

export default {
  namespaced: true,
  state: {
    products: [],
    clients: [],
    cart: [],
  },
  getters: {
    cartSubtotal(state) {
      return state.cart.reduce((sum, item) => sum + item.precio_unitario * item.cantidad, 0);
    },
    cartTax(state) {
      return state.cart.reduce((sum, item) => sum + ((item.impuesto || 0) / 100) * item.precio_unitario * item.cantidad, 0);
    },
    cartTotal(state, getters) {
      return getters.cartSubtotal + getters.cartTax;
    },
  },
  mutations: {
    setProducts(state, products) {
      state.products = products;
    },
    setClients(state, clients) {
      state.clients = clients;
    },
    setCart(state, cart) {
      state.cart = cart;
    },
    addCartItem(state, item) {
      state.cart.push(item);
    },
    removeCartItem(state, index) {
      state.cart.splice(index, 1);
    },
    clearCart(state) {
      state.cart = [];
    },
  },
  actions: {
    async loadProductos({ commit }, { selectedBranch, user, query } = {}) {
      const sucursalId = selectedBranch?.id || user?.sucursal_id;
      const products = await salesService.fetchProductos({ sucursalId, q: query });
      commit('setProducts', products);
      return products;
    },
    async loadClientes({ commit }, { selectedBranch, query } = {}) {
      const sucursalId = selectedBranch?.id;
      const clients = await salesService.fetchClientes({ sucursalId, q: query });
      commit('setClients', clients);
      return clients;
    },
    async createClient({ commit, state }, { name, email, sucursalId }) {
      const payload = {
        nombre: name,
        email: email || undefined,
        sucursal_id: sucursalId,
      };
      const cliente = await salesService.createCliente(payload);
      if (cliente && cliente.id) {
        commit('setClients', [cliente, ...state.clients]);
      }
      return cliente;
    },
    addToCart({ commit, state }, product) {
      const cart = [...state.cart];
      const item = cart.find((i) => i.producto_id === product.id);
      if (item) {
        item.cantidad += 1;
      } else {
        cart.push({
          producto_id: product.id,
          nombre_producto: product.nombre,
          sku: product.sku,
          cantidad: 1,
          precio_unitario: Number(product.precio_venta),
          impuesto: Number(product.impuesto) || 0,
          descuento: 0,
        });
      }
      commit('setCart', cart);
    },
    removeFromCart({ commit, state }, index) {
      const cart = [...state.cart];
      cart.splice(index, 1);
      commit('setCart', cart);
    },
    async createSale({ commit, state }, {
      sucursalId,
      clienteId,
      clienteNombre,
      clienteEmail,
      documento,
      metodoPago,
      estadoPago,
      tipoVenta,
      fechaVenta,
      observaciones,
    }) {
      if (state.cart.length === 0) {
        throw new Error('El carrito está vacío.');
      }

      const payload = {
        sucursal_id: sucursalId,
        cliente_id: clienteId,
        cliente_nombre: clienteId ? undefined : clienteNombre,
        cliente_email: clienteId ? undefined : clienteEmail || undefined,
        documento: documento || undefined,
        metodo_pago: metodoPago,
        estado_pago: estadoPago,
        tipo_venta: tipoVenta,
        fecha_venta: fechaVenta,
        observaciones: observaciones,
        items: state.cart.map((item) => ({
          producto_id: item.producto_id,
          nombre_producto: item.nombre_producto,
          sku: item.sku,
          cantidad: item.cantidad,
          precio_unitario: item.precio_unitario,
          impuesto: item.impuesto,
          descuento: item.descuento,
        })),
      };

      const saleData = await salesService.createVenta(payload);
      commit('clearCart');
      return saleData;
    },
  },
};
