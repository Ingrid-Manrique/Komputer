<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($cliente) ? 'Editar Cliente - Komputer' : 'Nuevo Cliente - Komputer' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ isset($cliente) ? route('clientes.update', $cliente) : route('clientes.store') }}" 
                          method="POST" class="space-y-4">
                        
                        @csrf
                        @if(isset($cliente))
                            @method('PUT')
                        @endif

                        <div>
                            <label class="block text-sm font-medium">Nombre</label>
                            <input type="text" name="nombre" 
                                value="{{ $cliente->nombre ?? '' }}" 
                                class="border rounded w-full p-2" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Apellido</label>
                            <input type="text" name="apellido"
                                value="{{ $cliente->apellido ?? '' }}"
                                class="border rounded w-full p-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Documento</label>
                            <input type="text" name="documento"
                                value="{{ $cliente->documento ?? '' }}"
                                class="border rounded w-full p-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Teléfono</label>
                            <input type="text" name="telefono"
                                value="{{ $cliente->telefono ?? '' }}"
                                class="border rounded w-full p-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Dirección</label>
                            <input type="text" name="direccion"
                                value="{{ $cliente->direccion ?? '' }}"
                                class="border rounded w-full p-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Correo</label>
                            <input type="email" name="correo"
                                value="{{ $cliente->correo ?? '' }}"
                                class="border rounded w-full p-2">
                        </div>

                        <div class="flex gap-4 mt-4">
                            <button type="submit" 
                                    class="{{ isset($cliente) ? 'bg-yellow-600' : 'bg-blue-600' }} text-white px-4 py-2 rounded">
                                {{ isset($cliente) ? 'Actualizar' : 'Guardar' }}
                            </button>

                            <a href="{{ route('clientes.index') }}" class="text-gray-600 underline">
                                Cancelar
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>




