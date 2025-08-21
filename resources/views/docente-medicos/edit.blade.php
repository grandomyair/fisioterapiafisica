<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Docente Médico') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Sección para actualizar la información del docente/médico --}}
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-xl font-semibold mb-4">{{ __('Información del Docente') }}</h3>
                    <form method="POST" action="{{ route('docente-medicos.update', $docente_medico) }}">
                        @csrf
                        @method('PUT') {{-- Asegúrate de usar PUT o PATCH según tu ruta --}}

                        <div>
                            <x-input-label for="name" :value="__('Nombre')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $docente_medico->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Nuevo Campo para Número de Empleado -->
                        <div class="mt-4">
                            <x-input-label for="numero_empleado" :value="__('Número de Empleado')" />
                            <x-text-input id="numero_empleado" class="block mt-1 w-full" type="text" name="numero_empleado" :value="old('numero_empleado', $docente_medico->numero_empleado)" required autocomplete="off" />
                            <x-input-error :messages="$errors->get('numero_empleado')" class="mt-2" />
                        </div>

                        <!-- Nuevo Campo para Cédula Profesional -->
                        <div class="mt-4">
                            <x-input-label for="cedula_profesional" :value="__('Cédula Profesional')" />
                            <x-text-input id="cedula_profesional" class="block mt-1 w-full" type="text" name="cedula_profesional" :value="old('cedula_profesional', $docente_medico->cedula_profesional)" required autocomplete="off" />
                            <x-input-error :messages="$errors->get('cedula_profesional')" class="mt-2" />
                        </div>

                        <!-- Nuevo Campo para Celular -->
                        <div class="mt-4">
                            <x-input-label for="celular" :value="__('Celular')" />
                            <x-text-input id="celular" class="block mt-1 w-full" type="text" name="celular" :value="old('celular', $docente_medico->celular)" required autocomplete="tel" />
                            <x-input-error :messages="$errors->get('celular')" class="mt-2" />
                        </div>

                        <!-- Nuevo Campo para Dirección -->
                        <div class="mt-4">
                            <x-input-label for="direccion" :value="__('Dirección')" />
                            <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion', $docente_medico->direccion)" required autocomplete="street-address" />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $docente_medico->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Actualizar Docente') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sección para actualizar la contraseña --}}
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-xl font-semibold mb-4">{{ __('Actualizar Contraseña') }}</h3>
                    <form method="POST" action="{{ route('docente-medicos.password.update', $docente_medico) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="password" :value="__('Nueva Contraseña')" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="password_confirmation" :value="__('Confirmar Nueva Contraseña')" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Actualizar Contraseña') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>