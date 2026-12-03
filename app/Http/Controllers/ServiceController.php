<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $services = Service::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('services.index', compact('services', 'search'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:150|unique:services,name',
            'default_price'    => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'is_active'        => 'nullable|boolean',
        ]);

        Service::create([
            'name'             => $validated['name'],
            'default_price'    => $validated['default_price'],
            'duration_minutes' => $validated['duration_minutes'],
            'is_active'        => $request->has('is_active'),
        ]);

        return redirect()->route('services.index')->with('success', 'Servicio creado exitosamente.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:150', Rule::unique('services')->ignore($service->id)],
            'default_price'    => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'is_active'        => 'nullable|boolean',
        ]);

        $service->update([
            'name'             => $validated['name'],
            'default_price'    => $validated['default_price'],
            'duration_minutes' => $validated['duration_minutes'],
            'is_active'        => $request->has('is_active'),
        ]);

        return redirect()->route('services.index')->with('success', 'Servicio actualizado correctamente.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Servicio eliminado correctamente.');
    }
}