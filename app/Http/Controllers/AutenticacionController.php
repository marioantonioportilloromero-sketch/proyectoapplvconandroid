<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AutenticacionController extends Controller
{
    public function iniciarSesion(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required',
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || $usuario->contraseña !== $request->contraseña) {
            return response()->json([
                'exito' => false,
                'mensaje' => 'Credenciales inválidas',
            ], 401);
        }

        return response()->json([
            'exito' => true,
            'mensaje' => 'Inicio de sesión exitoso',
            'usuario' => $usuario,
        ]);
    }
}