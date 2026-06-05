<?php

namespace App\Http\Controllers;

use App\Repositories\TipoDocumentoVenta;
use Illuminate\Http\Request;

class TipoDocumentoVentaController extends Controller
{
    public function cargarTipoDocumento(Request $request, TipoDocumentoVenta $repository)
    {
        $tipoDocumentos = $repository->listarTipoDocumento(
            $request->user(),
            $request->query('sucursal_id'),
        );

        return response()->json($tipoDocumentos);
    }
}
