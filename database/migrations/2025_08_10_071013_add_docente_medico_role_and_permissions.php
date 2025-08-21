<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    public function up(): void
    {
        // Creamos el nuevo rol
        $docenteRole = Role::firstOrCreate(['name' => 'docente-medico']);

        // Definimos los permisos que tendrá este rol
        $permissions = [
            // Permisos para Estudiantes
            'create estudiantes',
            'view estudiantes',
            'update estudiantes',
            'delete estudiantes',

            // Permisos para Pacientes
            'create pacientes',
            'view pacientes',
            'update pacientes',
            'delete pacientes',
        ];

        // Asignamos los permisos al rol
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            $docenteRole->givePermissionTo($permission);
        }

        // Aseguramos que super-admin y admin tengan los permisos del docente para gestionar a los docentes.
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $manageDocentesPermissions = ['create docente-medicos', 'view docente-medicos', 'update docente-medicos', 'delete docente-medicos'];
        foreach ($manageDocentesPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            $superAdminRole->givePermissionTo($permission);
            $adminRole->givePermissionTo($permission);
        }
    }

    public function down(): void
    {
        // Eliminamos el rol y sus permisos en caso de revertir la migración
        $role = Role::where('name', 'docente-medico')->first();
        if ($role) {
            $role->revokePermissionTo(Permission::all());
            $role->delete();
        }
        // Eliminamos los permisos de gestión de docentes
        $permissionsToDelete = ['create docente-medicos', 'view docente-medicos', 'update docente-medicos', 'delete docente-medicos'];
        Permission::whereIn('name', $permissionsToDelete)->delete();
    }
};