<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SectionsController;
use App\Http\Controllers\Admin\ClassRoutineController;
use App\Http\Controllers\Admin\TeacherAttendanceController;
use App\Http\Controllers\Admin\StudentAttendanceController;



Route::get('/', function () {
    return view('welcome');
});

// Dashboard route (only from controller)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Route::middleware(['auth'])->group(function () {
//    Route::resource('students', StudentController::class);
//});

  Route::prefix('admin')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('classes', SchoolClassController::class);
        Route::resource('parents', ParentController::class);
        Route::resource('subjects', SubjectController::class); // ✅ add subjects
        Route::resource('sections', SectionsController::class); // ✅ add sections
        Route::resource('routines', ClassRoutineController::class); // ✅ add routines
        
        Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'index'])->name('teacher-attendance.index');
        Route::post('/teacher-attendance', [TeacherAttendanceController::class, 'store'])->name('teacher-attendance.store');
        Route::get('/teacher-attendance/report', [TeacherAttendanceController::class, 'report'])->name('teacher-attendance.report');
        Route::get('teacher-attendance/edit', [TeacherAttendanceController::class, 'edit'])->name('teacher-attendance.edit');
        Route::put('teacher-attendance/update', [TeacherAttendanceController::class, 'update'])->name('teacher-attendance.update');
        //teacher  attendance  report
        Route::get('/teacher-attendance/report', [TeacherAttendanceController::class, 'report'])->name('teacher-attendance.report');
        Route::get('/teacher-attendance/report/pdf', [TeacherAttendanceController::class, 'exportPdf'])->name('teacher-attendance.report.pdf');
        //teacher  monthly attendance report
        Route::get('/admin/teacher-attendance/monthly', [TeacherAttendanceController::class, 'monthlyReport'])->name('teacher-attendance.monthly');
        Route::get('/admin/teacher-attendance/monthly/pdf', [TeacherAttendanceController::class, 'monthlyReportPdf'])->name('teacher-attendance.monthly.pdf');

        
        //student attendance routes
        Route::get('student-attendance', [StudentAttendanceController::class, 'index'])->name('student-attendance.index');
        Route::post('student-attendance', [StudentAttendanceController::class, 'store'])->name('student-attendance.store');
        Route::get('student-attendance/{date}/edit', [StudentAttendanceController::class, 'edit'])->name('student-attendance.edit');
        Route::put('student-attendance/{date}', [StudentAttendanceController::class, 'update'])->name('student-attendance.update');
        
        Route::get('/student-attendance/report/class', [StudentAttendanceController::class, 'classReport'])->name('student-attendance.report.class');
        Route::get('/student-attendance/report/student', [StudentAttendanceController::class, 'studentReport'])->name('student-attendance.report.student');
        
        Route::get('/student-attendance/report/download', [StudentAttendanceController::class, 'downloadStudentReport'])
    ->name('student-attendance.report.download');
    
        Route::get('/student-attendance/class-report/download', [StudentAttendanceController::class, 'downloadClassReport'])
    ->name('student-attendance.report.class.download');
    
        Route::get('/get-sections/{classId}', [StudentAttendanceController::class, 'getSections'])->name('get.sections');

    });

require __DIR__.'/auth.php';
