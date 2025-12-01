<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Igalvan',
            'correo' => 'igalvan@utt.edu.mx',
            'contraseña' => 'password',
        ]);

        Usuario::create([
            'nombre' => 'Mario',
            'correo' => 'mario@utt.edu.mx',
            'contraseña' => '1234',
        ]);

        Usuario::create([
            'nombre' => 'Ernesto',
            'correo' => 'ernesto@utt.edu.mx',
            'contraseña' => '9876',
        ]);
    }
}