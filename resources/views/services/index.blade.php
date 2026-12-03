<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Servicios') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-4 rounded-lg shadow-sm flex flex-col sm:flex-row gap-3 justify-between items-center">
                <form method="GET" action="{{ route('services.index') }}" class="w-full sm:w-auto flex gap-2">
                    <input type="text" name="search" value="{{ $search ?? '' }}" 
                        placeholder="Buscar servicio..." 
                        class="w-full sm:w-64 rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-md text-sm font-medium transition">
                        Buscar
                    </button>
                    @if(!empty($search))
                        <a href="{{ route('services.index') }}" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm transition">
                            Limpiar
                        </a>
                    @endif
                </form>

                <a href="{{ route('services.create') }}" 
                   class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-md shadow transition">
                    + Nuevo Servicio
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 text-left font-medium uppercase tracking-wider text-xs">
                            <tr>
                                <th class="px-6 py-3">Nombre del Servicio</th>
                                <th class="px-6 py-3">Precio Sugerido</th>
                                <th class="px-6 py-3">Duración</th>
                                <th class="px-6 py-3">Estado</th>
                                <th class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($services as $service)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $service->name }}</td>
                                    <td class="px-6 py-4 text-gray-700">${{ number_format($service->default_price, 2) }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $service->duration_minutes }} min</td>
                                    <td class="px-6 py-4">
                                        @if($service->is_active)
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800">Activo</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-200 text-gray-700">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('services.edit', $service) }}" class="text-blue-600 hover:text-blue-900 font-medium">Editar</a>
                                        <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este servicio?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No hay servicios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-200">
                    {{ $services->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>