<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\SchoolClass;

class SectionsController extends Controller
{
    // Show all sections
    public function index(Request $request)
    {
        $query = SchoolClass::with('sections'); // eager load sections

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhereHas('sections', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $classes = $query->paginate(10);
        $totalSections = Section::count();

        return view('backend.section.index', compact('classes', 'totalSections'));
    }

    // Show create form
    public function create(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClassId = $request->query('class_id'); // query থেকে class_id নাও
        //dd($selectedClassId);
        return view('backend.section.create', compact('classes', 'selectedClassId'));
    }

    // Store new section
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' =>[ 'required', 'string', 'max:50',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = Section::where('class_id', $request->class_id)
                        ->whereRaw('LOWER(name) = ?', [strtolower($value)])
                        ->exists();
                    if ($exists) {
                        $fail('This section already exists under the selected class.');
                    }
                },
            ],
            'class_id' => 'required|exists:classes,id',
        ]);
         // force uppercase
        $validated['name'] = strtoupper($validated['name']);

        Section::create($validated);

        return redirect()->route('sections.index')
                         ->with('success', 'Section created successfully!');
    }

    // Show edit form
    public function edit(Section $section)
    {
        $classes = SchoolClass::all();
        return view('backend.section.edit', compact('section', 'classes'));
    }

    // Update section
    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name' =>[ 'required', 'string', 'max:50',
                function ($attribute, $value, $fail) use ($request, $section) {
                    $exists = Section::where('class_id', $request->class_id)
                        ->whereRaw('LOWER(name) = ?', [strtolower($value)])
                        ->where('id', '!=', $section->id)
                        ->exists();
                    if ($exists) {
                        $fail('This section already exists under the selected class.');
                    }
                },
            ],
            'class_id' => 'required|exists:classes,id',
        ]);
        $validated['name'] = strtoupper($validated['name']);

        $section->update($validated);

        return redirect()->route('sections.index')
                         ->with('success', 'Section updated successfully!');
    }

    // Delete section
    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')
                         ->with('success', 'Section deleted successfully!');
    }
}
