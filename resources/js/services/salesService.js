const api = window.axios;

export default {
  async fetchProductos({ sucursalId, q } = {}) {
    const params = {};
    if (sucursalId) {
      params.sucursal_id = sucursalId;
    }
    if (q) {
      params.q = q;
    }
    const response = await api.get('/api/productos', { params });
    return response.data.data || [];
  },

  async fetchClientes({ sucursalId, q } = {}) {
    const params = {};
    if (sucursalId) {
      params.sucursal_id = sucursalId;
    }
    if (q) {
      params.q = q;
    }
    const response = await api.get('/api/clientes', { params });
    return response.data.data || [];
  },

  async createCliente(payload) {
    const response = await api.post('/api/clientes', payload);
    return response.data.data || response.data;
  },

  async createVenta(payload) {
    const response = await api.post('/api/ventas', payload);
    return response.data.data || response.data;
  },
};
