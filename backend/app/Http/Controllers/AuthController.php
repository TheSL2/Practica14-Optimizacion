<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AuthController extends Controller
{
    public function register(Request $request) {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ], 201);
    }

    #[\OpenApi\Attributes\Post(
        path: "/v1/login",
        summary: "Iniciar sesión de usuario",
        description: "Devuelve el token Bearer de Sanctum si las credenciales son correctas.",
        operationId: "authLogin",
        tags: ["Autenticación"]
    )]
    #[\OpenApi\Attributes\RequestBody(
        required: true,
        content: new \OpenApi\Attributes\JsonContent(
            required: ["email", "password"],
            properties: [
                new \OpenApi\Attributes\Property(property: "email", type: "string", format: "email", example: "admin@test.com"),
                new \OpenApi\Attributes\Property(property: "password", type: "string", format: "password", example: "12345678")
            ]
        )
    )]
    #[\OpenApi\Attributes\Response(
        response: 200,
        description: "Login correcto",
        content: new \OpenApi\Attributes\JsonContent(
            properties: [
                new \OpenApi\Attributes\Property(property: "token", type: "string", example: "1|Sub90aDskJ..."),
                new \OpenApi\Attributes\Property(property: "user", type: "object")
            ]
        )
    )]
    #[\OpenApi\Attributes\Response(
        response: 401,
        description: "Credenciales incorrectas"
    )]
    
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ], 200);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente y token eliminado'
        ], 200);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'rol'   => $user->rol,
            'permisos' => [
                'crear'    => \Illuminate\Support\Facades\Gate::forUser($user)->allows('crear-producto'),
                'editar'   => \Illuminate\Support\Facades\Gate::forUser($user)->allows('editar-producto'),
                'eliminar' => \Illuminate\Support\Facades\Gate::forUser($user)->allows('eliminar-producto'),
            ]
        ]);
    }
}
