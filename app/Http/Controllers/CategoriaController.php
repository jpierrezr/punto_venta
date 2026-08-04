<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\CategoriaRepository;

class CategoriaController extends Controller
{
    public function listarCategorias(Request $request, CategoriaRepository $repository)
    {
        $categorias = $repository->listarCategorias(
            $request->query('sucursal_id')
        );
        return response()->json($categorias);
    }
}
