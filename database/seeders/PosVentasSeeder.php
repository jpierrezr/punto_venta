<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PosVentasSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = DB::table('table_usuarios')->get();

        foreach ($usuarios as $usuario) {
            $sucursalId = $usuario->sucursal_id;
            $cliente = DB::table('table_clientes')->where('empresa_id', $usuario->empresa_id)->where('sucursal_id', $sucursalId)->first();
            $productos = DB::table('table_productos')->where('empresa_id', $usuario->empresa_id)->where('sucursal_id', $sucursalId)->limit(2)->get();

            if ($cliente && $productos->count() > 0) {
                $subtotal = 0;
                $impuesto = 0;
                $descuento = 0;

                $ventaId = DB::table('table_ventas')->insertGetId([
                    'empresa_id' => $usuario->empresa_id,
                    'sucursal_id' => $sucursalId,
                    'usuario_id' => $usuario->id,
                    'cliente_id' => $cliente->id,
                    'documento' => 'F-' . now()->format('Ymd') . '-' . $usuario->id,
                    'subtotal' => 0,
                    'impuesto' => 0,
                    'descuento' => 0,
                    'total' => 0,
                    'metodo_pago' => 'efectivo',
                    'estado_pago' => 'pagado',
                    'tipo_venta' => 'mostrador',
                    'fecha_venta' => now(),
                    'observaciones' => 'Venta de prueba para el POS multi-sucursal.',
                    'informacion_adicional' => json_encode(['canal' => 'POS']),
                    'created_by' => $usuario->id,
                    'updated_by' => $usuario->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($productos as $producto) {
                    $cantidad = 1;
                    $lineSubtotal = $producto->precio_venta * $cantidad;
                    $lineImpuesto = round($lineSubtotal * 0.18, 2);

                    DB::table('table_venta_detalles')->insert([
                        'venta_id' => $ventaId,
                        'sucursal_id' => $sucursalId, // 🌟 ¡SOLUCIONADO! Inyectamos el ID de la sucursal obligatorio
                        'producto_id' => $producto->id,
                        'nombre_producto' => $producto->nombre,
                        'sku' => $producto->sku,
                        'cantidad' => $cantidad,
                        'precio_unitario' => $producto->precio_venta,
                        'subtotal' => $lineSubtotal,
                        'impuesto' => $lineImpuesto,
                        'descuento' => 0,
                        'lote' => $producto->lote,
                        'fecha_vencimiento' => $producto->fecha_vencimiento,
                        'meta' => json_encode(['atendido_por' => $usuario->nombre]),
                        'created_by' => $usuario->id,
                        'updated_by' => $usuario->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $subtotal += $lineSubtotal;
                    $impuesto += $lineImpuesto;
                }

                // 🌟 Optimizado el WHERE agregando sucursal_id para que Postgres no se confunda en tablas particionadas
                DB::table('table_ventas')
                    ->where('id', $ventaId)
                    ->where('sucursal_id', $sucursalId) 
                    ->update([
                        'subtotal' => $subtotal,
                        'impuesto' => $impuesto,
                        'descuento' => $descuento,
                        'total' => $subtotal + $impuesto - $descuento,
                    ]);
            }
        }
    }
}