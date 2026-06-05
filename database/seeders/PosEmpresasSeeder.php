<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosEmpresasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('table_empresas')->insert([
            [
                'nombre' => 'Restaurante La Mesa',
                'rubro' => 'restaurante',
                'razon_social' => 'La Mesa S.A.',
                'tipo_documento' => 'RUC',
                'documento' => '20123456789',
                'email' => 'contacto@lamesa.com',
                'telefono' => '+511234567',
                'direccion' => 'Av. Principal 123, Lima',
                'ciudad' => 'Lima',
                'website' => 'https://lamesa.example.com',
                'activo' => true,
                'configuracion' => json_encode(['moneda' => 'PEN', 'modo_pos' => 'restaurante']),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
