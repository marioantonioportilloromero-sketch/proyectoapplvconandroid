<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

class MensajeController extends Controller
{
    public function obtenerTodos()
    {
        $mensajes = Mensaje::with('usuario')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'exito' => true,
            'mensajes' => $mensajes,
        ]);
    }

    public function enviarMensaje(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'contenido' => 'required|string',
        ]);

        $mensaje = Mensaje::create([
            'usuario_id' => $request->usuario_id,
            'contenido' => $request->contenido,
        ]);

        return response()->json([
            'exito' => true,
            'mensaje' => 'Mensaje enviado correctamente',
            'datos' => $mensaje->load('usuario'),
        ], 201);
    }
}