<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::withCount('vacancies')->orderBy('name')->paginate(15);

        return view('dashboard.types.index', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:types,name',
        ]);

        Type::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('admin.types.index')->with('success', 'Job type created successfully!');
    }

    public function update(Request $request, Type $type)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('types', 'name')->ignore($type->id)],
        ]);

        $type->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('admin.types.index')->with('success', 'Job type updated successfully!');
    }

    public function destroy(Type $type)
    {
        if ($type->vacancies()->exists()) {
            return redirect()->route('admin.types.index')
                ->withErrors(['error' => 'Cannot delete job type that is still used by vacancies.']);
        }

        $type->delete();

        return redirect()->route('admin.types.index')->with('success', 'Job type deleted successfully!');
    }
}
