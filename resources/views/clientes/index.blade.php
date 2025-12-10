<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Clientes Komputer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('clientes.create') }}" class="text-blue-600 underline">
                        ➕ Nuevo cliente
                    </a>

                    @if(session('success'))
                        <p class="mt-4 text-green-600">{{ session('success') }}</p>
                    @endif

                    <table class="mt-4 min-w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Nombre</th>
                                <th class="px-4 py-2 border">Apellido</th>
                                <th class="px-4 py-2 border">Documento</th>
                                <th class="px-4 py-2 border">Teléfono</th>
                                <th class="px-4 py-2 border">Dirección</th>
                                <th class="px-4 py-2 border">Correo</th>
                                <th class="px-4 py-2 border">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $cliente->id }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->nombre }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->apellido }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->documento }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->telefono }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->direccion }}</td>
                                    <td class="px-4 py-2 border">{{ $cliente->correo }}</td>

                                    <td class="px-4 py-2 border text-center flex gap-2 justify-center">

                                        <a href="{{ route('clientes.create', ['id' => $cliente->id]) }}"
                                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" onsubmit="return confirm('¿Eliminar este cliente?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                Eliminar
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>




