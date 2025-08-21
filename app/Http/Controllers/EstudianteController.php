<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EstudianteController extends Controller
{
    /**
     * Muestra una lista de los estudiantes.
     */
    public function index(): View
    {
        $estudiantes = User::role('estudiante')->get();

        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Muestra el formulario para crear un nuevo estudiante.
     */
    public function create(): View
    {
        return view('estudiantes.create');
    }

    /**
     * Guarda un nuevo estudiante en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'matricula' => ['required', 'string', 'max:50', 'unique:'.User::class], // ✅ Nueva validación
            'celular' => ['required', 'string', 'max:20'], // ✅ Nueva validación
            'direccion' => ['required', 'string', 'max:255'], // ✅ Nueva validación
        ]);

        $estudiante = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'matricula' => $request->matricula,      // ✅ Guardar el nuevo campo
            'celular' => $request->celular,        // ✅ Guardar el nuevo campo
            'direccion' => $request->direccion,      // ✅ Guardar el nuevo campo
        ]);

        // Asigna el rol 'estudiante' al nuevo usuario.
        $estudiante->assignRole('estudiante');

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante creado con éxito.');
    }

    /**
     * Muestra el formulario para editar un estudiante existente.
     */
    public function edit(User $estudiante): View
    {
        return view('estudiantes.edit', compact('estudiante'));
    }

    /**
     * Actualiza un estudiante existente en la base de datos.
     */
    public function update(Request $request, User $estudiante): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$estudiante->id],
            'matricula' => ['required', 'string', 'max:50', 'unique:users,matricula,'.$estudiante->id], // ✅ Nueva validación
            'celular' => ['required', 'string', 'max:20'], // ✅ Nueva validación
            'direccion' => ['required', 'string', 'max:255'], // ✅ Nueva validación
        ]);

        $estudiante->update([
            'name' => $request->name,
            'email' => $request->email,
            'matricula' => $request->matricula, // ✅ Actualizar el nuevo campo
            'celular' => $request->celular,   // ✅ Actualizar el nuevo campo
            'direccion' => $request->direccion, // ✅ Actualizar el nuevo campo
        ]);

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado con éxito.');
    }
    
    /**
     * Actualiza la contraseña de un estudiante existente.
     */
    public function updatePassword(Request $request, User $estudiante): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $estudiante->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('estudiantes.edit', $estudiante)->with('success', 'Contraseña del estudiante actualizada.');
    }

    /**
     * Elimina un estudiante de la base de datos.
     */
    public function destroy(User $estudiante): RedirectResponse
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado con éxito.');
    }
}