<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
   public function index(Request $request)
    {
        $query = Teacher::with('user'); // include user relationship

        // ✅ Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        // ✅ Sort & paginate
        $teachers = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('backend.teachers.index', compact('teachers'));
    }


    public function create()
    {
        return view('backend.teachers.create');
    }

   public function store(Request $request)
{
    // ✅ Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'subject_speciality' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'dob' => 'nullable|date',
        'gender' => 'nullable|in:male,female,other',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ✅ Create User (personal info)
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone' => $request->phone,
        'address' => $request->address,
        'dob' => $request->dob,
        'gender' => $request->gender,
    ]);

    // ✅ Assign role
   $user->assignRole('teacher');
   
     // Upload image if exists
    $imagePath = null;
    if ($request->hasFile('profile_image')) {
        $imagePath = $request->file('profile_image')->store('teacher_images', 'public');
    }

    // ✅ Auto-generate unique employee ID
    $lastId = Teacher::max('id') + 1;
    $employeeId = 'TCH-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

    // ✅ Create Teacher (linked to user)
    Teacher::create([
        'user_id' => $user->id,
        'employee_id' => $employeeId,
        'subject_speciality' => $request->subject_speciality,
        'profile_image' => $imagePath,
    ]);

    return redirect()
        ->route('teachers.index')
        ->with('success', 'Teacher added successfully.');
}

    
    public function edit($id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        return view('backend.teachers.edit', compact('teacher'));
    }

   public function update(Request $request, $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        $user = $teacher->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'subject_speciality' => 'required|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update User info
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'dob' => $request->dob,
            'gender' => $request->gender,
        ]);
        
         // Handle Profile Image update
        if ($request->hasFile('profile_image')) {
            // delete old image if exists
            if ($teacher->profile_image && file_exists(storage_path('app/public/' . $teacher->profile_image))) {
                unlink(storage_path('app/public/' . $teacher->profile_image));
            }

            // upload new image
            $imagePath = $request->file('profile_image')->store('teacher_images', 'public');
            $teacher->update(['profile_image' => $imagePath]);
        }

        // Update Teacher info
        $teacher->update([
            'subject_speciality' => $request->subject_speciality,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }


    public function destroy($id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        $teacher->user->delete(); // delete related user
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
    
    
    public function show($id)
        {
            // Teacher + related User info load
            $teacher = Teacher::with('user')->findOrFail($id);
        //dd($teacher);
        //dd($teacher->user->roles);
            return view('backend.teachers.show', compact('teacher'));
        }
}
