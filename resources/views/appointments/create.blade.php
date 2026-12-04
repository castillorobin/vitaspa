<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Agendar Nueva Cita') }}
        </h2>

        <!-- Tom Select CSS -->

    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Control del selector */
    .ts-control {
        border-color: #d1d5db !important;
        border-radius: 0.375rem !important;
        padding: 0.5rem 0.75rem !important;
        font-size: 0.875rem !important;
        background-color: #ffffff !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
    }
    .ts-control:focus, .ts-wrapper.focus .ts-control {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 1px #10b981 !important;
    }

    /* Menú desplegable flotante con fondo blanco opaco y elevación */
    .ts-dropdown {
        background-color: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.375rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        font-size: 0.875rem !important;
        z-index: 9999 !important;
    }

    /* Opciones dentro del dropdown */
    .ts-dropdown .option {
        padding: 0.5rem 0.75rem !important;
        background-color: #ffffff;
        color: #1f2937;
    }
    .ts-dropdown .active, .ts-dropdown .option:hover {
        background-color: #ecfdf5 !important;
        color: #065f46 !important;
    }
</style>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">

                <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Selector de Paciente (con z-30 y relative) -->
    <div class="relative z-30">
        <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Paciente *</label>
        <div class="flex gap-2">
            <div class="flex-1">
                <select name="patient_id" id="patient_id" required placeholder="Buscar por nombre o teléfono...">
                    <option value="">Seleccione o busque un paciente...</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} - {{ $patient->phone ?? 'Sin teléfono' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="openPatientModal()" title="Agregar nuevo paciente" 
                    class="h-[38px] px-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md flex items-center justify-center transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
        </div>
        @error('patient_id') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>

    <!-- Atendido por -->
    <div class="relative z-10">
        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Atendido por *</label>
        <select name="user_id" id="user_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id', auth()->id()) == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
</div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="appointment_date" class="block text-sm font-medium text-gray-700">Fecha *</label>
                            <input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                            @error('appointment_date') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
    <label for="appointment_time" class="block text-sm font-medium text-gray-700">Hora *</label>
    <select name="appointment_time" id="appointment_time" required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
        @php
            // Rango comercial típico de VitaSpa: 08:00 AM a 07:00 PM cada 30 minutos
            $start = \Carbon\Carbon::createFromTime(8, 0);
            $end = \Carbon\Carbon::createFromTime(19, 0);
            $selectedTime = old('appointment_time', '10:00');
        @endphp

        @while ($start <= $end)
            @php
                $val24 = $start->format('H:i');     // Lo que se guarda en BD: 14:30
                $label12 = $start->format('h:i A');  // Lo que ve el usuario: 02:30 PM
            @endphp
            <option value="{{ $val24 }}" {{ $selectedTime == $val24 ? 'selected' : '' }}>
                {{ $label12 }}
            </option>
            @php $start->addMinutes(15); @endphp
        @endwhile
    </select>
    @error('appointment_time') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
</div>

                        <div>
    <label for="duration_minutes" class="block text-sm font-medium text-gray-700">Duración (minutos) *</label>
    <input type="number" name="duration_minutes" id="duration_minutes" 
        value="{{ old('duration_minutes') }}" step="1" min="1" required placeholder="Ej. 25, 45, 60"
        oninput="this.dataset.manual = 'true'"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
    @error('duration_minutes') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
</div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label for="service" class="block text-sm font-medium text-gray-700">Servicio *</label>
        <select name="service" id="service" required onchange="updateServiceDefaults(this)"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            <option value="" data-price="25.00" data-duration="60">Selecciona un servicio</option>
            @foreach($services as $srv)
                <option value="{{ $srv->name }}" 
                    data-price="{{ $srv->default_price }}" 
                    data-duration="{{ $srv->duration_minutes }}"
                    {{ old('service') == $srv->name ? 'selected' : '' }}>
                    {{ $srv->name }}
                </option>
            @endforeach
        </select>
        @error('service') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="branch" class="block text-sm font-medium text-gray-700">Sucursal *</label>
        <select name="branch" id="branch" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            <option value="">Selecciona una sucursal</option>
            @foreach($branches as $br)
                <option value="{{ $br->name }}" {{ old('branch') == $br->name ? 'selected' : '' }}>
                    {{ $br->name }}
                </option>
            @endforeach
        </select>
        @error('branch') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">Estado *</label>
        <select name="status" id="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            <option value="Pendiente" {{ old('status') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="Completada" {{ old('status') == 'Completada' ? 'selected' : '' }}>Completada</option>
            <option value="Cancelada" {{ old('status') == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
        </select>
        @error('status') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
</div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700">Precio ($) *</label>
                            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', '25.00') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                            @error('price') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Método de Pago *</label>
                            <select name="payment_method" id="payment_method" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                                <option value="Efectivo" {{ old('payment_method') == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                                <option value="Tarjeta" {{ old('payment_method') == 'Tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                                <option value="Transferencia" {{ old('payment_method') == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
                                <option value="Paquete" {{ old('payment_method') == 'Paquete' ? 'selected' : '' }}>Paquete</option>
                                <option value="Tarjeta de Regalo" {{ old('payment_method') == 'Tarjeta de Regalo' ? 'selected' : '' }}>Tarjeta de Regalo</option>
                            </select>
                            @error('payment_method') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notas u observaciones</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Detalles particulares del paciente, alergias, preferencias..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">{{ old('notes') }}</textarea>
                        @error('notes') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('appointments.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-emerald-600 rounded-md hover:bg-emerald-700 font-semibold shadow">
                            Guardar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PARA CREAR PACIENTE RÁPIDO -->
    <div id="patientModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 relative">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Registrar Nuevo Paciente</h3>

            <div id="modalError" class="hidden mb-4 p-3 bg-rose-100 border border-rose-300 text-rose-700 text-xs rounded"></div>

            <form id="quickPatientForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700">Nombre completo *</label>
                    <input type="text" id="modal_name" required class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Teléfono</label>
                        <input type="text" id="modal_phone" placeholder="7123-4567" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700">Correo</label>
                        <input type="email" id="modal_email" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700">Dirección</label>
                    <input type="text" id="modal_address" class="mt-1 block w-full rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button type="button" onclick="closePatientModal()" class="px-4 py-2 text-xs text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                        Cancelar
                    </button>
                    <button type="submit" id="btnSavePatient" class="px-4 py-2 text-xs text-white bg-emerald-600 hover:bg-emerald-700 rounded-md font-semibold">
                        Guardar y Seleccionar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT PARA GESTIONAR EL MODAL Y LA PETICIÓN AJAX -->
    <script>
        function openPatientModal() {
            document.getElementById('patientModal').classList.remove('hidden');
            document.getElementById('modal_name').focus();
        }

        function closePatientModal() {
            document.getElementById('patientModal').classList.add('hidden');
            document.getElementById('quickPatientForm').reset();
            document.getElementById('modalError').classList.add('hidden');
        }

        document.getElementById('quickPatientForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = document.getElementById('btnSavePatient');
            btn.disabled = true;
            btn.innerText = 'Guardando...';

            const payload = {
                name: document.getElementById('modal_name').value,
                phone: document.getElementById('modal_phone').value,
                email: document.getElementById('modal_email').value,
                address: document.getElementById('modal_address').value,
            };

            fetch("{{ route('patients.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'Error al registrar paciente');
                }
                return data;
            })
            .then(data => {
                const patient = data.patient;
                const label = `${patient.name} - ${patient.phone || 'Sin teléfono'}`;

                // Registrar la opción directamente en Tom Select y seleccionarla
                if (patientTomSelect) {
                    patientTomSelect.addOption({
                        value: patient.id,
                        text: label
                    });
                    patientTomSelect.setValue(patient.id);
                }

                // Cerrar modal
                closePatientModal();
            })
            .catch(error => {
                const errBox = document.getElementById('modalError');
                errBox.innerText = error.message;
                errBox.classList.remove('hidden');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerText = 'Guardar y Seleccionar';
            });
        });


        function updateServiceDefaults(select) {
    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    const duration = selectedOption.getAttribute('data-duration');

    if (price) {
        document.getElementById('price').value = parseFloat(price).toFixed(2);
    }

    const durationInput = document.getElementById('duration_minutes');
    // Solo asignar la duración por defecto del servicio si el usuario no escribió una manualmente
    if (duration && durationInput.dataset.manual !== 'true') {
        durationInput.value = duration;
    }
}
    </script>

    <!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    let patientTomSelect = null;

    document.addEventListener('DOMContentLoaded', function () {
        patientTomSelect = new TomSelect('#patient_id', {
            create: false,
            maxItems: 1,
            placeholder: 'Escribe el nombre o teléfono del paciente...',
            allowEmptyOption: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
</script>
</x-app-layout>