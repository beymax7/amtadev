<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Roles;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'ADMINISTRADOR',
            'RESPONSABLE',
            'PRESTADOR',
        ];

        foreach ($roles as $nombre) {
            Roles::updateOrCreate(
                ['nombre' => $nombre],
                ['descripcion' => $nombre, 'estado' => true, 'registro' => now()]
            );
        }
    }
}
