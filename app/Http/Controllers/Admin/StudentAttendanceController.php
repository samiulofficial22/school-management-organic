<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\StudentAttendance;
use App\Models\Section;
use Barryvdh\DomPDF\Facade\Pdf;


class StudentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::all();
        $classId = $request->input('class_id');
        $section = $request->input('section');
        $date = $request->input('date', now()->toDateString());
        $students = collect();

       if ($classId && $section) {
            $students = Student::with(['user', 'studentAttendances' => function($q) use ($date) {
                $q->whereDate('date', $date);
            }])
            ->where('class_id', $classId)
            ->where('section', $section)
            ->get();
        }


        return view('backend.admin.attendance.student.index', compact('classes', 'students', 'classId', 'section', 'date'));
    }
    
    public function store(Request $request)
   {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section' => 'required|string',
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $studentId => $data) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $request->date,
                ],
                [
                    'class_id' => $request->class_id,
                    'section' => $request->section,
                    'status' => $data['status'] ?? 'present',
                    'remarks' => $data['remarks'] ?? null,
                    'taken_by' => auth()->id(),
                ]
            );
        }

       return redirect()->route('student-attendance.index', [
            'class_id' => $request->class_id,
            'section'  => $request->section,
            'date'     => $request->date,
        ])->with('success', 'Attendance saved successfully!');;
    }

    public function edit(Request $request, $date)
    {
        $classes = SchoolClass::all();
        $classId = $request->input('class_id');
        $section = $request->input('section');

        $students = collect();

        if ($classId && $section) {
            $students = Student::with(['user', 'studentAttendances' => function($q) use ($date) {
                    $q->whereDate('date', $date);
                }])
                ->where('class_id', $classId)
                ->where('section', $section)
                ->get();
        }

        return view('backend.admin.attendance.student.edit', compact('classes', 'students', 'classId', 'section', 'date'));
    }

    public function update(Request $request, $date)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section'  => 'required|string',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $studentId => $data) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date'       => $date,
                ],
                [
                    'class_id' => $request->class_id,
                    'section'  => $request->section,
                    'status'   => $data['status'] ?? 'present',
                    'remarks'  => $data['remarks'] ?? null,
                    'taken_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('student-attendance.index', [
            'class_id' => $request->class_id,
            'section'  => $request->section,
            'date'     => $date,
        ])->with('success', 'Attendance updated successfully!');
    }


    
    public function report(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $classId = $request->input('class_id');
        $section = $request->input('section');

        $classes = SchoolClass::all();

        $attendances = StudentAttendance::with('student.user')
            ->whereDate('date', $date)
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->when($section, fn($q) => $q->where('section', $section))
            ->get();

        return view('backend.admin.attendance.student.report', compact('attendances', 'classes', 'classId', 'section', 'date'));
    }
    
    
    
    // ------------------------------
    // CLASS WISE REPORT
    // ------------------------------
    public function classReport(Request $request)
    {
        $classes = SchoolClass::all();
        $classId = $request->input('class_id');
        $section = $request->input('section');
        $from = $request->input('from');
        $to = $request->input('to');

        $students = collect();

        if ($classId && $section && $from && $to) {
            $students = Student::with(['user', 'studentAttendances' => function ($q) use ($from, $to) {
                $q->whereBetween('date', [$from, $to]);
            }])
            ->where('class_id', $classId)
            ->where('section', $section)
            ->get();
        }

        return view('backend.admin.attendance.student.reports.class_report', compact('classes', 'students', 'classId', 'section', 'from', 'to'));
    }


    // ------------------------------
    // SINGLE STUDENT REPORT
    // ------------------------------
    public function studentReport(Request $request)
    {
        $classes = SchoolClass::all();
        $classId = $request->input('class_id');
        $section = $request->input('section');
        $search = $request->input('search');
        $studentId = $request->input('student_id');
        $from = $request->input('from');
        $to = $request->input('to');

        // Student filter
        $students = Student::with('user')
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->when($section, fn($q) => $q->where('section', $section))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', fn($user) => $user->where('name', 'like', "%$search%"))
                ->orWhere('roll', 'like', "%$search%");
            })
            ->get();

        $records = collect();
        $student = null;

        if ($studentId && $from && $to) {
            $records = StudentAttendance::where('student_id', $studentId)
                ->whereBetween('date', [$from, $to])
                ->get();

            $student = Student::with('user')->find($studentId);
        }

        return view('backend.admin.attendance.student.reports.single_report', compact(
            'classes', 'students', 'student', 'records', 'classId', 'section', 'studentId', 'search', 'from', 'to'
        ));
    }

    
    
    
    public function getSections($classId)
    {
    $sections = Section::where('class_id', $classId)->pluck('name')->toArray();

    if (empty($sections)) {
        return response()->json([]);
    }

    return response()->json($sections);
    }


     
    public function downloadStudentReport(Request $request)
    {
        $studentId = $request->input('student_id');
        $from = $request->input('from');
        $to = $request->input('to');

        if (!$studentId || !$from || !$to) {
            return back()->with('error', 'Please select student and date range first.');
        }

        $student = Student::with('user', 'schoolClass')->findOrFail($studentId);
        $records = StudentAttendance::where('student_id', $studentId)
            ->whereBetween('date', [$from, $to])
            ->get();

        $totalDays = $records->count();
        $presentCount = $records->where('status', 'present')->count();
        $absentCount = $records->where('status', 'absent')->count();
        $lateCount = $records->where('status', 'late')->count();
        $leaveCount = $records->where('status', 'leave')->count();
        $attendancePercent = $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 2) : 0;

        $pdf = Pdf::loadView('backend.admin.attendance.student.reports.single-pdf', compact(
            'student', 'records', 'totalDays', 'presentCount', 'absentCount',
            'lateCount', 'leaveCount', 'attendancePercent', 'from', 'to'
        ));

        return $pdf->stream("attendance-report-{$student->user->name}.pdf");
    }

        public function downloadClassReport(Request $request)
    {
        $classId = $request->input('class_id');
        $section = $request->input('section');
        $from = $request->input('from');
        $to = $request->input('to');

        if (!$classId || !$section || !$from || !$to) {
            return back()->with('error', 'Please select all fields to generate PDF.');
        }

        $class = SchoolClass::findOrFail($classId);

        $students = Student::with(['user', 'studentAttendances' => function ($q) use ($from, $to) {
            $q->whereBetween('date', [$from, $to]);
        }])
        ->where('class_id', $classId)
        ->where('section', $section)
        ->get();

        $pdf = Pdf::loadView('backend.admin.attendance.student.reports.class-report-pdf', compact(
            'class', 'students', 'section', 'from', 'to'
        ));

        return $pdf->stream("class-report-{$class->name}-{$section}.pdf");
    }
}
