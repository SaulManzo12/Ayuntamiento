<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles
        $admin = Role::create([
            'nombre'        => 'admin',
            'descripcion' => 'Control total del sistema',
        ]);

        Role::create([
            'nombre'        => 'gestor',
            'descripcion' => 'Gestión de documentos en secciones asignadas',
        ]);

        // Crear usuario administrador inicial
        User::create([
            'username' => 'admin',
            'password' => bcrypt('admin1234'),
            'role_id'  => $admin->id,
            'active'   => true,
        ]);
    }
}