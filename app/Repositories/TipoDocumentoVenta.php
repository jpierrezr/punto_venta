<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class TipoDocumentoVenta
{
    public function listarTipoDocumento(
        User $user,
        ?int $sucursalId = null,
    ) {
        $idSucursal = $sucursalId ?? $user->sucursal_id;
        $resultado = DB::selectOne(
            "SELECT * FROM fn_tipodocumentoventa_cargar(?)",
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
}
