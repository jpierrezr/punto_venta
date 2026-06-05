<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // --- POS MULTI-TENANT / MULTI-SUCURSAL ---
            PosEmpresasSeeder::class,
            PosSucursalesSeeder::class,
            PosRolesPermisosSeeder::class,
            PosUsuariosSeeder::class,
            PosProductosSeeder::class,
            PosClientesSeeder::class,
            PosVentasSeeder::class,
        ]);
    }
}
