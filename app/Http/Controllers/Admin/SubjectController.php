<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Requests\SubjectRequest;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $subjectsQuery = Subject::with(['schoolClass', 'section', 'teacher'])
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('schoolClass', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('section', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        })
            ->orderBy('class_id')
            ->orderBy('name');

        $subjects = $subjectsQuery->get()->groupBy(function($item) {
            return $item->schoolClass->name ?? 'No Class';
        });
        $totalSubjects = Subject::count();

        return view('backend.subjects.index', compact('subjects', 'totalSubjects', 'search'));
    }   


     // Show create page
    public function create()
    {
        $classes = SchoolClass::all();
        $sections = Section::all();
        $teachers = Teacher::all();
        return view('backend.subjects.create', compact('classes', 'sections', 'teachers'));
    }

    // Store new subject
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')
                         ->with('success', 'Subject created successfully!');
    }

    public function show($id)
    {
        $subject = Subject::with(['schoolClass','section','teacher'])->findOrFail($id);
        return view('backend.subjects.show', compact('subject'));
    }

    // Show edit page
    public function edit(Subject $subject)
    {
        $classes = SchoolClass::where('id', '!=', $subject->class_id)->get()->prepend($subject->schoolClass);
        $sections = Section::where('class_id', $subject->class_id)->get();
        $teachers = Teacher::all();
        return view('backend.subjects.edit', compact('subject', 'classes', 'sections', 'teachers'));
    }

     // Update subject
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
                         ->with('success', 'Subject updated successfully!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success','Subject deleted successfully.');
    }
}
