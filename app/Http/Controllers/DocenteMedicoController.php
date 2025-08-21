<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DocenteMedicoController extends Controller
{
    public function index(): View
    {
        $docentes = User::role('docente-medico')->get();

        return view('docente-medicos.index', compact('docentes'));
    }

    public function create(): View
    {
        return view('docente-medicos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $docente = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $docente->assignRole('docente-medico');

        return redirect()->route('docente-medicos.index')->with('success', 'Docente médico creado con éxito.');
    }

    public function edit(User $docente_medico): View
    {
        return view('docente-medicos.edit', compact('docente_medico'));
    }

    public function update(Request $request, User $docente_medico): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $docente_medico->id],
        ]);

        $docente_medico->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('docente-medicos.index')->with('success', 'Docente médico actualizado con éxito.');
    }

    public function updatePassword(Request $request, User $docente_medico): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $docente_medico->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('docente-medicos.edit', $docente_medico)->with('success', 'Contraseña del docente actualizada.');
    }

    public function destroy(User $docente_medico): RedirectResponse
    {
        $docente_medico->delete();

        return redirect()->route('docente-medicos.index')->with('success', 'Docente médico eliminado con éxito.');
    }
}