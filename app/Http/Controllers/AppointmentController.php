<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Branch;

class AppointmentController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');
    $date = $request->input('date');
    $branch = $request->input('branch');

    $branches = Branch::where('is_active', true)->orderBy('name')->get();

    $appointments = Appointment::with(['patient', 'attendedBy'])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('service', 'like', "%{$search}%")
                  ->orWhere('branch', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($pQuery) use ($search) {
                      $pQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('attendedBy', function ($uQuery) use ($search) {
                      $uQuery->where('name', 'like', "%{$search}%");
                  });
            });
        })
        ->when($branch, fn($q) => $q->where('branch', $branch))
        ->when($status, fn($q) => $q->where('status', $status))
        ->when($date, fn($q) => $q->whereDate('appointment_date', $date))
        ->orderBy('appointment_date', 'desc')
        ->orderBy('appointment_time', 'asc')
        ->paginate(15)
        ->withQueryString();

    return view('appointments.index', compact('appointments', 'search', 'status', 'date', 'branch', 'branches'));
}

public function recepcioncitas(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');
    $date = $request->input('date');

    $appointments = Appointment::with(['patient', 'attendedBy'])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('service', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($pQuery) use ($search) {
                      $pQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('attendedBy', function ($uQuery) use ($search) {
                      $uQuery->where('name', 'like', "%{$search}%");
                  });
            });
        })
        ->when($status, fn($q) => $q->where('status', $status))
        ->when($date, fn($q) => $q->whereDate('appointment_date', $date))
        ->orderBy('appointment_date', 'desc')
        ->orderBy('appointment_time', 'asc')
        ->paginate(15)
        ->withQueryString();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();

    return view('appointments.indexrec', compact('appointments', 'search', 'status', 'date', 'branches'));
}

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('appointments.create', compact('patients', 'users', 'services', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'user_id'          => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'duration_minutes' => 'required|integer|min:15|max:240',
            'service'          => 'required|string|max:150',
            'branch'           => 'required|string|max:150',
            'status'           => 'required|in:Pendiente,Completada,Cancelada',
            'price'            => 'required|numeric|min:0',
            'payment_method'   => 'required|in:Efectivo,Tarjeta,Transferencia,Paquete,Tarjeta de Regalo',
            'notes'            => 'nullable|string|max:1000',
        ]);

        Appointment::create($validated);
 
        return redirect()->route('appointments.index')
            ->with('success', 'Cita agendada exitosamente.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('appointments.edit', compact('appointment', 'patients', 'users', 'services', 'branches'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'user_id'          => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'duration_minutes' => 'required|integer|min:15|max:240',
            'service'          => 'required|string|max:150',
            'branch'           => 'required|string|max:150',
            'status'           => 'required|in:Pendiente,Completada,Cancelada',
            'price'            => 'required|numeric|min:0',
            'payment_method'   => 'required|in:Efectivo,Tarjeta,Transferencia,Paquete,Tarjeta de Regalo',
            'notes'            => 'nullable|string|max:1000',
        ]);

        $appointment->update($validated);

        return redirect()->route('appointments.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Cita eliminada correctamente.');
    }
}