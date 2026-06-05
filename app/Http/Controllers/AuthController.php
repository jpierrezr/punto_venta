<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\PosRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request, PosRepository $repository)
    {
        $data = $request->only(['email', 'password']);

        $validator = Validator::make($data, [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $data['email'])->where('activo', true)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas', 'estadoflag' => false], 200);
        }

        $token = $user->createToken('pos-api-token')->plainTextToken;

        return response()->json([
            'estadoflag' => true,
            'token' => $token,
            'user' => $user->load(['empresa', 'sucursal', 'rol']),
            'sucursales' => $repository->sucursalesParaUsuario($user),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->load(['empresa', 'sucursal', 'rol']));
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }

    public function switchSucursal(Request $request, PosRepository $repository)
    {
        $request->validate([
            'sucursal_id' => ['required', 'integer', 'exists:table_sucursales,id'],
        ]);

        // 1. Obtenemos el array de respuesta del repositorio
        $respuesta = $repository->sucursalesParaUsuario($request->user());

        // 2. Validamos si la función de la base de datos reportó un error
        if (!$respuesta['estadoflag']) {
            return response()->json(['message' => $respuesta['mensaje']], 400);
        }

        // 3. Convertimos el contenido de 'data' en una colección para poder buscar dentro
        $sucursal = collect($respuesta['data'])
            ->where('id', $request->input('sucursal_id'))
            ->first();

        // 4. Si el id de la sucursal no estaba en la lista permitida para ese usuario
        if (!$sucursal) {
            return response()->json(['message' => 'Sucursal no válida para este usuario'], 403);
        }

        return response()->json(['sucursal' => $sucursal]);
    }
}
