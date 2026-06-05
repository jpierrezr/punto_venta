<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Cast\Object_;

class ClienteRepository
{
    public function cargarCliente(
        User $user,
        ?int $sucursalId = null,
        ?string $filtro = null

    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;
        $filtrar  = ($filtro && trim($filtro) !== '') ? trim($filtro) : null;
        $resultado = DB::selectOne(
            "SELECT * FROM fn_cliente_cargar(?,?)",
            [$idSucursal, trim($filtrar)]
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


    public function registroCliente(User $user, string $datosJson)
    {
        $id = $user['id'];

        $resultado = DB::selectOne(
            "SELECT * FROM fn_cliente_registrar(?,?)",
            [$datosJson, $id]
        );

        if (!$resultado) {
            return [
                'estadoflag' => false,
                'mensaje' => 'Error al conectar con la base de datos.',
                'data' => []
            ];
        }

        $detalleArray = json_decode($resultado->detalle, true) ?? [];

        return [
            'estadoflag' => (bool) $resultado->estadoflag,
            'mensaje'    => $resultado->mensaje,
            'data'       => array_merge([
                'id_cliente' => $detalleArray['id_cliente'] ?? null
            ], $detalleArray)
        ];
    }
}
