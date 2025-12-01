<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table = 'usuarios';
    
    protected $fillable = [
        'nombre',
        'correo',
        'contraseña',
    ];


    
    

    public function mensajes(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'usuario_id');
    }
}