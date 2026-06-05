import { mapState, mapActions } from "vuex";

export default {
    name: "ProductosView",
    data() {
        return {
            // El estado visual e inputs se quedan aquí en el componente
            showProductForm: false,
            newProduct: {
                sku: '',
                nombre: '',
                descripcion: '',
                categoria: '',
                marca: '',
                unidad_medida: '',
                precio_costo: 0.0,
                precio_venta: 0.0,
                stock: 0,
                stock_minimo: 0,
            },
        };
    },
    computed: {
        // Traemos la lista de productos e indicadores del módulo reactivo de Vuex
        ...mapState("products", ["products", "productsLoading"])
    },
    methods: {
        ...mapActions("products", ["createProduct", "loadProductos"]),
        
        async guardarProducto() {
            try {
                // Enviamos los datos reactivos del formulario local a la acción de Vuex
                await this.createProduct(this.newProduct);
                
                // Limpiamos el formulario local si todo salió bien
                this.resetForm();
                this.showProductForm = false;
                alert('Producto registrado con éxito.');
            } catch (error) {
                alert(error.response?.data?.message || 'Error al registrar producto');
            }
        },
        
        resetForm() {
            this.newProduct = {
                sku: '', nombre: '', descripcion: '', categoria: '', marca: '',
                unidad_medida: '', precio_costo: 0.0, precio_venta: 0.0, stock: 0, stock_minimo: 0
            };
        }
    },
    mounted() {
        this.loadProductos();
    }
};