const state = {};

const mutations = {};

const actions = {
    async cargarImgProducto({ commit }, file) {
        try {
            // 1. Obtener la sucursal de localStorage y parsearla
            const sucursalData = localStorage.getItem("sucursal");
            let folderName = "uploads"; // Valor por defecto si no existe

            if (sucursalData) {
                const sucursal = JSON.parse(sucursalData);

                if (sucursal && sucursal.nombre) {
                    // 2. Sanitizar el nombre: quitar tildes, símbolos y reemplazar espacios por guiones bajos
                    folderName = sucursal.nombre
                        .normalize("NFD") // Descompone caracteres con acentos (ej: "Mesa" + "´")
                        .replace(/[\u0300-\u036f]/g, "") // Elimina los diacríticos (tildes)
                        .toLowerCase() // Convierte a minúsculas
                        .replace(/[^a-z0-9\s-]/g, "") // Remueve símbolos especiales
                        .trim() // Remueve espacios sobrantes a los lados
                        .replace(/\s+/g, "_"); // Reemplaza espacios internos por "_"
                }
            }

            // Resultado estimado para "Restaurante La Mesa - Matriz":
            // folderName => "restaurante_la_mesa_matriz"

            // 3. Preparar el multipart/form-data
            const formData = new FormData();
            formData.append("image", file);
            formData.append("folder", folderName);

            // 4. Petición al backend (Ajusta la URL del endpoint según tu api/axios)
            // Ejemplo usando axios global o importado:
            const response = await axios.post("/api/upload-image", formData, {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
            });

            // 5. Retornar la ruta del backend o el objeto completo
            return response.data;
        } catch (error) {
            console.error("Error al subir la imagen del producto:", error);
            throw error;
        }
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
