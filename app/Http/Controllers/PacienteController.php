<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Obtener solo los usuarios que tienen el rol de 'paciente'
        $pacientes = User::role('paciente')->get();

        return view('pacientes.index', compact('pacientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'celular' => ['required', 'string', 'max:20'], // Nueva regla de validación
            'direccion' => ['required', 'string', 'max:255'], // Nueva regla de validación
            'curp' => ['required', 'string', 'max:18', 'unique:'.User::class], // Nueva regla de validación
        ]);

        $paciente = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'celular' => $request->celular,   // Guardar el campo celular
            'direccion' => $request->direccion, // Guardar el campo direccion
            'curp' => $request->curp,         // Guardar el campo CURP
        ]);

        $paciente->assignRole('paciente');

        return redirect()->route('pacientes.index')->with('success', 'Paciente creado con éxito.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $paciente): View
    {
        return view('pacientes.edit', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $paciente): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$paciente->id],
            'celular' => ['required', 'string', 'max:20'],   // Nueva regla de validación para update
            'direccion' => ['required', 'string', 'max:255'], // Nueva regla de validación para update
            'curp' => ['required', 'string', 'max:18', 'unique:users,curp,'.$paciente->id], // Nueva regla de validación para update
        ]);

        $paciente->update([
            'name' => $request->name,
            'email' => $request->email,
            'celular' => $request->celular,     // Actualizar el campo celular
            'direccion' => $request->direccion,   // Actualizar el campo direccion
            'curp' => $request->curp,           // Actualizar el campo CURP
        ]);

        return redirect()->route('pacientes.index')->with('success', 'Paciente actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $paciente): RedirectResponse
    {
        $paciente->delete();

        return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado con éxito.');
    }

    /**
     * Update the specified patient's password in storage.
     * ✅ ESTE ES EL NUEVO MÉTODO AÑADIDO
     */
    public function updatePassword(Request $request, User $paciente): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $paciente->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Contraseña del paciente actualizada correctamente.');
    }
}