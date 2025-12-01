<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\MensajeController;

Route::post('/iniciar-sesion', [AutenticacionController::class, 'iniciarSesion']);
Route::get('/mensajes', [MensajeController::class, 'obtenerTodos']);
Route::post('/mensajes', [MensajeController::class, 'enviarMensaje']);