<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Estudiantes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">{{ __('Lista de Estudiantes') }}</h3>
                        <a href="{{ route('estudiantes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Crear Estudiante') }}
                        </a>
                    </div>
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Diseño con tarjetas para estudiantes --}}
                    <div class="grid grid-cols-1 gap-4">
                        @foreach ($estudiantes as $estudiante)
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                <div class="mb-2 sm:mb-0">
                                    <p class="font-bold text-gray-800">{{ $estudiante->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $estudiante->email }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('estudiantes.edit', $estudiante->id) }}" class="text-blue-500 hover:text-white hover:bg-blue-600 border border-blue-500 font-bold py-1 px-3 rounded-lg transition duration-300">
                                        Editar
                                    </a>
                                    
                                    <form action="{{ route('estudiantes.destroy', $estudiante->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar a este estudiante?');">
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
                </div>
            </div>
        </div>
    </div>
</x-app-layout>