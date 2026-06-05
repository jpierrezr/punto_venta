<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\PosProducto;
use App\Models\Venta;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $sucursales = $user->empresa->sucursales()->where('activo', true)->orderBy('nombre')->get();
        $sucursalId = $request->query('sucursal_id') ?? $user->sucursal_id;

        $data = [
            'empresa' => $user->empresa,
            'sucursal' => $sucursales->firstWhere('id', $sucursalId) ?? $user->sucursal,
            'sucursales' => $sucursales,
            'total_sucursales' => $sucursales->count(),
            'total_productos' => PosProducto::where('empresa_id', $user->empresa_id)->where('sucursal_id', $sucursalId)->count(),
            'total_clientes' => Cliente::where('empresa_id', $user->empresa_id)->where('sucursal_id', $sucursalId)->count(),
            'ventas_recientes' => Venta::where('empresa_id', $user->empresa_id)
                ->where('sucursal_id', $sucursalId)
                ->orderByDesc('fecha_venta')
                ->take(5)
                ->get(),
        ];

        return response()->json(['data' => $data]);
    }
}
