<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request; 
use App\Models\User;
use App\Models\ParentModel;

class StudentController extends Controller
{
   public function index(Request $request)
{
    $search = $request->input('search');
    $classId = $request->input('class_id');

    $students = Student::with('schoolClass', 'user')
        ->when($classId, function ($query) use ($classId) {
            $query->where('class_id', $classId);
        })
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('roll', 'like', "%{$search}%")
                ->orWhereHas('schoolClass', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
            });
        })
        ->paginate(10);

    $totalStudents = Student::count();
    $classes = SchoolClass::all();

    return view('backend.students.index', compact('students', 'totalStudents', 'classes', 'classId'));
}


    public function create()
    {
        $classes = SchoolClass::all();
        return view('backend.students.create', compact('classes'));
    }

       public function store(Request $request)
        {
            // ✅ Validate inputs
            $request->validate([
                'name'           => 'required|string|max:255',
                'email'          => 'required|email|unique:users,email',
                'password'       => 'required|string|min:6',
                'phone'          => 'nullable|string|max:20',
                'address'        => 'nullable|string|max:255',
                'gender'         => 'nullable|string|in:male,female,other',
                'dob'            => 'nullable|date',
                'class_id'       => 'required|exists:classes,id',
                'section'        => 'nullable|string|max:50',
                //'roll'           => 'required|string|max:50|unique:students,roll',
                'guardian_name'  => 'required|string|max:255',
                'guardian_phone' => 'required|string|max:20',
                'profile_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'roll' => [
                        'required',
                        'string',
                        'max:50',
                        function ($attribute, $value, $fail) use ($request) {
                            $exists = \App\Models\Student::where('class_id', $request->class_id)
                                ->where('section', $request->section)
                                ->where('roll', $value)
                                ->exists();

                            if ($exists) {
                                $fail('This roll number already exists in the selected class and section.');
                            }
                        },
                    ],
                 ]);

            // ✅ Upload image if provided
            $profileImagePath = null;
            if ($request->hasFile('profile_image')) {
                $profileImagePath = $request->file('profile_image')->store('student_images', 'public');
            }

            // ✅ Create User (Student)
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
                'phone'    => $request->phone,
                'address'  => $request->address,
                'gender'   => $request->gender,
                'dob'      => $request->dob,
            ]);

            $user->assignRole('student');

            // ✅ Create Student record
            $student = Student::create([
                'user_id'        => $user->id,
                'roll'           => $request->roll,
                'class_id'       => $request->class_id,
                'section'        => $request->section,
                'dob'            => $request->dob,
                'guardian_name'  => $request->guardian_name,
                'guardian_phone' => $request->guardian_phone,
                'profile_image'  => $profileImagePath,
            ]);

            // ✅ Handle Guardian / Parent
            $guardianUser = User::where('phone', $request->guardian_phone)->first();

            if (!$guardianUser) {
                // New parent user তৈরি করো
                $guardianUser = User::create([
                    'name'     => $request->guardian_name,
                    'email'    => strtolower(str_replace(' ', '', $request->guardian_name)) . rand(1000,9999) . '@mail.com',
                    'password' => bcrypt('12345678'), // default password (later changeable)
                    'phone'    => $request->guardian_phone,
                ]);
                $guardianUser->assignRole('parent');
            }

            // ✅ ParentModel তৈরি বা পাওয়া
            $parent = ParentModel::firstOrCreate(['user_id' => $guardianUser->id]);

            // ✅ Student ↔ Parent সম্পর্ক তৈরি করো
            $parent->students()->syncWithoutDetaching([$student->id]);

            // ✅ Redirect
            return redirect()
                ->route('students.index')
                ->with('success', 'Student and Guardian added successfully!');
        }



    public function edit(Student $student)
    {
        $student->load('user'); // Eager load user relation
        $classes = SchoolClass::all();
        return view('backend.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);
        $user = $student->user;
    
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $user->id,
            //'roll'           => 'required|string|unique:students,roll,' . $student->id,
            'class_id'  => 'required|exists:classes,id',
            'section'        => 'nullable|string|max:255',
            'dob'            => 'nullable|date',
            'address'        => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'gender'         => 'nullable|in:male,female,other',
            'guardian_name'  => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'profile_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'roll' => [
                'required',
                'string',
                'max:50',
                function ($attribute, $value, $fail) use ($request, $student) {
                    $exists = Student::where('class_id', $request->class_id)
                        ->where('section', $request->section)
                        ->where('roll', $value)
                        ->where('id', '!=', $student->id)
                        ->exists();

                    if ($exists) {
                        $fail('This roll number already exists in the selected class and section.');
                    }
                },
            ],

        ]);

         // Update user info
        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'gender'  => $request->gender,
            'dob'     => $request->dob,
        ]);
        
            // Profile image handle
          // 🖼️ Handle Profile Image
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($student->profile_image && file_exists(storage_path('app/public/' . $student->profile_image))) {
                unlink(storage_path('app/public/' . $student->profile_image));
            }

            $imagePath = $request->file('profile_image')->store('student_images', 'public');
            $student->profile_image = $imagePath;
        }
        
            // Update Student info
        $student->update([
            'roll'           => $request->roll,
            'class_id'  => $request->class_id,
            'guardian_name'  => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'section'        => $request->section,
            'profile_image'  => $student->profile_image ?? $student->getOriginal('profile_image'),
        ]);


        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
    
    public function show($id)
    {
        $student = Student::with('user', 'schoolClass')->findOrFail($id);
        return view('backend.students.show', compact('student'));
    }
}
