<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Agendar Cita</h2>
    </x-slot>
    @vite('resources/css/citas.css')

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('citas.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Botón para volver al menú --}}
        <div class="flex justify-end mb-4">
            <a href="{{ route('dashboard') }}"
               class="menu-button">
                Menú Principal
            </a>
        </div>

                {{-- Datos del paciente --}}
                <div class="mb-4">
                    <label class="block font-bold">Nombre</label>
                    <input type="text" value="{{ Auth::user()->name }}" class="w-full border rounded p-2 bg-gray-100" readonly>
                </div>

                <div class="mb-4">
                    <label class="block font-bold">CURP</label>
                    <input type="text" value="{{ Auth::user()->curp }}" class="w-full border rounded p-2 bg-gray-100" readonly>
                </div>

                <div class="mb-4">
                    <label class="block font-bold">Teléfono</label>
                    <input type="text" value="{{ Auth::user()->celular }}" class="w-full border rounded p-2 bg-gray-100" readonly>
                </div>

                {{-- Comprobante de pago --}}
                <div class="mb-4">
                    <label class="block font-bold">Comprobante de pago</label>
                    <input type="file" name="comprobante_pago" class="w-full border rounded p-2">
                    @error('comprobante_pago') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                @if(session('success'))
    <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

{{-- Fecha --}}
<div class="mb-4">
    <label class="block font-bold">Fecha</label>
    <input type="date" name="fecha" class="w-full border rounded p-2" min="{{ now()->toDateString() }}">
    @error('fecha') <span class="text-red-500">{{ $message }}</span> @enderror
</div>

{{-- Hora --}}
<div class="mb-4">
    <label class="block font-bold">Hora</label>
    <select name="hora" class="w-full border rounded p-2">
        @php
            $ocupadas = $fechas_ocupadas ?? [];
        @endphp
        @for ($h = 9; $h <= 14; $h++)
            @foreach([':00', ':30'] as $m)
                @php
                    $hora_completa = $h . $m;
                    $disabled = in_array($hora_completa, $ocupadas);
                @endphp
                <option value="{{ $hora_completa }}" @if($disabled) disabled style="background-color:#ddd;" @endif>
                    {{ $hora_completa }} @if($disabled) (ocupado) @endif
                </option>
            @endforeach
        @endfor
    </select>
    @error('hora') <span class="text-red-500">{{ $message }}</span> @enderror
</div>


                <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-900">
                    Agendar Cita
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
