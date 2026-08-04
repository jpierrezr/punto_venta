<?php 
namespace App\Repositories;
use Illuminate\Support\Facades\DB;

class MarcaRepository
{
    public function listarMarcas(
        ?int $sucursalId = null
    ) {
        $resultado = DB::selectOne(
            "SELECT * FROM fn_marca_listar(?)",
            [$sucursalId]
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