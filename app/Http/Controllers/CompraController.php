<?php

namespace App\Http\Controllers;

use App\Repositories\PosRepository;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    public function index(Request $request, PosRepository $repository)
    {
        $compras = $repository->comprasParaUsuario(
            $request->user(),
            $request->query('sucursal_id')
        );

        return response()->json(['data' => $compras]);
    }

    public function store(Request $request, PosRepository $repository)
    {
        $validated = $request->validate([
            'sucursal_id' => 'required|integer|exists:table_sucursales,id',
            'proveedor_id' => 'nullable|integer|exists:table_proveedores,id',
            'documento' => 'nullable|string|max:120',
            'metodo_pago' => 'nullable|string|max:120',
            'estado_pago' => 'nullable|string|max:100',
            'fecha_compra' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|integer|exists:table_productos,id',
            'items.*.cantidad' => 'required|numeric|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        $compra = $repository->crearCompra($request->user(), $validated);

        return response()->json(['data' => $compra], 201);
    }

    public function proveedores(Request $request, PosRepository $repository)
    {
        $proveedores = $repository->proveedoresParaUsuario(
            $request->user(),
            $request->query('sucursal_id'),
            $request->query('q')
        );

        return response()->json(['data' => $proveedores]);
    }

    public function storeProveedor(Request $request, PosRepository $repository)
    {
        $validated = $request->validate([
            'sucursal_id' => 'required|integer|exists:table_sucursales,id',
            'nombre' => 'required|string|max:255',
            'documento' => 'nullable|string|max:120',
            'telefono' => 'nullable|string|max:80',
            'email' => 'nullable|email|max:120',
            'direccion' => 'nullable|string|max:255',
        ]);

        $proveedor = $repository->crearProveedor($request->user(), $validated);

        return response()->json(['data' => $proveedor], 201);
    }
}
