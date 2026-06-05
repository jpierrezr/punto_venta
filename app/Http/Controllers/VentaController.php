<?php

namespace App\Http\Controllers;

use App\Repositories\PosRepository;
use App\Repositories\ProformaRepository;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    // setProforma
    public function setProforma(Request $request, PosRepository $repository)
    {
        $response = $repository->setProforma(
            $request->user(),
            $request->input('sucursal'),
            $request->input('usuario'),
            $request->input('id_cliente'),
            $request->input('lstProductos'),
        );

        return response()->json($response);
    }
}
