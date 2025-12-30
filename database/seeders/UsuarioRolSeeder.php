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
        // Ensure base usuario (personal data record) exists
        $usuario = Usuario::firstOrCreate(
            ['nombre' => 'Administrador', 'ap_paterno' => 'Sistema'],
            [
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
            ]
        );

        // Admin credentials configurable via .env (defaults provided)
        $adminUsuario = env('INITIAL_ADMIN_USER', 'admin');
        $adminPass = env('INITIAL_ADMIN_PASSWORD', 'admin');
        $adminCargo = env('INITIAL_ADMIN_CARGO', 'ADMINISTRADOR');

        // Ensure ADMINISTRADOR role exists (RolesSeeder should run first, but safeguard here)
        $role = Roles::firstWhere('nombre', 'ADMINISTRADOR');
        if (! $role) {
            $role = Roles::create([
                'nombre' => 'ADMINISTRADOR',
                'descripcion' => 'ADMINISTRADOR',
                'estado' => true,
                'registro' => now(),
            ]);
        }

        // Create or update the authenticatable record used by the app (idempotent)
        Usuario_Rol::updateOrCreate(
            ['usuario' => $adminUsuario],
            [
                'password' => Hash::make($adminPass),
                'cargo' => $adminCargo,
                'registro' => now(),
                'estado' => true,
                'usuarios_id' => $usuario->id,
                'roles_id' => $role->id,
            ]
        );
    }
}
