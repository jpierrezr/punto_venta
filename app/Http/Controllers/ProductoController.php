<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepository;
use Illuminate\Http\Request;

class ProductoController extends Controller
{


    public function buscarListado(Request $request, ProductoRepository $repository)
    {
        $productos = $repository->listarProductosDesdeFuncion(
            $request->user(),
            $request->query('nombre'),
            $request->query('marca'),
            $request->query('sucursal_id'),
            $request->query('categoria'),
        );
        return response()->json($productos);
    }

    public function listadoProductoCategoria(Request $request, ProductoRepository $repository)
    {
        $productos = $repository->listarProductosCategoria(
            $request->user(),
            $request->query('sucursal_id')
        );
        return response()->json($productos);
    }

    public function listadoProductos(Request $request, ProductoRepository $repository)
    {
        $productos = $repository->listarProductos(
            $request->user(),
            $request->query('sucursal_id'),
            $request->query('pagina'),
            $request->query('limite'),
            $request->query('codigo'),
            $request->query('nombre'),
            $request->query('descripcion'),
            $request->query('categoria'),
            $request->query('marca')
        );
        return response()->json($productos);
    }
}
