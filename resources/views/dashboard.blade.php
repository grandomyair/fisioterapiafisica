<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Menú Principal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 text-gray-900 text-center">
                <p class="mb-8 text-lg">{{ __("¡Bienvenido! Selecciona una opción para continuar.") }}</p>

                {{-- Contenedor de tarjetas usando Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    {{-- Tarjetas para los roles de Super-admin y Admin --}}
                    @role('super-admin|admin')
                        {{-- Tarjeta para Gestionar Pacientes --}}
                        <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
                            <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21v-1a4 4 0 00-4-4H9a4 4 0 00-4 4v1m10-9a4 4 0 01-4 4H9a4 4 0 01-4-4V7a4 4 0 014-4h2.292A4 4 0 0115 7v4zm3-4a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Pacientes</h3>
                            <a href="{{ route('pacientes.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931; hover:background-color: #0f4828;">
                                {{ __('Gestionar Pacientes') }}
                            </a>
                        </div>
                        
                        {{-- Tarjeta para Gestionar Estudiantes --}}
                        <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
                            <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.463 9.248 4.75 7.5 4.75c-2.485 0-4.5 1.79-4.5 4s2.015 4 4.5 4c.433 0 .85-.062 1.25-.172M12 6.253c1.168.79 2.752 1.503 4.5 1.503 2.485 0 4.5-1.79 4.5-4s-2.015-4-4.5-4c-.433 0-.85.062-1.25.172"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Estudiantes</h3>
                            <a href="{{ route('estudiantes.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931; hover:background-color: #0f4828;">
                                {{ __('Gestionar Estudiantes') }}
                            </a>
                        </div>

                        {{-- Tarjeta para Gestionar Docentes Médicos --}}
                        <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
                            <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Docentes Médicos</h3>
                            <a href="{{ route('docente-medicos.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931; hover:background-color: #0f4828;">
                                {{ __('Gestionar Docentes Médicos') }}
                            </a>
                        </div>
                    @endrole

                    {{-- Tarjeta exclusiva para el rol de Super-admin --}}
                    @role('super-admin')
                        {{-- Tarjeta para Gestionar Administradores --}}
                        <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
                            <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Administradores</h3>
                            <a href="{{ route('administradores.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931; hover:background-color: #0f4828;">
                                {{ __('Gestionar Administradores') }}
                            </a>
                        </div>
                    @endrole

                    {{-- Tarjeta para el rol de Estudiante --}}
                    @role('estudiante')
                        <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
                            <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21v-1a4 4 0 00-4-4H9a4 4 0 00-4 4v1m10-9a4 4 0 01-4 4H9a4 4 0 01-4-4V7a4 4 0 014-4h2.292A4 4 0 0115 7v4zm3-4a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Pacientes</h3>
                            <a href="{{ route('pacientes.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931; hover:background-color: #0f4828;">
                                {{ __('Ver Pacientes') }}
                            </a>
                        </div>
                    @endrole
                    
                    {{-- Tarjetas para el rol de Docente Médico --}}
                   @role('docente-medico')
    {{-- Tarjeta para Gestionar Pacientes --}}
    <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
        <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21v-1a4 4 0 00-4-4H9a4 4 0 00-4 4v1m10-9a4 4 0 01-4 4H9a4 4 0 01-4-4V7a4 4 0 014-4h2.292A4 4 0 0115 7v4zm3-4a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Pacientes</h3>
        <a href="{{ route('pacientes.index') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931;">
            {{ __('Gestionar Pacientes') }}
        </a>
    </div>

    {{-- Tarjeta de Herramientas Docente-Médico --}}
    <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
        <svg class="w-6 h-6 mb-2" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Herramientas</h3>

        {{-- Submenú con rutas corregidas --}}
        <div class="flex flex-col gap-2 w-full">

            {{-- ✅ RUTAS CORREGIDAS PARA PDF --}}
            <a href="{{ route('historia.nueva') }}" class="text-white font-bold py-2 px-4 rounded-lg text-center shadow-md transition duration-300" style="background-color: #125931;">
                Historia Clínica
            </a>

            <a href="{{ route('evaluacionfisica.mostrar') }}" class="text-white font-bold py-2 px-4 rounded-lg text-center shadow-md transition duration-300" style="background-color: #125931;">
                Evaluación Física
            </a>

            <a href="{{ route('postura.mostrar') }}" class="text-white font-bold py-2 px-4 rounded-lg text-center shadow-md transition duration-300" style="background-color: #125931;">
                Postura
            </a>
            
            <a href="{{ route('movilidad.mostrar') }}" class="text-white font-bold py-2 px-4 rounded-lg text-center shadow-md transition duration-300" style="background-color: #125931;">
                Movilidad
            </a>
            
            <a href="{{ route('musculatura.mostrar') }}" class="text-white font-bold py-2 px-4 rounded-lg text-center shadow-md transition duration-300" style="background-color: #125931;">
                Musculatura
            </a>

        </div>
    </div>
@endrole

@role('paciente')
    <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col items-center justify-center transition transform hover:scale-105 duration-200 ease-in-out">
        <svg class="w-6 h-6" style="color: #125931;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21v-1a4 4 0 00-4-4H9a4 4 0 00-4 4v1m10-9a4 4 0 01-4 4H9a4 4 0 01-4-4V7a4 4 0 014-4h2.292A4 4 0 0115 7v4zm3-4a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Citas</h3>
        <a href="{{ route('historia_clinica.citas') }}" class="mt-auto text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300" style="background-color: #125931;">
            {{ __('Agendar Cita') }}
        </a>
    </div>
@endrole

                </div>
            </div>
        </div>
    </div>
</x-app-layout>