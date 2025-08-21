<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // Asegúrate de que esta línea esté presente si usas Spatie Roles

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles; // 'HasRoles' añadido aquí

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'celular',            // Campo para celular (usado por pacientes, estudiantes y docentes)
        'direccion',          // Campo para dirección (usado por pacientes, estudiantes y docentes)
        'curp',               // Campo para CURP (usado por pacientes)
        'matricula',          // Campo para matrícula (usado por estudiantes)
        'numero_empleado',    // ¡Nuevo campo para docentes/médicos!
        'cedula_profesional', // ¡Nuevo campo para docentes/médicos!
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}