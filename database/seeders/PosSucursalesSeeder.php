<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosSucursalesSeeder extends Seeder
{
    public function run(): void
    {
        $empresas = DB::table('table_empresas')->get();

        foreach ($empresas as $empresa) {
            DB::table('table_sucursales')->insert([
                [
                    'empresa_id' => $empresa->id,
                    'nombre' => $empresa->nombre . ' - Matriz',
                    'direccion' => $empresa->direccion,
                    'telefono' => $empresa->telefono,
                    'ciudad' => $empresa->ciudad,
                    'estado' => 'activo',
                    'activo' => true,
                    'datos_adicionales' => json_encode(['tipo' => 'principal']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
