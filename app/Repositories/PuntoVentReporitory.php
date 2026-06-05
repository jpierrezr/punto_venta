<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PuntoVentReporitory
{
    public function listarPuntoVentReporitory(
        User $user,
        ?int $sucursalId = null,
    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;
        $resultado = DB::selectOne(
            "SELECT * FROM fn_puntoventa_listar(?)",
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

    public function obtenerSerieCorrelativo(
        User $user,
        ?int $id_puntoventa = null,
        ?int $id_tipodoc = null,
        ?int $sucursal_id = null
    ) {
        $idSucursal = $sucursal_id ?? $user->sucursal_id;
        $resultado = DB::selectOne(
            "SELECT * FROM fn_puntoventa_obtener_correlativo(?,?,?)",
            [$id_puntoventa, $id_tipodoc, $idSucursal]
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
}
