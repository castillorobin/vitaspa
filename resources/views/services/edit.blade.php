<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Editar Servicio: ') . $service->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('services.update', $service) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre del Servicio *</label>
                        <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Precio Sugerido ($) *</label>
                            <input type="number" step="0.01" min="0" name="default_price" value="{{ old('default_price', $service->default_price) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            @error('default_price') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Duración (min) *</label>
                            <input type="number" step="15" min="15" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            @error('duration_minutes') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center pt-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">Disponible al agendar citas</label>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t">
                        <a href="{{ route('services.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md">Cancelar</a>
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-emerald-600 hover:bg-emerald-700 rounded-md font-semibold">Actualizar Servicio</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>