<?php

namespace App\Http\Controllers;

use App\Repositories\PosRepository;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function ventasPorSucursal(Request $request, PosRepository $repository)
    {
        $reportes = $repository->reporteVentas($request->user(), $request->query('sucursal_id'));

        return response()->json(['data' => $reportes]);
    }

    public function productosMasVendidos(Request $request, PosRepository $repository)
    {
        $reportes = $repository->topProductosVendidos($request->user(), $request->query('sucursal_id'), 10);

        return response()->json(['data' => $reportes]);
    }

    public function comprasPorSucursal(Request $request, PosRepository $repository)
    {
        $reportes = $repository->reporteCompras($request->user(), $request->query('sucursal_id'));

        return response()->json(['data' => $reportes]);
    }

    public function inventario(Request $request, PosRepository $repository)
    {
        $reportes = $repository->reporteInventario($request->user(), $request->query('sucursal_id'));

        return response()->json(['data' => $reportes]);
    }

    public function cierreCaja(Request $request, PosRepository $repository)
    {
        $request->validate([
            'sucursal_id' => ['nullable', 'integer', 'exists:table_sucursales,id'],
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date'],
        ]);

        $ventas = $repository->ventasParaUsuario($request->user(), $request->input('sucursal_id'));
        $desde = $request->input('desde') ? now()->parse($request->input('desde'))->startOfDay() : null;
        $hasta = $request->input('hasta') ? now()->parse($request->input('hasta'))->endOfDay() : null;

        $cierre = $ventas->filter(function ($venta) use ($desde, $hasta) {
            $fecha = $venta->fecha_venta;
            if ($desde && $fecha < $desde) {
                return false;
            }
            if ($hasta && $fecha > $hasta) {
                return false;
            }
            return true;
        });

        return response()->json([
            'data' => [
                'ventas' => $cierre,
                'total_ventas' => $cierre->count(),
                'monto_total' => $cierre->sum('total'),
                'monto_impuesto' => $cierre->sum('impuesto'),
                'monto_descuento' => $cierre->sum('descuento'),
            ],
        ]);
    }
}
