<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $branches = Branch::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('branches.index', compact('branches', 'search'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:150|unique:branches,name',
            'address'   => 'nullable|string|max:255',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        Branch::create([
            'name'      => $validated['name'],
            'address'   => $validated['address'] ?? null,
            'phone'     => $validated['phone'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('branches.index')->with('success', 'Sucursal creada exitosamente.');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:150', Rule::unique('branches')->ignore($branch->id)],
            'address'   => 'nullable|string|max:255',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $branch->update([
            'name'      => $validated['name'],
            'address'   => $validated['address'] ?? null,
            'phone'     => $validated['phone'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('branches.index')->with('success', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Sucursal eliminada correctamente.');
    }
}