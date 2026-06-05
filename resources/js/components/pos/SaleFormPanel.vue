<template>
  <div class="panel card">
    <h2>Registro de venta</h2>
    <div class="form-grid mt-16">
      <select :value="metodoPago" @change="$emit('update:metodo-pago', $event.target.value)">
        <option value="efectivo">Efectivo</option>
        <option value="tarjeta">Tarjeta</option>
        <option value="transferencia">Transferencia</option>
      </select>
      <select :value="estadoPago" @change="$emit('update:estado-pago', $event.target.value)">
        <option value="pagado">Pagado</option>
        <option value="pendiente">Pendiente</option>
      </select>
      <select :value="tipoVenta" @change="$emit('update:tipo-venta', $event.target.value)">
        <option value="mostrador">Mostrador</option>
        <option value="pedido">Pedido</option>
      </select>
    </div>
    <div class="mt-16">
      <label>
        Fecha de venta
        <input type="date" :value="fechaVenta" @input="$emit('update:fecha-venta', $event.target.value)" />
      </label>
      <label>
        Observaciones
        <textarea :value="observaciones" rows="3" @input="$emit('update:observaciones', $event.target.value)"></textarea>
      </label>
    </div>
    <button type="button" class="button-primary full-width mt-16" @click="$emit('process-sale')">Procesar Pago</button>
  </div>
</template>

<script>
export default {
  name: 'SaleFormPanel',
  props: {
    metodoPago: {
      type: String,
      default: 'efectivo',
    },
    estadoPago: {
      type: String,
      default: 'pagado',
    },
    tipoVenta: {
      type: String,
      default: 'mostrador',
    },
    fechaVenta: {
      type: String,
      default: () => new Date().toISOString().substr(0, 10),
    },
    observaciones: {
      type: String,
      default: '',
    },
  },
};
</script>
