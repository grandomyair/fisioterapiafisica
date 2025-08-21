<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Obtener solo los usuarios que tienen el rol de 'admin'
        $administradores = User::role('admin')->get();

        return view('administradores.index', compact('administradores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('administradores.create');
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
            //'numero_empleado' => ['required', 'string', 'max:50', 'unique:'.User::class], // ✅ Nueva regla de validación
            'celular' => ['required', 'string', 'max:20'], // ✅ Nueva regla de validación
            'direccion' => ['required', 'string', 'max:255'], // ✅ Nueva regla de validación
        ]);

        $administrador = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            //'numero_empleado' => $request->numero_empleado, // ✅ Guardar el nuevo campo
            'celular' => $request->celular,               // ✅ Guardar el nuevo campo
            'direccion' => $request->direccion,           // ✅ Guardar el nuevo campo
        ]);

        $administrador->assignRole('admin'); // Asegúrate de que este es el rol correcto para tus administradores

        return redirect()->route('administradores.index')->with('success', 'Administrador creado con éxito.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $administradore): View
    {
        return view('administradores.edit', compact('administradore'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $administradore): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$administradore->id],
            'numero_empleado' => ['required', 'string', 'max:50', 'unique:users,numero_empleado,'.$administradore->id], // ✅ Nueva regla de validación
            'celular' => ['required', 'string', 'max:20'], // ✅ Nueva regla de validación
            'direccion' => ['required', 'string', 'max:255'], // ✅ Nueva regla de validación
        ]);

        $administradore->update([
            'name' => $request->name,
            'email' => $request->email,
            'numero_empleado' => $request->numero_empleado, // ✅ Actualizar el nuevo campo
            'celular' => $request->celular,               // ✅ Actualizar el nuevo campo
            'direccion' => $request->direccion,           // ✅ Actualizar el nuevo campo
        ]);

        return redirect()->route('administradores.index')->with('success', 'Administrador actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $administradore): RedirectResponse
    {
        $administradore->delete();

        return redirect()->route('administradores.index')->with('success', 'Administrador eliminado con éxito.');
    }

    /**
     * Update the specified administrator's password in storage.
     */
    public function updatePassword(Request $request, User $administradore): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $administradore->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Contraseña actualizada correctamente.');
    }
}