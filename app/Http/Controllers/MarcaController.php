<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\MarcaRepository;

class MarcaController extends Controller
{
   public function listarMarcas(Request $request, MarcaRepository $repository)
    {
        $marcas = $repository->listarMarcas(
            $request->query('sucursal_id')
        );

        return response()->json($marcas);
    }
}
