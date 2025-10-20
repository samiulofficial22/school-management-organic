<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoutine;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;

class ClassRoutineController extends Controller
{
    // ✅ Show all routines
    public function index(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = $request->get('class_id');
        $selectedSection = $request->get('section_id');

        $routines = ClassRoutine::with(['classRoom', 'section', 'subject', 'teacher'])
            ->when($selectedClass, fn($q) => $q->where('class_id', $selectedClass))
            ->when($selectedSection, fn($q) => $q->where('section_id', $selectedSection))
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return view('backend.routines.index', compact('routines', 'classes', 'selectedClass', 'selectedSection'));
    }

    // ✅ Create form
    public function create(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClassId = $request->get('class_id');

        // যদি class select করা থাকে তাহলে section এবং subject load করো
        $sections = $selectedClassId ? Section::where('class_id', $selectedClassId)->get() : collect();
        $subjects = $selectedClassId ? Subject::where('class_id', $selectedClassId)->get() : collect();

        $teachers = Teacher::all();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('backend.routines.create', compact(
            'classes', 'sections', 'subjects', 'teachers', 'days', 'selectedClassId'
        ));
    }


    // ✅ Store
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_no' => 'nullable|string|max:20',
        ]);

        // Conflict check
        $exists = ClassRoutine::where('day', $request->day)
            ->where(function ($q) use ($request) {
                $q->where('class_id', $request->class_id)
                    ->where('section_id', $request->section_id)
                    ->orWhere('teacher_id', $request->teacher_id);
            })
            ->where(function ($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if ($exists) {
            return back()->withErrors(['conflict' => '⚠️ Time conflict: Another class already scheduled.'])->withInput();
        }

        ClassRoutine::create($request->all());
        return redirect()->route('routines.index')->with('success', 'Routine created successfully!');
    }
    
    public function edit($id, Request $request)
    {
        $routine = ClassRoutine::findOrFail($id);

        $classes = SchoolClass::all();
        $selectedClassId = $request->get('class_id', $routine->class_id);

        // নির্বাচিত class অনুযায়ী sections এবং subjects লোড করবো
        $sections = Section::where('class_id', $selectedClassId)->get();
        $subjects = Subject::where('class_id', $selectedClassId)->get();

        $teachers = Teacher::all();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('backend.routines.edit', compact(
            'routine', 'classes', 'sections', 'subjects', 'teachers', 'days', 'selectedClassId'
        ));
    }


    public function update(Request $request, $id)
    {
        $routine = ClassRoutine::findOrFail($id);

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room_no' => 'nullable|string|max:20',
        ]);
        
        //alternatively, you can format time if needed
        //$validated['start_time'] = date('H:i', strtotime($request->start_time));
        //$validated['end_time'] = date('H:i', strtotime($request->end_time));

        // Time conflict check
        $exists = ClassRoutine::where('id', '!=', $routine->id)
            ->where('day', $request->day)
            ->where(function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('class_id', $request->class_id)
                        ->where('section_id', $request->section_id);
                })->orWhere('teacher_id', $request->teacher_id);
            })
            ->where(function ($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if ($exists) {
            return back()->withErrors(['conflict' => '⚠️ Time conflict: Another class already scheduled.'])->withInput();
        }

        $routine->update($request->all());

        return redirect()->route('routines.index')->with('success', 'Routine updated successfully!');
    }
    public function destroy($id)
    {
        $routine = ClassRoutine::findOrFail($id);
        $routine->delete();

        return redirect()->route('routines.index')->with('success', 'Routine deleted successfully!');
    }
}
