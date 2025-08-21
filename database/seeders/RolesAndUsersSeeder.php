<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear roles si no existen
        $roles = ['super-admin', 'admin', 'paciente', 'estudiante', 'docente-medico'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'celular' => '1234567890',
                'direccion' => 'Calle Falsa 123',
                'curp' => 'ABCDEFGH123456789',
                'matricula' => '0001'
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Paciente
        $paciente = User::firstOrCreate(
            ['email' => 'juan@example.com'],
            [
                'name' => 'Juan Pérez',
                'password' => Hash::make('paciente123'),
                'celular' => '1112223333',
                'direccion' => 'Calle Paciente 456',
                'curp' => 'PACIENTE123456789',
                'matricula' => 'P0001'
            ]
        );
        $paciente->assignRole('paciente');

        // Estudiante
        $estudiante = User::firstOrCreate(
            ['email' => 'ana@example.com'],
            [
                'name' => 'Ana Gómez',
                'password' => Hash::make('estudiante123'),
                'celular' => '2223334444',
                'direccion' => 'Calle Estudiante 789',
                'curp' => 'ESTUDIANTE123456',
                'matricula' => 'E0001'
            ]
        );
        $estudiante->assignRole('estudiante');

        // Docente Médico
        $docente = User::firstOrCreate(
            ['email' => 'luis@example.com'],
            [
                'name' => 'Dr. Luis Martínez',
                'password' => Hash::make('docente123'),
                'celular' => '3334445555',
                'direccion' => 'Calle Docente 101',
                'curp' => 'DOCENTE123456789',
                'matricula' => 'D0001'
            ]
        );
        $docente->assignRole('docente-medico');
    }
}
