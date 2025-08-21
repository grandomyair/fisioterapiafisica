<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'celular' => ['required', 'string', 'max:20'], // Nueva regla de validación para celular
            'direccion' => ['required', 'string', 'max:255'], // Nueva regla de validación para direccion
            'curp' => ['required', 'string', 'max:18', 'unique:'.User::class], // Nueva regla de validación para CURP
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'celular' => $request->celular,   // Guardar el campo celular
            'direccion' => $request->direccion, // Guardar el campo direccion
            'curp' => $request->curp,         // Guardar el campo CURP
        ]);

        event(new Registered($user));

        // Asignar el rol de 'paciente' al nuevo usuario
        $user->assignRole('paciente');

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}