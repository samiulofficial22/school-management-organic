<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    // 🔹 Show all classes
    public function index(Request $request)
    {
        $query = SchoolClass::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%$search%");
        }

        $classes = $query->paginate(20)->withQueryString();
        return view('backend.classes.index', compact('classes'));
    }

    // 🔹 Show create form
    public function create()
    {
        return view('backend.classes.create');
    }

    // 🔹 Store new class
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:classes,name',
        ]);

        SchoolClass::create($request->only('name'));

        return redirect()->route('classes.index')
                         ->with('success', 'Class added successfully.');
    }

    // 🔹 Show edit form
    public function edit($id)
    {
        $class = SchoolClass::findOrFail($id);
        return view('backend.classes.edit', compact('class'));
    }

    // 🔹 Update class
    public function update(Request $request, $id)
    {
        $class = SchoolClass::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:classes,name,' . $class->id,
        ], [
            'name.unique' => 'This class name already exists.',
        ]);

        $class->update($request->only('name'));

        return redirect()->route('classes.index')
                         ->with('success', 'Class updated successfully.');
    }

    // 🔹 Delete class
    public function destroy($id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->delete();

        return redirect()->route('classes.index')
                         ->with('success', 'Class deleted successfully.');
    }
}
