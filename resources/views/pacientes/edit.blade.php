<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Paciente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Sección para actualizar el nombre, email y nuevos campos --}}
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Información del Paciente') }}</h2>
                    <form method="POST" action="{{ route('pacientes.update', $paciente->id) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div>
                            <x-input-label for="name" :value="__('Nombre')" class="font-bold" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $paciente->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="celular" :value="__('Celular')" class="font-bold" />
                            <x-text-input id="celular" class="block mt-1 w-full" type="text" name="celular" :value="old('celular', $paciente->celular)" required autocomplete="tel" />
                            <x-input-error :messages="$errors->get('celular')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="direccion" :value="__('Dirección')" class="font-bold" />
                            <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion', $paciente->direccion)" required autocomplete="street-address" />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="curp" :value="__('CURP')" class="font-bold" />
                            <x-text-input id="curp" class="block mt-1 w-full" type="text" name="curp" :value="old('curp', $paciente->curp)" required autocomplete="off" />
                            <x-input-error :messages="$errors->get('curp')" class="mt-2" />
                        </div>
        
                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" class="font-bold" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $paciente->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
        
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="bg-blue-500 hover:bg-blue-600 border border-blue-500 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
                                {{ __('Guardar Cambios') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sección para actualizar la contraseña (visible para super-admin y admin) --}}
            @role('super-admin|admin')
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Actualizar Contraseña') }}</h2>
                    <p class="mt-1 text-sm text-gray-600 mb-4">{{ __('Asigna una nueva contraseña al paciente.') }}</p>

                    <form method="POST" action="{{ route('pacientes.password.update', $paciente->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Nueva Contraseña')" class="font-bold" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="password_confirmation" :value="__('Confirmar Nueva Contraseña')" class="font-bold" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
        
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="bg-blue-500 hover:bg-blue-600 border border-blue-500 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
                                {{ __('Actualizar Contraseña') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            @endrole
            
        </div>
    </div>
</x-app-layout>