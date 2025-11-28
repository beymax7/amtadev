<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use App\Models\Usuario_Rol;
use App\Models\Roles;
use Illuminate\Support\Facades\Hash;

class UsuarioRolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a base usuario (personal data record)
        $usuario = Usuario::create([
            'nombre' => 'Administrador',
            'ap_paterno' => 'Sistema',
            'ap_materno' => '',
            'ci' => null,
            'complemento' => null,
            'emitido' => null,
            'nacimiento' => null,
            'celular' => null,
            'genero' => null,
            'procedencia' => null,
            'profesion' => null,
            'estado' => true,
            'registro' => now(),
        ]);

        // Ensure ADMINISTRADOR role exists
        $role = Roles::firstWhere('nombre', 'ADMINISTRADOR');

        if (! $role) {
            $role = Roles::create([
                'nombre' => 'ADMINISTRADOR',
                'descripcion' => 'ADMINISTRADOR',
                'estado' => true,
                'registro' => now(),
            ]);
        }

        // Create the authenticatable record used by the app
        Usuario_Rol::updateOrCreate(
            ['usuario' => 'admin'],
            [
                'password' => Hash::make('admin'),
                'cargo' => 'ADMINISTRADOR',
                'registro' => now(),
                'estado' => true,
                'usuarios_id' => $usuario->id,
                'roles_id' => $role->id,
            ]
        );
    }
}
