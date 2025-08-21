<x-app-layout>
    <x-slot name="header">
        {{-- MODIFICADO: Eliminada la clase dark:text-gray-200 para que el título sea visible --}}
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Pacientes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- MODIFICADO: Eliminada la clase dark:bg-gray-800 para que el fondo del contenedor sea claro --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                {{-- MODIFICADO: Eliminada la clase dark:text-gray-100 para que el texto del contenido sea visible --}}
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">{{ __('Lista de Pacientes') }}</h3>
                        <a href="{{ route('pacientes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Crear Paciente') }}
                        </a>
                    </div>
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- INICIO DEL NUEVO DISEÑO CON TARJETAS PARA PACIENTES --}}
                    <div class="grid grid-cols-1 gap-4">
                        @foreach ($pacientes as $paciente)
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                <div class="mb-2 sm:mb-0">
                                    <p class="font-bold text-gray-800">{{ $paciente->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $paciente->email }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    {{-- Botón Editar con estilo moderno --}}
                                    <a href="{{ route('pacientes.edit', $paciente->id) }}" class="text-blue-500 hover:text-white hover:bg-blue-600 border border-blue-500 font-bold py-1 px-3 rounded-lg transition duration-300">
                                        Editar
                                    </a>
                                    
                                    {{-- Formulario para eliminar con estilo moderno --}}
                                    <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar a este paciente?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-white hover:bg-red-600 border border-red-500 font-bold py-1 px-3 rounded-lg transition duration-300">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    {{-- FIN DEL NUEVO DISEÑO --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>