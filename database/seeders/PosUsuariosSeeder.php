<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PosUsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $roles = DB::table('table_roles_permisos')->pluck('id', 'slug');

        foreach (DB::table('table_empresas')->get() as $empresa) {
            $sucursales = DB::table('table_sucursales')->where('empresa_id', $empresa->id)->pluck('id');
            $sucursalId = $sucursales->first();

            $existingEmails = DB::table('table_usuarios')
                ->where('empresa_id', $empresa->id)
                ->whereIn('email', [
                    'admin+' . $empresa->id . '@example.com',
                    'cajero+' . $empresa->id . '@example.com',
                ])
                ->pluck('email')
                ->all();

            $usuarios = [];

            if (!in_array('admin+' . $empresa->id . '@example.com', $existingEmails, true)) {
                $usuarios[] = [
                    'id' => Str::uuid(),
                    'empresa_id' => $empresa->id,
                    'sucursal_id' => $sucursalId,
                    'rol_id' => $roles->get('administrador'),
                    'nombre' => $empresa->nombre . ' Admin',
                    'email' => 'admin+' . $empresa->id . '@example.com',
                    'telefono' => '+5190000000',
                    'password' => Hash::make('Password123!'),
                    'cargo' => 'Administrador',
                    'activo' => true,
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!in_array('cajero+' . $empresa->id . '@example.com', $existingEmails, true)) {
                $usuarios[] = [
                    'id' => Str::uuid(),
                    'empresa_id' => $empresa->id,
                    'sucursal_id' => $sucursalId,
                    'rol_id' => $roles->get('cajero'),
                    'nombre' => $empresa->nombre . ' Cajero',
                    'email' => 'cajero+' . $empresa->id . '@example.com',
                    'telefono' => '+5190000001',
                    'password' => Hash::make('Password123!'),
                    'cargo' => 'Cajero',
                    'activo' => true,
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($usuarios)) {
                DB::table('table_usuarios')->insert($usuarios);
            }

            if (!DB::table('table_clientes')
                ->where('empresa_id', $empresa->id)
                ->where('nombre', 'CLIENTE VARIOS')
                ->exists()) {
                DB::table('table_clientes')->insert([
                    'empresa_id' => $empresa->id,
                    'sucursal_id' => $sucursalId,
                    'nombre' => 'CLIENTE VARIOS',
                    'tipo_documento' => 'N/A',
                    'documento' => '00000000',
                    'email' => null,
                    'telefono' => null,
                    'direccion' => null,
                    'tipo_cliente' => 'General',
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
