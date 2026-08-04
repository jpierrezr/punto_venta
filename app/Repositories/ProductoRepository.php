<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProductoRepository
{
    public function listarProductosDesdeFuncion(
        User $user,
        ?string $nombre = null,
        ?string $marca = null,
        ?int $sucursalId = null,
        ?string $categoria = null
    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;


        $filtrarNombre = ($nombre && trim($nombre) !== '') ? trim($nombre) : null;
        $filtrarMarca  = ($marca && trim($marca) !== '') ? trim($marca) : null;

        if ($categoria === null || trim($categoria) === '' || strtolower(trim($categoria)) === 'todos') {
            $filtrarCategoria = null;
        } else {
            $filtrarCategoria = trim($categoria);
        }

        $resultado = DB::selectOne(
            "SELECT * FROM fn_producto_listado_busqueda_avanzada(?, ?, ?, ?)",
            [$idSucursal, $filtrarNombre, $filtrarMarca, $filtrarCategoria]
        );

        if (!$resultado) {
            return [
                'estadoflag' => false,
                'mensaje' => 'Error al conectar con la base de datos.',
                'data' => []
            ];
        }

        return [
            'estadoflag' => (bool) $resultado->estadoflag,
            'mensaje'    => $resultado->mensaje,
            'data'       => json_decode($resultado->detalle, true) ?? []
        ];
    }

    public function listarProductosCategoria(
        User $user,
        ?int $sucursalId = null
    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;

        $resultado = DB::selectOne(
            "SELECT * FROM fn_producto_categoria(?)",
            [$idSucursal]
        );
        if (!$resultado) {
            return [
                'estadoflag' => false,
                'mensaje' => 'Error al conectar con la base de datos.',
                'data' => []
            ];
        }
        return [
            'estadoflag' => (bool) $resultado->estadoflag,
            'mensaje'    => $resultado->mensaje,
            'data'       => json_decode($resultado->detalle, true) ?? []
        ];
    }

    public function listarProductos(
        User $user,
        ?int $sucursalId = null,
        ?int $pagina = null,
        ?int $limite = null,
        ?string $codigo = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?string $categoria = null,
        ?string $marca = null
    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;

        $resultado = DB::selectOne(
            "SELECT * FROM fn_productos_listar(?,?,?,?,?,?,?,?)",
            [
                $idSucursal,
                $pagina,
                $limite,
                $codigo,
                $nombre,
                $descripcion,
                $categoria,
                $marca
            ]
        );
        if (!$resultado) {
            return [
                'estadoflag' => false,
                'mensaje' => 'Error al conectar con la base de datos.',
                'data' => []
            ];
        }
        return [
            'estadoflag' => (bool) $resultado->estadoflag,
            'mensaje'    => $resultado->mensaje . ' - ' . $categoria,
            'data'       => json_decode($resultado->detalle, true) ?? []
        ];
    }
}
