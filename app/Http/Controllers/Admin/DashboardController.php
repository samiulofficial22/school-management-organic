<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Notice;
use App\Models\ParentModel;

class DashboardController extends Controller
{
     public function index()
    {
        return view('backend.admin.dashboard', [
            'students'   => Student::count(),
            'teachers'   => Teacher::count(),
            'classes'    => SchoolClass::count(),
            'parents'    => ParentModel::count(),
            'notices'    => Notice::count(),
        ]);
    }
}
