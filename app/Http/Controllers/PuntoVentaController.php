<?php

namespace App\Http\Controllers;

use App\Repositories\PuntoVentReporitory;
use Illuminate\Http\Request;

class PuntoVentaController extends Controller
{
    public function cargarTipoDocumento(Request $request, PuntoVentReporitory $repository)
    {
        $puntoVenta = $repository->listarPuntoVentReporitory(
            $request->user(),
            $request->query('sucursal_id'),
        );

        return response()->json($puntoVenta);
    }
    public function obtenerSerieCorrelativo(Request $request, PuntoVentReporitory $repository)
    {
        $puntoVenta = $repository->obtenerSerieCorrelativo(
            $request->user(),
            $request->query('id_puntoventa'),
            $request->query('id_tipodoc'),
            $request->query('sucursal_id'),
        );

        return response()->json($puntoVenta);
    }
    public function guardarVenta(Request $request, PuntoVentReporitory $repository)
    {
        $ventaData = $request->input('venta');
        
        $jsonString = is_array($ventaData) ? json_encode($ventaData) : $ventaData;

        $puntoVenta = $repository->guardarVenta(
            $jsonString
        );

        return response()->json($puntoVenta);
    }
}
