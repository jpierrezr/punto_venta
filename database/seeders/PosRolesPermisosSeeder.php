<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosRolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('table_roles_permisos')->insert([
            [
                'nombre' => 'Administrador',
                'slug' => 'administrador',
                'descripcion' => 'Acceso completo al sistema, configuración y reportes.',
                'permisos' => json_encode(['pos' => true, 'reportes' => true, 'usuarios' => true, 'configuracion' => true]),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cajero',
                'slug' => 'cajero',
                'descripcion' => 'Acceso a ventas, cobros y cierre de caja.',
                'permisos' => json_encode(['pos' => true, 'reportes' => false, 'usuarios' => false, 'configuracion' => false]),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Mozo',
                'slug' => 'mozo',
                'descripcion' => 'Acceso a tomar pedidos y ver mesas, especialmente para restaurantes.',
                'permisos' => json_encode(['pos' => true, 'reportes' => false, 'usuarios' => false, 'configuracion' => false]),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
