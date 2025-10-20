<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Teacher;

class TeacherAttendanceController extends Controller
{
   public function index(Request $request)
{
    $date = $request->input('date', now()->toDateString());
    $teachers = Teacher::with('user')->get();

    // পূর্বের attendance fetch
    $attendances = Attendance::where('type', 'teacher')
        ->where('date', $date)
        ->get()
        ->keyBy('user_id')
        ->map(function($item) {
            return [
                'status' => $item->status,
                'remarks' => $item->remarks,
                'check_in_time' => $item->check_in_time,
                'check_out_time' => $item->check_out_time,
            ];
        })
        ->toArray();

    return view('backend.admin.attendance.teacher.index', compact('teachers', 'date', 'attendances'));
}

public function store(Request $request)
{
    $request->validate([
        'selected_teachers' => 'required|array',
        'attendance' => 'required|array',
        'date' => 'required|date',
        'type' => 'required|string',
        'taken_by' => 'required|integer',
    ]);

    try {
        foreach ($request->selected_teachers as $teacher_id) {
            $data = $request->attendance[$teacher_id] ?? [];

            $status = $data['status'] ?? null;
            $remarks = $data['remarks'] ?? null;
            $checkIn = $data['check_in_time'] ?? null;
            $checkOut = $data['check_out_time'] ?? null;

            if ($status) {
                Attendance::updateOrCreate(
                    [
                        'user_id' => $teacher_id,
                        'date' => $request->date,
                        'type' => $request->type,
                    ],
                    [
                        'status' => $status,
                        'remarks' => $remarks,
                        'check_in_time' => $checkIn,
                        'check_out_time' => $checkOut,
                        'taken_by' => $request->taken_by,
                        'class_id' => null, // teacher-এর জন্য class_id নেই
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Selected teacher attendance saved/updated successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}




    public function edit(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $teachers = Teacher::with('user')->get();

        // ঐ date-এর attendances নাও
        $attendances = Attendance::where('type', 'teacher')
            ->where('date', $date)
            ->get()
            ->keyBy('user_id')
            ->map(function ($item) {
                return [
                    'status' => $item->status,
                    'remarks' => $item->remarks,
                    'check_in_time' => $item->check_in_time,
                    'check_out_time' => $item->check_out_time,
                ];
            })->toArray();

        return view('backend.admin.attendance.teacher.edit', compact('teachers', 'date', 'attendances'));
    }


    /**
     * Update teacher attendance
     */
   public function update(Request $request)
    {
        $request->validate([
            'selected_teachers' => 'required|array',
            'attendance' => 'required|array',
            'date' => 'required|date',
            'type' => 'required|string',
            'taken_by' => 'required|integer',
        ]);

        try {
            foreach ($request->selected_teachers as $teacher_id) {
                $data = $request->attendance[$teacher_id] ?? [];

                $status = $data['status'] ?? null;
                $remarks = $data['remarks'] ?? null;
                $checkIn = $data['check_in_time'] ?? null;
                $checkOut = $data['check_out_time'] ?? null;

                if ($status) {
                    Attendance::updateOrCreate(
                        [
                            'user_id' => $teacher_id,
                            'date' => $request->date,
                            'type' => $request->type,
                        ],
                        [
                            'status' => $status,
                            'remarks' => $remarks,
                            'check_in_time' => $checkIn,
                            'check_out_time' => $checkOut,
                            'taken_by' => $request->taken_by,
                            'class_id' => null,
                        ]
                    );
                }
            }

            return redirect()->back()->with('success', 'Teacher attendance updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    
    
    // ✅ Attendance list + report filter page
  
    public function report(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $status = $request->input('status');

        $query = Attendance::with(['user', 'takenBy'])
            ->where('type', 'teacher')
            ->whereDate('date', $date);

        if ($status) {
            $query->where('status', $status);
        }

        $attendances = $query->paginate(20);

        $summary = [
            'present' => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'present')->count(),
            'absent'  => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'absent')->count(),
            'late'    => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'late')->count(),
            'leave'   => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'leave')->count(),
        ];

        return view('backend.admin.attendance.teacher.teacher-report', compact('attendances', 'summary', 'date'));
    }
    public function exportPdf(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $status = $request->input('status');

        $query = Attendance::with(['user', 'takenBy'])
            ->where('type', 'teacher')
            ->whereDate('date', $date);

        if ($status) {
            $query->where('status', $status);
        }

        $attendances = $query->get();

        $summary = [
            'present' => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'present')->count(),
            'absent'  => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'absent')->count(),
            'late'    => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'late')->count(),
            'leave'   => Attendance::where('type', 'teacher')->whereDate('date', $date)->where('status', 'leave')->count(),
        ];

        $pdf = Pdf::loadView('backend.admin.attendance.teacher.report-pdf', compact('attendances', 'summary', 'date', 'status'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Teacher_Attendance_Report_{$date}.pdf");
    }
    
    
    
    
    //monthlyReport
    public function monthlyReport(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m')); // YYYY-MM
        $teacher_id = $request->input('teacher_id');

        // মাসের শুরু ও শেষ নির্ধারণ
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = Carbon::parse($month . '-01')->endOfMonth();

       $teachers = Teacher::with('user')->get();

        $query = Attendance::with('user')
            ->where('type', 'teacher')
            ->whereBetween('date', [$start, $end]);

        if ($teacher_id) {
            $query->where('user_id', $teacher_id);
        }

        $attendances = $query->orderBy('date')->get();

        return view('backend.admin.attendance.teacher.monthly-report', compact('teachers', 'attendances', 'month', 'teacher_id'));
    }
    
    //monthlyReportPdf
    public function monthlyReportPdf(Request $request)
    {
        $month = $request->input('month');
        $teacher_id = $request->input('teacher_id');

        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = Carbon::parse($month . '-01')->endOfMonth();

        $query = Attendance::with(['user', 'takenBy'])
            ->where('type', 'teacher')
            ->whereBetween('date', [$start, $end]);

        if ($teacher_id) {
            $query->where('user_id', $teacher_id);
        }

        $attendances = $query->orderBy('date')->get();

        $pdf = PDF::loadView('backend.admin.attendance.teacher.monthly-report-pdf', compact('attendances', 'month'))
                ->setPaper('A4', 'landscape');

        return $pdf->download('Teacher-Monthly-Attendance-' . $month . '.pdf');
    }

}
