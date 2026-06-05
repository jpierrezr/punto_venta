<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosClientesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DB::table('table_empresas')->get() as $empresa) {
            $sucursales = DB::table('table_sucursales')->where('empresa_id', $empresa->id)->pluck('id');

            foreach ($sucursales as $sucursalId) {
                DB::table('table_clientes')->insert([
                    [
                        'empresa_id' => $empresa->id,
                        'sucursal_id' => $sucursalId,
                        'nombre' => 'Cliente Frecuente',
                        'tipo_documento' => 'DNI',
                        'documento' => '12345678',
                        'email' => 'cliente+' . $sucursalId . '@example.com',
                        'telefono' => '+51911122233',
                        'direccion' => 'Av. Cliente 100',
                        'tipo_cliente' => 'regular',
                        'activo' => true,
                        'datos_adicionales' => json_encode(['segmento' => 'frecuente']),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }
    }
}
