<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    public function create()
{
$fechas_ocupadas = Cita::where('fecha', today())->pluck('hora')->toArray();
    return view('historia_clinica.citas', compact('fechas_ocupadas'));
}

    public function store(Request $request)
    {
        $request->validate([
            'comprobante_pago' => 'required|file|mimes:jpg,png,pdf|max:2048',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required',
        ]);

        // Verificar disponibilidad
        $exists = Cita::where('fecha', $request->fecha)
                      ->where('hora', $request->hora)
                      ->exists();

        if ($exists) {
            return back()->withErrors(['hora' => 'Ese horario ya está ocupado.']);
        }

        // Subir comprobante
        $filePath = $request->file('comprobante_pago')->store('comprobantes', 'public');

        Cita::create([
            'user_id' => Auth::id(),
            'comprobante_pago' => $filePath,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
        ]);

return redirect()->route('historia_clinica.citas')->with('success', 'Cita registrada con éxito.');
    }
}

