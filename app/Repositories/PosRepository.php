<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PosRepository
{
    public function setProforma(
        User $user,
        array $sucursal,
        array $usuario,
        ?int $id_cliente,
        array $lstProductos
    ) {
        // Convertimos el array de productos a JSON string para Postgres
        $productosJson = json_encode($lstProductos);
        $id_user = $usuario['id'] ?? $user->id;

        try {
            // Forzamos a PostgreSQL a mapear la función correcta usando CASTs explícitos en los parámetros (?::tipo)
            $resultado = DB::selectOne(
                "SELECT * FROM public.fn_proforma_guardar(?::bigint, ?::bigint, ?::uuid, ?::jsonb)",
                [
                    (int) $sucursal['id'],
                    $id_cliente ? (int) $id_cliente : null,
                    $id_user,
                    $productosJson
                ]
            );

            if (!$resultado) {
                return [
                    'estadoflag'  => false,
                    'mensaje'     => 'No se obtuvo respuesta de la base de datos.',
                    'tipomensaje' => 'error',
                    'data'        => []
                ];
            }

            return [
                'estadoflag'  => (bool) $resultado->estadoflag,
                'mensaje'     => $resultado->mensaje,
                'tipomensaje' => $resultado->tipomensaje,
                'data'        => json_decode($resultado->data, true) ?? []
            ];
        } catch (\Exception $e) {
            return [
                'estadoflag'  => false,
                'mensaje'     => 'Excepción en el servidor: ' . $e->getMessage(),
                'tipomensaje' => 'error',
                'data'        => []
            ];
        }
    }

    public function sucursalesParaUsuario(User $user)
    {
        try {
            // Forzamos a PostgreSQL a mapear la función correcta usando CASTs explícitos en los parámetros (?::tipo)
            $resultado = DB::selectOne(
                "SELECT * FROM public.fn_sucursal_cargar(?)",
                [
                    $user->id
                ]
            );

            if (!$resultado) {
                return [
                    'estadoflag'  => false,
                    'mensaje'     => 'No se obtuvo respuesta de la base de datos.',
                    'tipomensaje' => 'error',
                    'data'        => []
                ];
            }

            return [
                'estadoflag'  => (bool) $resultado->estadoflag,
                'mensaje'     => $resultado->mensaje,
                'tipomensaje' => $resultado->tipomensaje,
                'data'        => json_decode($resultado->data, true) ?? []
            ];
        } catch (\Exception $e) {
            return [
                'estadoflag'  => false,
                'mensaje'     => 'Excepción en el servidor: ' . $e->getMessage(),
                'tipomensaje' => 'error',
                'data'        => []
            ];
        }
    }
}
