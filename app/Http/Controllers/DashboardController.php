<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Branch;


class DashboardController extends Controller
{
  public function index(Request $request)
    {
        $today = Carbon::today();
        $branch = $request->input('branch');

        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        // 1. Citas del día actual filtradas opcionalmente por sucursal
        $todayAppointments = Appointment::with(['patient', 'attendedBy'])
            ->whereDate('appointment_date', $today)
            ->when($branch, fn($q) => $q->where('branch', $branch))
            ->orderBy('appointment_time', 'asc')
            ->get();

        // 2. Dinero recaudado hoy: Completadas y excluyendo 'Paquete'
        $incomeToday = $todayAppointments
            ->where('status', 'Completada')
            ->where('payment_method', '!=', 'Paquete')
            ->sum('price');

        // 3. Métricas del día
        $totalAppointmentsToday = $todayAppointments->count();
        $completedCount = $todayAppointments->where('status', 'Completada')->count();
        $pendingCount = $todayAppointments->where('status', 'Pendiente')->count();

        return view('dashboard', compact(
            'todayAppointments',
            'incomeToday',
            'totalAppointmentsToday',
            'completedCount',
            'pendingCount',
            'today',
            'branches',
            'branch'
        ));
    }

    public function recepcion(Request $request)
    {
        $today = Carbon::today();

        $branch = $request->input('branch');

        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        // 1. Citas del día actual filtradas opcionalmente por sucursal
        $todayAppointments = Appointment::with(['patient', 'attendedBy'])
            ->whereDate('appointment_date', $today)
            ->when($branch, fn($q) => $q->where('branch', $branch))
            ->orderBy('appointment_time', 'asc')
            ->get();

    

    // 2. Dinero recaudado hoy: Completadas y EXCLUYENDO método de pago 'Paquete'
    $incomeToday = $todayAppointments
        ->where('status', 'Completada')
        ->where('payment_method', '!=', 'Paquete')
        ->sum('price');

    // 3. Métricas del día
    $totalAppointmentsToday = $todayAppointments->count();
    $completedCount = $todayAppointments->where('status', 'Completada')->count();
    $pendingCount = $todayAppointments->where('status', 'Pendiente')->count();

    return view('dash2', compact(
        'todayAppointments',
        'incomeToday',
        'totalAppointmentsToday',
        'completedCount',
        'pendingCount',
        'today',
        'branches',
        'branch'
    ));
    }
}