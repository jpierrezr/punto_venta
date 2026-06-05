<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Repositories\PosRepository;
use App\Repositories\ClienteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ClienteController extends Controller
{
    public function cargarCliente(Request $request, ClienteRepository $repository)
    {
        $clientes = $repository->cargarCliente(
            $request->user(),
            $request->query('sucursal_id'),
            $request->query('filtro'),
        );

        return response()->json([$clientes]);
    }

    // Cambia tu función por esta:
    public function consultarDniRuc($numero)
    {
        $token = env('TOKEN_APP_DNI_RUC');


        $endpoint = strlen($numero) === 8 ? 'dni' : 'ruc';


        $response = Http::get("https://peruapi.com/api/{$endpoint}/{$numero}", [
            'api_token' => $token
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'data' => null,
                'mensaje' => 'Error al consultar el proveedor oficial'
            ], 400);
        }


        return response()->json([
            'success' => true,
            'data' => $response->json()
        ]);
    }


    public function RegistrarCliente(Request $request, ClienteRepository $repository)
    {
        // 1. Validamos usando la estructura exacta de tu objeto "datos"
        $validated = $request->validate([
            'datos.dniruc'          => ['required', 'string'],
            'datos.nombrecompleto'  => ['required', 'string', 'max:255'],
            'datos.direccion'       => ['nullable', 'string'],
            'datos.telefono'        => ['nullable', 'string'],
            'datos.email'           => ['nullable', 'email'],
            'datos.sucursal_id'     => ['required', 'integer'],
        ]);

        // 2. Extraemos solo el contenido interno de 'datos' para enviarlo a la BD
        // Así a tu función fn_cliente_registrar le llega el JSON limpio sin el envoltorio
        $cleanData = $validated['datos'];
        $datosJson = json_encode($cleanData);

        // 3. Enviamos al repositorio (Asegúrate de tener los dos "?" en tu SQL como vimos antes)
        $resultado = $repository->registroCliente($request->user(), $datosJson);

        // 4. Respuesta al Frontend
        if (!$resultado['estadoflag']) {
            return response()->json([
                'estadoflag' => false,
                'mensaje'    => $resultado['mensaje'] ?? 'No se pudo registrar al cliente.',
                'data'       => []
            ], 422);
        }

        return response()->json([
            'estadoflag' => true,
            'mensaje'    => $resultado['mensaje'],
            'data'       => $resultado['data']
        ], 201);
    }
}
