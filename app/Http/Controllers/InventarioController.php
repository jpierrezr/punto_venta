<?php

namespace App\Http\Controllers;

use App\Repositories\PosRepository;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request, PosRepository $repository)
    {
        $inventario = $repository->inventarioParaUsuario(
            $request->user(),
            $request->query('sucursal_id')
        );

        return response()->json(['data' => $inventario]);
    }
}
